<div class="sf-card">
    <div class="card-body p-4 text-center">
        @if($user->photo_url)
            <img src="{{ $user->photo_url }}" class="rounded-4 mb-3 shadow" style="width:110px;height:110px;object-fit:cover" alt="Profile photo">
        @else
            <span class="person-avatar xl mb-3">{{ \App\Support\Avatar::initials($user->name) }}</span>
        @endif
        <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
        <div class="text-soft fs-8 mb-3">{{ $user->email }}</div>

        <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" class="text-start">
            @csrf
            @method('PUT')
            <label class="btn btn-sm btn-soft-primary w-100 mb-1">
                <i class="bi bi-camera me-1"></i> Upload photo
                <input type="file" name="photo" accept="image/*" class="d-none" onchange="this.form.submit()">
            </label>
            <div class="text-center text-soft fs-8">JPG or PNG · max 2 MB</div>
            @error('photo')<div class="text-danger fs-8 text-center mt-1">{{ $message }}</div>@enderror
        </form>
    </div>
</div>
