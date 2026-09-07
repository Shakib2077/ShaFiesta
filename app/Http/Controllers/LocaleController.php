<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $lang): RedirectResponse
    {
        $lang = in_array($lang, ['en', 'bn'], true) ? $lang : 'en';

        $back = $request->headers->get('referer');
        $fallback = auth()->check() ? route('dashboard') : route('login');

        if (! $back || parse_url($back, PHP_URL_HOST) !== $request->getHost()) {
            $back = $fallback;
        }

        return redirect($back)->withCookie(cookie('sf_locale', $lang, 60 * 24 * 365, '/', null, false, false));
    }
}
