<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WebsiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    public static function get(string $key, $default = null): ?string
    {
        $settings = Cache::remember('website_settings', 3600, function () {
            return static::pluck('value', 'key')->toArray();
        });

        return $settings[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('website_settings');
    }

    public static function getAll(): array
    {
        return Cache::remember('website_settings', 3600, function () {
            return static::pluck('value', 'key')->toArray();
        });
    }
}
