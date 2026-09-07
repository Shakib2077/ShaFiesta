@extends('layouts.guest')

@section('title', 'Forgot Password')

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
            <h2 class="mb-2">No problem.<br>Let's get you back in.</h2>
            <p class="lead" style="color:#c7d2fe;font-size:.95rem">We will email you a secure password-reset link that expires shortly after it is sent.</p>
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
                <h4 class="mb-1 fw-bold">Reset your password</h4>
                <p class="text-soft mb-0 fs-7">Enter the email linked to your admin account</p>
            </div>

            <div class="sf-card p-4">
                @if(session('status'))
                    <div class="alert alert-success py-2 px-3 fs-7"><i class="bi bi-check-circle me-1"></i> {{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger py-2 px-3 fs-7"><i class="bi bi-shield-exclamation me-1"></i> {{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label required">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@shafiesta.edu">
                        </div>
                        <div class="form-text">If this address exists in our records, a reset link will be sent to it.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-envelope-arrow-up me-1"></i> Send Reset Link
                    </button>

                    <a href="{{ route('login') }}" class="btn btn-link w-100 mt-1 text-decoration-none fs-7">← Back to sign in</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
