<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class DepositService
{
    public static function request(int $userId, string $amount, string $network, string $txHash, ?string $screenshotPath = null): int
    {
        $amount = number_format((float) $amount, 8, '.', '');
        $min    = (string) setting('deposit_min', '10');

        if (bccomp($amount, $min, 8) < 0) throw new RuntimeException("Minimum deposit is {$min} USDT");
        if (trim($txHash) === '') throw new RuntimeException('Transaction hash required');

        $networks = array_map('trim', explode(',', (string) setting('deposit_networks', 'TRC20')));
        if (!in_array($network, $networks, true)) throw new RuntimeException('Invalid network');

        $user = DB::table('users')->where('id', $userId)->where('status', 'active')->first();
        if (!$user) throw new RuntimeException('User inactive');

        $id = DB::table('deposits')->insertGetId([
            'user_id'         => $userId,
            'amount'          => $amount,
            'network'         => $network,
            'tx_hash'         => $txHash,
            'screenshot_path' => $screenshotPath,
            'status'          => 'pending',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        NotifyService::push($userId, '⬇️', "Deposit submitted: {$amount} USDT", 'Awaiting admin approval.');

        return (int) $id;
    }

    public static function approve(int $depositId, int $adminId, ?string $notes = null): void
    {
        DB::transaction(function () use ($depositId, $adminId, $notes) {
            // Lock deposit row first → two admin tabs clicking approve can't both succeed
            $dep = DB::table('deposits')->where('id', $depositId)->lockForUpdate()->first();
            if (!$dep) throw new RuntimeException('Deposit not found');
            if ($dep->status !== 'pending') throw new RuntimeException('Already reviewed');

            DB::table('deposits')->where('id', $depositId)->update([
                'status'      => 'approved',
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
                'admin_notes' => $notes,
                'updated_at'  => now(),
            ]);

            WalletService::credit(
                userId:      (int) $dep->user_id,
                amount:      (string) $dep->amount,
                type:        'deposit',
                refTable:    'deposits',
                refId:       $depositId,
                description: "Deposit approved ({$dep->network})"
            );

            NotifyService::push((int) $dep->user_id, '✅', 'Deposit approved', "{$dep->amount} USDT credited.");
        });
    }

    public static function reject(int $depositId, int $adminId, ?string $notes = null): void
    {
        DB::transaction(function () use ($depositId, $adminId, $notes) {
            $dep = DB::table('deposits')->where('id', $depositId)->lockForUpdate()->first();
            if (!$dep) throw new RuntimeException('Deposit not found');
            if ($dep->status !== 'pending') throw new RuntimeException('Already reviewed');

            DB::table('deposits')->where('id', $depositId)->update([
                'status'      => 'rejected',
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
                'admin_notes' => $notes,
                'updated_at'  => now(),
            ]);

            NotifyService::push((int) $dep->user_id, '❌', 'Deposit rejected', $notes ?: 'Contact support.');
        });
    }
}