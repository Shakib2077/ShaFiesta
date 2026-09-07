<h6 class="fw-bold mb-1"><i class="bi bi-person-lines-fill me-1 text-primary"></i>Personal Details</h6>
<p class="text-soft fs-8 mb-3">This is how you appear across the system and in audit logs.</p>

<form method="POST" action="{{ route('profile.update') }}" class="row g-3">
    @csrf
    @method('PATCH')

    <div class="col-md-6">
        <label for="name" class="form-label required">Full name</label>
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label required">Email address</label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="phone" class="form-label">Phone number</label>
        <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="e.g. +880 1711-000000">
    </div>

    <div class="col-12 mt-4">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
    </div>
</form>
