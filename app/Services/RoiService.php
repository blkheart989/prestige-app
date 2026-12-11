<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Daily ROI batch. Idempotent at every layer:
 *  - roi_batches.batch_date UNIQUE  → only one batch per calendar day
 *  - roi_credits(investment_id,batch_id) UNIQUE → re-runs skip paid rows
 *  - per-chunk transaction → partial failures roll back cleanly
 */
class RoiService
{
    private const CHUNK_SIZE = 500;

    /**
     * @return array{batch_id:int, credits:int, amount:string, skipped:bool}
     */
    public static function creditDailyBatch(string $batchDate, ?int $adminId = null): array
    {
        self::assertUniqueIndexesExist();

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $batchDate)) {
            throw new RuntimeException('Invalid batch date');
        }

        // ---- Step 1: acquire the batch row ----
        // INSERT IGNORE + UNIQUE(batch_date) → only one admin wins the race.
        DB::table('roi_batches')->insertOrIgnore([
            'batch_date'   => $batchDate,
            'status'       => 'processing',
            'credited_by'  => $adminId,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        $batch = DB::table('roi_batches')->where('batch_date', $batchDate)->first();
        if (!$batch) throw new RuntimeException('Batch row vanished — schema issue.');

        if ($batch->status === 'completed') {
            return [
                'batch_id' => (int) $batch->id,
                'credits'  => (int) $batch->total_credits,
                'amount'   => (string) $batch->total_amount,
                'skipped'  => true,
            ];
        }

        // Resume from 'processing' or 'failed'
        DB::table('roi_batches')->where('id', $batch->id)->update([
            'status' => 'processing', 'updated_at' => now(),
        ]);

        $batchId      = (int) $batch->id;
        $totalCredits = 0;
        $totalAmount  = '0';

        // ---- Step 2: stream active investments ----
        DB::table('investments')
            ->where('status', 'active')
            ->where('days_credited', '<', DB::raw('duration_days'))
            ->orderBy('id')
            ->chunkById(self::CHUNK_SIZE, function ($investments) use (&$totalCredits, &$totalAmount, $batchId, $batchDate) {
                [$chunkCredits, $chunkAmount] = self::processChunk($investments, $batchId, $batchDate);
                $totalCredits += $chunkCredits;
                $totalAmount   = bcadd($totalAmount, $chunkAmount, 8);
            });

        // ---- Step 3: finalize ----
        DB::table('roi_batches')->where('id', $batchId)->update([
            'total_credits' => $totalCredits,
            'total_amount'  => $totalAmount,
            'status'        => 'completed',
            'updated_at'    => now(),
        ]);

        return [
            'batch_id' => $batchId,
            'credits'  => $totalCredits,
            'amount'   => $totalAmount,
            'skipped'  => false,
        ];
    }

    /**
     * One chunk = one transaction. Locks all affected users up front
     * in ascending ID order so concurrent purchases can't deadlock us.
     *
     * @return array{0:int, 1:string}   [credits applied, total amount]
     */
    private static function processChunk($investments, int $batchId, string $batchDate): array
    {
        if ($investments->isEmpty()) return [0, '0'];

        return DB::transaction(function () use ($investments, $batchId, $batchDate) {
            // Skip investments already credited in this batch (re-run safety)
            $alreadyDone = DB::table('roi_credits')
                ->where('batch_id', $batchId)
                ->whereIn('investment_id', $investments->pluck('id')->all())
                ->pluck('investment_id')
                ->all();
            $alreadyMap = array_flip($alreadyDone);

            // Distinct users to lock, ascending
            $userIds = $investments->pluck('user_id')->unique()->sort()->values()->all();
            $users   = DB::table('users')
                ->whereIn('id', $userIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id', 'balance'])
                ->keyBy('id');

            $credits = 0;
            $amount  = '0';

            foreach ($investments as $inv) {
                if (isset($alreadyMap[$inv->id])) continue;

                $u = $users[$inv->user_id] ?? null;
                if (!$u) continue;   // user deleted, skip

                $dailyAmount = (string) $inv->daily_amount;
                if (bccomp($dailyAmount, '0', 8) <= 0) continue;

                // Insert credit row FIRST — unique key guarantees no double
                $inserted = DB::table('roi_credits')->insertOrIgnore([
                    'batch_id'      => $batchId,
                    'user_id'       => $inv->user_id,
                    'investment_id' => $inv->id,
                    'amount'        => $dailyAmount,
                    'created_at'    => now(),
                ]);
                if (!$inserted) continue;   // already inserted by another parallel attempt

                // Credit wallet
                $res = WalletService::creditLocked(
                    currentBalance: (string) $u->balance,
                    userId:         (int) $inv->user_id,
                    amount:         $dailyAmount,
                    type:           'roi',
                    refTable:       'roi_credits',
                    refId:          null,
                    meta:           ['investment_id' => $inv->id, 'batch' => $batchId],
                    description:    "Daily ROI · investment #{$inv->id}",
                    counterColumn:  'total_roi_earned'
                );
                // Keep locked balance in memory accurate for next iteration
                $u->balance = $res['after'];

                // Advance investment
                $newDays = (int) $inv->days_credited + 1;
                $isDone  = $newDays >= (int) $inv->duration_days;

                DB::table('investments')->where('id', $inv->id)->update([
                    'days_credited'    => $newDays,
                    'total_earned'     => bcadd((string) $inv->total_earned, $dailyAmount, 8),
                    'last_credited_on' => $batchDate,
                    'status'           => $isDone ? 'completed' : 'active',
                    'completed_at'     => $isDone ? $batchDate : null,
                    'updated_at'       => now(),
                ]);

                $credits++;
                $amount = bcadd($amount, $dailyAmount, 8);
            }

            return [$credits, $amount];
        });
    }

    /**
     * Refuses to run unless both safety unique indexes are live.
     * If this fires, the ROI batch cannot double-credit — it simply won't run.
     */
    private static function assertUniqueIndexesExist(): void
    {
        $checks = [
            'roi_batches' => 'roi_batches_batch_date_unique',
            'roi_credits' => 'roi_credits_investment_batch_unique',
        ];
        foreach ($checks as $table => $index) {
            $hit = DB::table('information_schema.statistics')
                ->where('table_schema', DB::getDatabaseName())
                ->where('table_name', $table)
                ->where('index_name', $index)
                ->where('non_unique', 0)
                ->exists();

            if (!$hit) {
                throw new RuntimeException(
                    "SAFETY ABORT: unique index {$index} missing on {$table}. " .
                    "Run the CREATE UNIQUE KEY statements before crediting ROI."
                );
            }
        }
    }
}