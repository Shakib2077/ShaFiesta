@csrf
<div class="row g-3">
    <div class="col-md-8"><x-input name="name" label="Exam name" value="{{ $exam->name ?? '' }}" required placeholder="e.g. First Terminal Exam 2026" /></div>
    <div class="col-md-4">
        <label class="form-label">Class (optional)</label>
        <select name="class_id" class="form-select">
            <option value="">Whole school</option>
            @foreach($classes as $c)<option value="{{ $c->id }}" @selected(($exam->class_id ?? null) === $c->id)>{{ $c->name }}</option>@endforeach
        </select>
        <div class="form-text">Leave blank for all classes.</div>
    </div>
    <div class="col-md-4"><x-input name="starts_on" label="Starts on" type="date" value="{{ isset($exam->starts_on) && $exam->starts_on ? $exam->starts_on->format('Y-m-d') : '' }}" required /></div>
    <div class="col-md-4"><x-input name="ends_on" label="Ends on" type="date" value="{{ isset($exam->ends_on) && $exam->ends_on ? $exam->ends_on->format('Y-m-d') : '' }}" required /></div>
    <div class="col-md-4">
        <x-select name="academic_year_id" label="Academic year" :options="$academicYears->pluck('name','id')" value="{{ $exam->academic_year_id ?? old('academic_year_id', current_academic_year()?->id) }}" placeholder="Current session" />
    </div>
    <div class="col-md-6"><x-select name="status" label="Status" :options="$statuses" value="{{ $exam->status ?? 'upcoming' }}" required /></div>
    <div class="col-md-6"><x-textarea name="description" label="Description (optional)" rows="2" value="{{ $exam->description ?? '' }}" /></div>
    <div class="col-12 mt-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($exam) ? 'Update' : 'Schedule' }} Exam</button>
        <a href="{{ route('exams.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
