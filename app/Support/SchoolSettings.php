<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SchoolSettings
{
    /** @var Collection<string,string|null>|null */
    protected static ?Collection $cache = null;

    public static function flush(): void
    {
        self::$cache = null;
    }

    public static function all(): Collection
    {
        if (self::$cache === null) {
            self::$cache = Setting::pluck('value', 'key');
        }

        return self::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::all()->get($key);

        return $value === null || $value === '' ? $default : $value;
    }

    public static function set(string $group, string $key, mixed $value): void
    {
        Setting::updateOrCreate(['key' => $key], [
            'group' => $group,
            'value' => $value === null ? null : (string) $value,
        ]);
        self::flush();
    }
}
