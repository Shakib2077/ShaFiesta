<h6 class="fw-bold mb-1"><i class="bi bi-shield-lock me-1 text-primary"></i>Security</h6>
<p class="text-soft fs-8 mb-3">Use a password you don't reuse anywhere else. Minimum 8 characters.</p>

@if(session('status'))
    <div class="alert alert-success py-2 fs-7">{{ session('status') }}</div>
@endif

@if($errors->updatePassword->any())
    <div class="alert alert-danger py-2 fs-7 mb-3"><i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->updatePassword->first() }}</div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="row g-3">
    @csrf
    @method('PUT')

    <div class="col-md-6">
        <label for="current_password" class="form-label required">Current password</label>
        <input id="current_password" type="password" class="form-control" name="current_password" required autocomplete="current-password">
    </div>

    <div class="w-100"></div>

    <div class="col-md-6">
        <label for="password" class="form-label required">New password</label>
        <input id="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" name="password" required autocomplete="new-password">
        @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label required">Confirm new password</label>
        <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
    </div>

    <div class="col-12">
        <div class="alert alert-light border d-flex gap-2 fs-8 py-2 mb-2">
            <i class="bi bi-info-circle-fill text-primary"></i>
            <span>After changing your password your current session is securely regenerated. Other signed-in sessions are not automatically logged out.</span>
        </div>
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-shield-check me-1"></i>Update Password</button>
    </div>
</form>
