@csrf
<div class="row g-3">
    <div class="col-md-8">
        <x-input name="name" label="Session name" value="{{ $year->name ?? '' }}" required placeholder="e.g. 2026 – 2027" hint="A label for this academic session." />
    </div>
    <div class="col-md-6">
        <x-input name="start_date" label="Start date" type="date" value="{{ isset($year) && $year->start_date ? $year->start_date->format('Y-m-d') : '' }}" required />
    </div>
    <div class="col-md-6">
        <x-input name="end_date" label="End date" type="date" value="{{ isset($year) && $year->end_date ? $year->end_date->format('Y-m-d') : '' }}" required />
    </div>
    <div class="col-12">
        <x-check name="is_active" label="Set as the active academic year" checked="{{ ($year->is_active ?? false) || !\App\Models\AcademicYear::where('is_active', true)->exists() }}" hint="Making this year active automatically deactivates any other active year." />
    </div>
    <div class="col-12 mt-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($year) ? 'Update' : 'Create' }} Academic Year</button>
        <a href="{{ route('academic-years.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
