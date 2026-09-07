<?php

namespace App\Providers;

use App\Models\Notification;
use App\Models\User;
use App\Support\SchoolSettings;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer(['layouts.app'], function ($view) {
            $view->with([
                'admin' => auth()->user() ?: new User(),
                'logoUrl' => school_logo_url(),
                'unreadCount' => Notification::whereNull('read_at')->count(),
                'topNotifications' => Notification::latest()->take(6)->get(),
            ]);
        });

        // Share locale to all views
        View::composer('*', function ($view) {
            $locale = request()->cookie('sf_locale', 'en');
            $view->with('currentLocale', in_array($locale, ['en', 'bn']) ? $locale : 'en');
        });

        // Keep settings cache in sync when settings are saved via console/queue.
        if (app()->runningInConsole()) {
            SchoolSettings::flush();
        }
    }
}
