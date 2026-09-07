@csrf
@php $teacher ??= null; $selectedClasses = $teacher ? $teacher->classes->pluck('id')->all() : []; $selectedSubjects = $teacher ? $teacher->subjects->pluck('id')->all() : []; @endphp
<div class="row g-3">
    <div class="col-12">
        <div class="divider-label">Photo</div>
    </div>
    <div class="col-md-6">
        <label for="photo" class="form-label">Profile photo</label>
        <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
        <div class="form-text">JPG or PNG · max 2 MB</div>
    </div>
    <div class="col-md-6 d-flex align-items-center">
        @if(isset($teacher) && $teacher->photo)
            <img src="{{ asset('storage/'.$teacher->photo) }}" class="person-avatar" style="width:64px;height:64px;border-radius:16px" alt="">
        @endif
    </div>

    <div class="col-12"><div class="divider-label">Basic Information</div></div>
    <div class="col-md-6"><x-input name="name" label="Full name" value="{{ $teacher->name ?? '' }}" required placeholder="Full legal name" /></div>
    <div class="col-md-6"><x-input name="email" label="Email" type="email" value="{{ $teacher->email ?? '' }}" placeholder="teacher@school.edu" /></div>
    <div class="col-md-4"><x-select name="gender" label="Gender" :options="$genders" value="{{ $teacher->gender ?? '' }}" required /></div>
    <div class="col-md-4"><x-input name="dob" label="Date of birth" type="date" value="{{ isset($teacher->dob) ? $teacher->dob->format('Y-m-d') : '' }}" /></div>
    <div class="col-md-4"><x-input name="phone" label="Phone" value="{{ $teacher->phone ?? '' }}" placeholder="+880 1XXX-XXXXXX" /></div>
    <div class="col-12"><x-textarea name="address" label="Address" rows="2" value="{{ $teacher->address ?? '' }}" /></div>

    <div class="col-12"><div class="divider-label">Employment</div></div>
    <div class="col-md-4"><x-input name="qualification" label="Qualification" value="{{ $teacher->qualification ?? '' }}" placeholder="e.g. M.Sc in Physics, B.Ed" /></div>
    <div class="col-md-4"><x-input name="designation" label="Designation" value="{{ $teacher->designation ?? '' }}" placeholder="e.g. Senior Teacher" /></div>
    <div class="col-md-4"><x-input name="joining_date" label="Joining date" type="date" value="{{ isset($teacher->joining_date) ? $teacher->joining_date->format('Y-m-d') : '' }}" /></div>

    <div class="col-12"><div class="divider-label">Work Assignments</div></div>
    <div class="col-md-6">
        <x-select name="class_ids[]" label="Assigned classes" :options="$classes->pluck('name', 'id')" :value="$selectedClasses" multiple hint="Hold Ctrl / Cmd to select multiple." />
    </div>
    <div class="col-md-6">
        <x-select name="subject_ids[]" label="Assigned subjects" :options="$subjects->mapWithKeys(fn($s) => [$s->id => $s->schoolClass?->name.' — '.$s->name])->all()" :value="$selectedSubjects" multiple hint="Subjects across the classes above." />
    </div>

    <div class="col-12"><div class="divider-label">Payroll & Status</div></div>
    <div class="col-md-4"><x-input name="salary" label="Monthly salary ({{ school_currency(true) }})" type="number" step="0.01" min="0" value="{{ $teacher->salary ?? 0 }}" /></div>
    <div class="col-md-4"><x-select name="status" label="Status" :options="$statuses" value="{{ $teacher->status ?? 'active' }}" required /></div>

    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($teacher) ? 'Update' : 'Add' }} Teacher</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
