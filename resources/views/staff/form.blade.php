@csrf
@php $member ??= null; @endphp
<div class="row g-3">
    <div class="col-12"><div class="divider-label">Photo</div></div>
    <div class="col-md-6">
        <label for="photo" class="form-label">Profile photo</label>
        <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
        <div class="form-text">JPG or PNG · max 2 MB</div>
    </div>
    <div class="col-md-6 d-flex align-items-center">
        @if($member && $member->photo)
            <img src="{{ asset('storage/'.$member->photo) }}" style="width:64px;height:64px;border-radius:16px;object-fit:cover" alt="">
        @endif
    </div>

    <div class="col-12"><div class="divider-label">Basic Information</div></div>
    <div class="col-md-6"><x-input name="name" label="Full name" value="{{ $member->name ?? '' }}" required placeholder="Full legal name" /></div>
    <div class="col-md-6"><x-input name="designation" label="Designation" value="{{ $member->designation ?? '' }}" required placeholder="e.g. Office Assistant, Accountant" /></div>
    <div class="col-md-4"><x-select name="gender" label="Gender" :options="$genders" value="{{ $member->gender ?? '' }}" required /></div>
    <div class="col-md-4"><x-input name="phone" label="Phone" value="{{ $member->phone ?? '' }}" placeholder="+880 1XXX-XXXXXX" /></div>
    <div class="col-md-4"><x-input name="email" label="Email" type="email" value="{{ $member->email ?? '' }}" /></div>
    <div class="col-12"><x-textarea name="address" label="Address" rows="2" value="{{ $member->address ?? '' }}" /></div>

    <div class="col-12"><div class="divider-label">Employment & Payroll</div></div>
    <div class="col-md-4"><x-input name="joining_date" label="Joining date" type="date" value="{{ isset($member->joining_date) && $member->joining_date ? $member->joining_date->format('Y-m-d') : '' }}" /></div>
    <div class="col-md-4"><x-input name="salary" label="Monthly salary ({{ school_currency(true) }})" type="number" step="0.01" min="0" value="{{ $member->salary ?? 0 }}" /></div>
    <div class="col-md-4"><x-select name="status" label="Status" :options="$statuses" value="{{ $member->status ?? 'active' }}" required /></div>

    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($member) ? 'Update' : 'Add' }} Staff Member</button>
        <a href="{{ route('staff.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
