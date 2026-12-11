<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Tiny wrapper so any service can push an in-app notification
 * without repeating DB::table('notifications')->insert([...]).
 * Swallows its own errors — a notification failing must never
 * roll back the money transaction it's attached to.
 */
class NotifyService
{
    public static function push(int $userId, string $icon, string $title, ?string $body = null): void
    {
        try {
            DB::table('notifications')->insert([
                'user_id'    => $userId,
                'icon'       => mb_substr($icon, 0, 10),
                'title'      => mb_substr($title, 0, 160),
                'body'       => $body,
                'is_read'    => false,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Log::warning('NotifyService failed', ['user' => $userId, 'msg' => $e->getMessage()]);
        }
    }
}