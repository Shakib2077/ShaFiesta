<!DOCTYPE html>
<html lang="{{ $currentLocale === 'bn' ? 'bn' : 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ school_setting('school_name') }}</title>
    <link rel="icon" href="{{ school_favicon_url() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @stack('styles')
</head>
<body data-locale="{{ $currentLocale }}">
<script>document.documentElement.setAttribute('data-bs-theme',document.cookie.match(/(?:^|; )sf_theme=([^;]*)/)?.[1]||'light')</script>
<div class="sf-backdrop"></div>

@include('layouts.partials.sidebar')

<main class="sf-main">
    @include('layouts.partials.topbar')

    <div class="sf-content">
        @include('layouts.partials.session-alerts')
        @yield('content')
    </div>

    @include('layouts.partials.footer')
</main>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/theme.js') }}"></script>
<script src="{{ asset('js/i18n.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        SF.applyLocale(document.body.getAttribute('data-locale') || 'en');
    });
</script>
@stack('scripts')
</body>
</html>
