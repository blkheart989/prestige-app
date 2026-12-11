<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Cached settings reader. Admin writes call ::forget() to bust the cache.
 * Without this, every page hit does 13 SELECTs. With it, one SELECT per hour.
 */
class SettingsService
{
    private const CACHE_KEY = 'app_settings_all';
    private const TTL = 3600;

    /** @var array<string, mixed>|null */
    private static ?array $memo = null;

    public static function all(): array
    {
        if (self::$memo !== null) return self::$memo;

        return self::$memo = Cache::remember(self::CACHE_KEY, self::TTL, function () {
            $out = [];
            foreach (DB::table('settings')->get(['key', 'value', 'type']) as $row) {
                $out[$row->key] = self::cast($row->value, $row->type);
            }
            return $out;
        });
    }

    public static function get(string $key, $default = null)
    {
        return self::all()[$key] ?? $default;
    }

    public static function decimal(string $key, float|string $default = 0): string
    {
        return (string) self::get($key, $default);
    }

    public static function int(string $key, int $default = 0): int
    {
        return (int) self::get($key, $default);
    }

    public static function bool(string $key, bool $default = false): bool
    {
        return (bool) self::get($key, $default);
    }

    public static function forget(): void
    {
        self::$memo = null;
        Cache::forget(self::CACHE_KEY);
    }

    private static function cast(?string $value, string $type)
    {
        if ($value === null) return null;
        return match ($type) {
            'int'     => (int) $value,
            'decimal' => $value,          // keep as string for bcmath
            'bool'    => (bool) $value,
            'json'    => json_decode($value, true),
            default   => $value,
        };
    }
}