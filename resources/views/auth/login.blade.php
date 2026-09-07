@extends('layouts.guest')

@section('title', 'Admin Sign In')

@section('content')
<div class="auth-shell">
    <aside class="auth-aside">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-logo">@if($logoUrl = school_logo_url())<img src="{{ $logoUrl }}" alt="">@else<i class="bi-mortarboard-fill"></i>@endif</span>
            <div>
                <div class="fw-bold fs-5 text-white">SHAFIESTA</div>
                <div class="opacity-75 fs-8">School Management System</div>
            </div>
        </div>

        <div>
            <h2 class="mb-3">Run your school<br>from one dashboard.</h2>
            <p class="lead mb-4" style="color:#c7d2fe;font-size:.98rem">
                Students, attendance, academics, examination and finance —
                organised beautifully for {{ school_setting('school_name') }}.
            </p>
            <div class="mt-5">
                <div class="auth-feature"><span class="ic"><i class="bi bi-shield-check"></i></span><span><b>Secure &amp; private</b><span>Bank-grade password hashing and session security</span></span></div>
                <div class="auth-feature"><span class="ic"><i class="bi bi-graph-up-arrow"></i></span><span><b>Live insights</b><span>Attendance analytics and financial overview in real time</span></span></div>
                <div class="auth-feature"><span class="ic"><i class="bi bi-magic"></i></span><span><b>Built for schools</b><span>Everything your office needs, one clean interface</span></span></div>
            </div>
        </div>

        <div class="fs-8 opacity-75">© {{ now()->format('Y') }} {{ school_setting('school_name') }} · {{ school_setting('motto') }}</div>
    </aside>

    <div class="auth-form-wrap">
        <div style="position:absolute;top:1rem;right:1rem;z-index:10;display:flex;gap:.5rem">
            @include('layouts.partials.locale-switcher')
        </div>
        <div class="auth-form-card">
            <div class="text-center mb-4">
                <span class="auth-card-logo bg-white border p-2 mb-3">
                    <img src="{{ asset('vendor/img/favicon.svg') }}" style="width:44px;height:44px" alt="">
                </span>
                <h4 class="mb-1 fw-bold">Welcome back, Admin</h4>
                <p class="text-soft mb-0 fs-7">Sign in to manage {{ school_setting('school_name') }}</p>
            </div>

            <div class="sf-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger py-2 px-3 fs-7"><i class="bi bi-shield-exclamation me-1"></i> {{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label required">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@shafiesta.edu">
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label required mb-0">Password</label>
                            <a href="{{ route('password.request') }}" class="fs-8 fw-semibold text-primary">Forgot password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label fs-7" for="remember">Keep me signed in on this device</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 mt-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                    </button>
                </form>
            </div>

            <p class="text-center text-soft fs-8 mt-4 mb-0">
                <i class="bi bi-lock-fill me-1"></i> Restricted area · Authorised administrators only
            </p>
        </div>
    </div>
</div>
@endsection
