@csrf
<div class="row g-3">
    <div class="col-md-8">
        <x-input name="name" label="Class name" value="{{ $schoolClass->name ?? '' }}" required placeholder="e.g. Class Six / Grade 6" />
    </div>
    <div class="col-md-4">
        <x-input name="code" label="Class code" value="{{ $schoolClass->code ?? '' }}" required placeholder="e.g. VI" hint="Short unique code, uppercased automatically." />
    </div>
    <div class="col-md-6">
        <x-input name="capacity" label="Seat capacity" type="number" min="1" max="200" value="{{ $schoolClass->capacity ?? 40 }}" required />
    </div>
    <div class="col-12">
        <x-textarea name="description" label="Description (optional)" rows="3" value="{{ $schoolClass->description ?? '' }}" placeholder="Any notes about this class level" />
    </div>
    <div class="col-12 mt-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($schoolClass) ? 'Update' : 'Create' }} Class</button>
        <a href="{{ route('classes.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
