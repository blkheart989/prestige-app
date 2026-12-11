<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * The ONLY class allowed to mutate `users.balance`.
 * Every change is ledgered in `transactions`.
 *
 * Two modes:
 *  - credit()/debit(): starts its own transaction and locks the user row.
 *  - creditLocked()/debitLocked(): caller is already inside DB::transaction
 *    and already holds lockForUpdate on this user row. No re-lock, no own tx.
 *
 * bcmath everywhere — floats lose precision on decimal(20,8) money.
 */
class WalletService
{
    private const COUNTER_WHITELIST = [
        'total_roi_earned',
        'total_commission_earned',
        'total_invested',
    ];

    /** @return array{before:string, after:string} */
    public static function credit(
        int $userId,
        string $amount,
        string $type,
        ?string $refTable = null,
        ?int $refId = null,
        ?array $meta = null,
        ?string $description = null,
        ?string $counterColumn = null
    ): array {
        return DB::transaction(function () use ($userId, $amount, $type, $refTable, $refId, $meta, $description, $counterColumn) {
            $user = DB::table('users')->where('id', $userId)->lockForUpdate()
                ->first(['id', 'balance']);

            if (!$user) throw new RuntimeException("User {$userId} not found for credit");

            return self::applyCredit((string) $user->balance, $userId, $amount, $type, $refTable, $refId, $meta, $description, $counterColumn);
        });
    }

    /** @return array{before:string, after:string} */
    public static function debit(
        int $userId,
        string $amount,
        string $type,
        ?string $refTable = null,
        ?int $refId = null,
        ?array $meta = null,
        ?string $description = null
    ): array {
        return DB::transaction(function () use ($userId, $amount, $type, $refTable, $refId, $meta, $description) {
            $user = DB::table('users')->where('id', $userId)->lockForUpdate()
                ->first(['id', 'balance']);

            if (!$user) throw new RuntimeException("User {$userId} not found for debit");

            return self::applyDebit((string) $user->balance, $userId, $amount, $type, $refTable, $refId, $meta, $description);
        });
    }

    /**
     * Use ONLY when the caller has already locked this user row inside a
     * surrounding DB::transaction. Pass current balance so we don't re-SELECT.
     *
     * @return array{before:string, after:string}
     */
    public static function creditLocked(
        string $currentBalance,
        int $userId,
        string $amount,
        string $type,
        ?string $refTable = null,
        ?int $refId = null,
        ?array $meta = null,
        ?string $description = null,
        ?string $counterColumn = null
    ): array {
        if (!DB::transactionLevel()) {
            throw new RuntimeException('creditLocked() called outside a transaction — this would corrupt the ledger.');
        }
        return self::applyCredit($currentBalance, $userId, $amount, $type, $refTable, $refId, $meta, $description, $counterColumn);
    }

    /** @return array{before:string, after:string} */
    public static function debitLocked(
        string $currentBalance,
        int $userId,
        string $amount,
        string $type,
        ?string $refTable = null,
        ?int $refId = null,
        ?array $meta = null,
        ?string $description = null
    ): array {
        if (!DB::transactionLevel()) {
            throw new RuntimeException('debitLocked() called outside a transaction.');
        }
        return self::applyDebit($currentBalance, $userId, $amount, $type, $refTable, $refId, $meta, $description);
    }

    // ---------------- internals ----------------

    private static function applyCredit(
        string $before,
        int $userId,
        string $amount,
        string $type,
        ?string $refTable,
        ?int $refId,
        ?array $meta,
        ?string $description,
        ?string $counterColumn
    ): array {
        $amount = self::normalizeAmount($amount);
        if (bccomp($amount, '0', 8) <= 0) {
            throw new RuntimeException('Credit amount must be positive');
        }

        $after = bcadd($before, $amount, 8);

        DB::table('users')->where('id', $userId)->update(['balance' => $after]);

        if ($counterColumn !== null) {
            if (!in_array($counterColumn, self::COUNTER_WHITELIST, true)) {
                throw new RuntimeException("Illegal counter column: {$counterColumn}");
            }
            DB::table('users')->where('id', $userId)
                ->increment($counterColumn, (float) $amount);
        }

        self::writeLedger($userId, $type, 'credit', $amount, $before, $after, $refTable, $refId, $meta, $description);

        return ['before' => $before, 'after' => $after];
    }

    private static function applyDebit(
        string $before,
        int $userId,
        string $amount,
        string $type,
        ?string $refTable,
        ?int $refId,
        ?array $meta,
        ?string $description
    ): array {
        $amount = self::normalizeAmount($amount);
        if (bccomp($amount, '0', 8) <= 0) {
            throw new RuntimeException('Debit amount must be positive');
        }
        if (bccomp($before, $amount, 8) < 0) {
            throw new RuntimeException('Insufficient balance');
        }

        $after = bcsub($before, $amount, 8);

        DB::table('users')->where('id', $userId)->update(['balance' => $after]);
        self::writeLedger($userId, $type, 'debit', $amount, $before, $after, $refTable, $refId, $meta, $description);

        return ['before' => $before, 'after' => $after];
    }

    private static function writeLedger(
        int $userId,
        string $type,
        string $direction,
        string $amount,
        string $before,
        string $after,
        ?string $refTable,
        ?int $refId,
        ?array $meta,
        ?string $description
    ): void {
        DB::table('transactions')->insert([
            'user_id'        => $userId,
            'type'           => $type,
            'direction'      => $direction,
            'amount'         => $amount,
            'balance_before' => $before,
            'balance_after'  => $after,
            'ref_table'      => $refTable,
            'ref_id'         => $refId,
            'meta'           => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
            'description'    => $description,
            'created_at'     => now(),
        ]);
    }

    private static function normalizeAmount(string|float $amount): string
    {
        return number_format((float) $amount, 8, '.', '');
    }
}