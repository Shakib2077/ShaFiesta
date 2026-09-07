@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
<div class="auth-shell">
    <aside class="auth-aside">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-logo"><i class="bi-mortarboard-fill"></i></span>
            <div>
                <div class="fw-bold fs-5 text-white">SHAFIESTA</div>
                <div class="opacity-75 fs-8">School Management System</div>
            </div>
        </div>
        <div>
            <h2 class="mb-2">Choose a strong<br>new password.</h2>
            <p class="lead" style="color:#c7d2fe;font-size:.95rem">Use at least eight characters with a mix of letters, numbers and symbols.</p>
        </div>
        <div class="fs-8 opacity-75">© {{ now()->format('Y') }} {{ school_setting('school_name') }}</div>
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
                <h4 class="mb-1 fw-bold">Create new password</h4>
                <p class="text-soft mb-0 fs-7">Your old password will stop working immediately</p>
            </div>

            <div class="sf-card p-4">
                @if($errors->any())
                    <div class="alert alert-danger py-2 px-3 fs-7"><i class="bi bi-shield-exclamation me-1"></i> {{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ request()->route('token') }}">

                    <div class="mb-3">
                        <label for="email" class="form-label required">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email', $request->email ?? '') }}" required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label required">New password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label required">Confirm new password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat the password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-shield-lock me-1"></i> Reset Password
                    </button>

                    <a href="{{ route('login') }}" class="btn btn-link w-100 mt-1 text-decoration-none fs-7">← Back to sign in</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
