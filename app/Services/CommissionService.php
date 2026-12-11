<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Pays 3-level one-time commission when a plan is purchased.
 * Runs INSIDE the buyer's purchase transaction (see InvestmentService).
 *
 * Deadlock safety: all sponsor rows are locked in ascending user_id order
 * BEFORE any work. Two simultaneous purchases by users who share sponsors
 * can never lock rows in opposite order.
 */
class CommissionService
{
    /**
     * @param int    $buyerId       user who just purchased
     * @param int    $investmentId
     * @param string $baseAmount    plan amount (commission is computed on this)
     * @param array<int,int> $sponsorChain  ordered [L1, L2, L3] of sponsor user IDs (may be shorter or contain nulls filtered out by caller)
     */
    public static function payForInvestment(
        int $buyerId,
        int $investmentId,
        string $baseAmount,
        array $sponsorChain
    ): void {
        if (!DB::transactionLevel()) {
            throw new \RuntimeException('CommissionService must be called inside a transaction');
        }
        if (bccomp($baseAmount, '0', 8) <= 0) return;

        $levels = [
            1 => SettingsService::decimal('comm_l1_percent', '31'),
            2 => SettingsService::decimal('comm_l2_percent', '21'),
            3 => SettingsService::decimal('comm_l3_percent', '7'),
        ];

        // Build [level => sponsorId] skipping empty slots
        $payees = [];
        foreach ([1, 2, 3] as $i => $level) {
            $sponsorId = $sponsorChain[$i] ?? null;
            if (!$sponsorId) continue;
            $pct = $levels[$level];
            if (bccomp((string) $pct, '0', 2) <= 0) continue;   // admin set 0% → skip
            $payees[$sponsorId] = ['level' => $level, 'pct' => (string) $pct];
        }
        if (!$payees) return;

        // Lock all sponsors in ascending ID order FIRST
        $sponsorIds = array_keys($payees);
        sort($sponsorIds, SORT_NUMERIC);

        $lockedUsers = DB::table('users')
            ->whereIn('id', $sponsorIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get(['id', 'balance'])
            ->keyBy('id');

        foreach ($sponsorIds as $sid) {
            if (!isset($lockedUsers[$sid])) continue;   // sponsor deleted mid-purchase
            $user  = $lockedUsers[$sid];
            $level = $payees[$sid]['level'];
            $pct   = $payees[$sid]['pct'];

            $commission = bcmul($baseAmount, bcdiv($pct, '100', 8), 8);
            if (bccomp($commission, '0', 8) <= 0) continue;

            // Ledger row
            DB::table('commissions')->insert([
                'user_id'        => $sid,
                'from_user_id'   => $buyerId,
                'investment_id'  => $investmentId,
                'level'          => $level,
                'percent'        => $pct,
                'base_amount'    => $baseAmount,
                'amount'         => $commission,
                'created_at'     => now(),
            ]);

            // Credit wallet + total_commission_earned in one shot
            WalletService::creditLocked(
                currentBalance:   (string) $user->balance,
                userId:           $sid,
                amount:           $commission,
                type:             'commission',
                refTable:         'commissions',
                refId:            null,
                meta:             ['level' => $level, 'from' => $buyerId, 'investment' => $investmentId],
                description:      "Level {$level} commission ({$pct}%) from user #{$buyerId}",
                counterColumn:    'total_commission_earned'
            );

            // Bump cached team counts on the sponsor (one-time, cheap)
            DB::table('users')->where('id', $sid)->increment('team_l' . $level . '_count');
        }
    }
}