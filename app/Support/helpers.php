<?php

use App\Models\AcademicYear;
use App\Support\SchoolSettings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

if (! function_exists('school_setting')) {
    function school_setting(string $key, mixed $default = null): mixed
    {
        // SchoolSettings already uses static in-memory cache per request.
        // For extra safety, we rely on that class.
        $configured = config('school.'.$key, $default);
        $db = SchoolSettings::get($key, $configured);

        // Treat blank DB values as "use default"
        if (is_string($db) && trim($db) === '') {
            return $configured;
        }

        return $db;
    }
}

if (! function_exists('school_info')) {
    /** Merged array of school branding values (DB over defaults). */
    function school_info(): array
    {
        return Cache::remember('school_info_all', 600, function () {
            $defaults = config('school');
            $merged = [];
            foreach (array_keys($defaults) as $key) {
                $merged[$key] = school_setting($key, $defaults[$key]);
            }
            return $merged;
        });
    }
}

if (! function_exists('school_logo_url')) {
    function school_logo_url(): ?string
    {
        return Cache::remember('school_logo_url', 600, function () {
            $logo = school_setting('school_logo');
            return $logo ? Storage::disk('public')->url($logo) : null;
        });
    }
}

if (! function_exists('school_favicon_url')) {
    function school_favicon_url(): string
    {
        return Cache::remember('school_favicon_url', 600, function () {
            $favicon = school_setting('school_favicon');
            return $favicon ? Storage::disk('public')->url($favicon) : (school_logo_url() ?: asset('vendor/img/favicon.svg'));
        });
    }
}

if (! function_exists('current_academic_year')) {
    function current_academic_year(): ?AcademicYear
    {
        // Cache for 5 minutes — academic years rarely change
        return Cache::remember('current_academic_year', 300, function () {
            $active = AcademicYear::where('is_active', true)->first();
            return $active ?? AcademicYear::latest('start_date')->first();
        });
    }
}

if (! function_exists('flush_academic_year_cache')) {
    function flush_academic_year_cache(): void
    {
        Cache::forget('current_academic_year');
    }
}

if (! function_exists('school_date')) {
    function school_date(mixed $date): string
    {
        if (! $date) {
            return '';
        }
        $format = (string) school_setting('date_format', 'd/m/Y');
        $d = $date instanceof \DateTimeInterface || $date instanceof \Carbon\CarbonInterface
            ? $date
            : \Carbon\Carbon::parse($date);

        return $d->format($format);
    }
}

if (! function_exists('school_currency')) {
    function school_currency(bool $withCode = false): string
    {
        $symbol = (string) school_setting('currency', '$');

        return $withCode ? $symbol.' '.school_setting('currency_code', 'USD') : $symbol;
    }
}

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        return school_currency().number_format((float) $amount, 2);
    }
}

if (! function_exists('settings_group')) {
    /** List of settings groups used by the Settings screen. */
    function settings_groups(): array
    {
        return [
            'general' => ['label' => 'School Information', 'icon' => 'bi-building'],
            'branding' => ['label' => 'Logo & Branding', 'icon' => 'bi-image'],
            'academic' => ['label' => 'Academic Year', 'icon' => 'bi-calendar3'],
            'invoice' => ['label' => 'Invoice & Finance', 'icon' => 'bi-receipt'],
        ];
    }
}

if (! function_exists('status_dot')) {
    function status_dot(string $status): string
    {
        $colors = [
            'present' => 'success', 'absent' => 'danger', 'late' => 'warning', 'leave' => 'info',
            'active' => 'success', 'inactive' => 'secondary', 'on_leave' => 'warning',
            'paid' => 'success', 'partial' => 'warning', 'unpaid' => 'danger',
            'upcoming' => 'warning', 'running' => 'primary', 'completed' => 'success',
        ];

        return $colors[$status] ?? 'secondary';
    }
}
