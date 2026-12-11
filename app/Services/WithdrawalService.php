<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class WithdrawalService
{
    public static function request(int $userId, string $amount, string $network, string $walletAddress): int
    {
        $amount = number_format((float) $amount, 8, '.', '');
        $min    = (string) setting('withdraw_min', '10');
        $feePct = (string) setting('withdraw_fee_percent', '5');

        if (bccomp($amount, $min, 8) < 0) throw new RuntimeException("Minimum withdrawal is {$min} USDT");
        if (trim($walletAddress) === '') throw new RuntimeException('Wallet address required');

        $networks = array_map('trim', explode(',', (string) setting('deposit_networks', 'TRC20')));
        if (!in_array($network, $networks, true)) throw new RuntimeException('Invalid network');

        return DB::transaction(function () use ($userId, $amount, $network, $walletAddress, $feePct) {
            // Lock user -> guarantees balance can't be spent twice
            $user = DB::table('users')->where('id', $userId)->lockForUpdate()->first();
            if (!$user) throw new RuntimeException('User not found');
            if (bccomp((string) $user->balance, $amount, 8) < 0) throw new RuntimeException('Insufficient balance');

            $fee     = bcdiv(bcmul($amount, $feePct, 8), '100', 8);
            $netAmt  = bcsub($amount, $fee, 8);

            // Debit now — refunded on reject
            WalletService::debitLocked(
                currentBalance: (string) $user->balance,
                userId:         $userId,
                amount:         $amount,
                type:           'withdrawal',
                refTable:       'withdrawals',
                refId:          null,
                description:    "Withdrawal requested ({$network})"
            );

            $id = DB::table('withdrawals')->insertGetId([
                'user_id'        => $userId,
                'amount'         => $amount,
                'fee_percent'    => $feePct,
                'fee_amount'     => $fee,
                'net_amount'     => $netAmt,
                'network'        => $network,
                'wallet_address' => $walletAddress,
                'status'         => 'pending',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            NotifyService::push($userId, '⬆️', "Withdrawal requested: {$amount} USDT", "Net {$netAmt} after {$feePct}% fee. Awaiting admin.");

            return (int) $id;
        });
    }

    public static function approve(int $withdrawalId, int $adminId, ?string $payoutTx = null, ?string $notes = null): void
    {
        DB::transaction(function () use ($withdrawalId, $adminId, $payoutTx, $notes) {
            $w = DB::table('withdrawals')->where('id', $withdrawalId)->lockForUpdate()->first();
            if (!$w) throw new RuntimeException('Withdrawal not found');
            if ($w->status !== 'pending') throw new RuntimeException('Already reviewed');

            DB::table('withdrawals')->where('id', $withdrawalId)->update([
                'status'        => 'approved',
                'reviewed_by'   => $adminId,
                'reviewed_at'   => now(),
                'admin_notes'   => $notes,
                'payout_tx_hash'=> $payoutTx,
                'updated_at'    => now(),
            ]);

            NotifyService::push((int) $w->user_id, '✅', 'Withdrawal approved', "{$w->net_amount} USDT sent.");
        });
    }

    public static function reject(int $withdrawalId, int $adminId, ?string $notes = null): void
    {
        DB::transaction(function () use ($withdrawalId, $adminId, $notes) {
            $w = DB::table('withdrawals')->where('id', $withdrawalId)->lockForUpdate()->first();
            if (!$w) throw new RuntimeException('Withdrawal not found');
            if ($w->status !== 'pending') throw new RuntimeException('Already reviewed');

            DB::table('withdrawals')->where('id', $withdrawalId)->update([
                'status'      => 'rejected',
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
                'admin_notes' => $notes,
                'updated_at'  => now(),
            ]);

            // Refund gross amount (user paid full, so refund full)
            WalletService::credit(
                userId:      (int) $w->user_id,
                amount:      (string) $w->amount,
                type:        'withdrawal_refund',
                refTable:    'withdrawals',
                refId:       $withdrawalId,
                description: 'Withdrawal rejected — refunded'
            );

            NotifyService::push((int) $w->user_id, '↩️', 'Withdrawal rejected', $notes ?: 'Amount refunded to balance.');
        });
    }
}