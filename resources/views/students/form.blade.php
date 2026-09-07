@csrf
@php $student ??= null; @endphp
<div class="row g-3">
    <div class="col-12"><div class="divider-label">Photo</div></div>
    <div class="col-md-6">
        <label for="photo" class="form-label">Student photo</label>
        <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
        <div class="form-text">JPG or PNG · max 2 MB · used on the profile & ID card</div>
    </div>
    <div class="col-md-6 d-flex align-items-center">
        @if($student && $student->photo)
            <img src="{{ asset('storage/'.$student->photo) }}" style="width:72px;height:72px;border-radius:16px;object-fit:cover" alt="">
        @endif
    </div>

    <div class="col-12"><div class="divider-label">Personal Information</div></div>
    <div class="col-md-6"><x-input name="name" label="Full name" value="{{ $student->name ?? '' }}" required placeholder="Student's full legal name" /></div>
    <div class="col-md-3"><x-select name="gender" label="Gender" :options="$genders" value="{{ $student->gender ?? '' }}" required /></div>
    <div class="col-md-3"><x-input name="dob" label="Date of birth" type="date" value="{{ isset($student->dob) && $student->dob ? $student->dob->format('Y-m-d') : '' }}" /></div>
    <div class="col-md-3"><x-select name="blood_group" label="Blood group" :options="array_combine($bloodGroups, $bloodGroups)" value="{{ $student->blood_group ?? '' }}" placeholder="— Select —" /></div>
    <div class="col-md-3"><x-select name="religion" label="Religion" :options="array_combine($religions, $religions)" value="{{ $student->religion ?? '' }}" placeholder="— Select —" /></div>
    <div class="col-md-3"><x-input name="phone" label="Phone" value="{{ $student->phone ?? '' }}" placeholder="Student / family phone" /></div>
    <div class="col-md-3"><x-input name="emergency_contact" label="Emergency contact" value="{{ $student->emergency_contact ?? '' }}" placeholder="Guardian / relative phone" /></div>
    <div class="col-12"><x-textarea name="address" label="Address" rows="2" value="{{ $student->address ?? '' }}" /></div>

    <div class="col-12"><div class="divider-label">Admission & Academic Placement</div></div>
    <div class="col-md-4">
        <x-select name="academic_year_id" label="Academic year" :options="$academicYears->pluck('name', 'id')" value="{{ $student->academic_year_id ?? old('academic_year_id', current_academic_year()?->id) }}" placeholder="— Select session —" />
    </div>
    <div class="col-md-4"><x-input name="admission_date" label="Admission date" type="date" value="{{ isset($student->admission_date) && $student->admission_date ? $student->admission_date->format('Y-m-d') : date('Y-m-d') }}" /></div>
    <div class="col-md-4"><x-input name="previous_school" label="Previous school" value="{{ $student->previous_school ?? '' }}" placeholder="If transferring in" /></div>
    <div class="col-md-4">
        <x-select name="class_id" label="Class" :options="$classes->pluck('name', 'id')" value="{{ $student->class_id ?? '' }}" placeholder="Select class" depend="sec"
                  source="{{ route('api.sections-of-class', ['schoolClass' => '__VALUE__']) }}" />
    </div>
    <div class="col-md-4">
        <x-select name="section_id" label="Section" :options="$sections->pluck('name', 'id')" value="{{ $student->section_id ?? '' }}" placeholder="Choose class first" target="sec" />
    </div>
    <div class="col-md-4"><x-input name="roll" label="Roll number" type="number" min="1" max="9999" value="{{ $student->roll ?? '' }}" hint="Auto-assigned on promotion if left blank." /></div>

    <div class="col-12"><div class="divider-label">Lifecycle</div></div>
    <div class="col-md-6">
        <x-select name="status" label="Admission status" :options="array_combine($statuses, array_map('ucfirst', $statuses))" value="{{ $student->status ?? 'applied' }}" required hint="Students move through Applied → Admitted → Active → Promoted…" />
    </div>

    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($student) ? 'Save Changes' : 'Admit Student' }}</button>
        <a href="{{ route('students.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
