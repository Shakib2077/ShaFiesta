@csrf
<div class="row g-3">
    <div class="col-md-6">
        <x-select name="class_id" label="Class" :options="$classes->pluck('name', 'id')" value="{{ $section->class_id ?? old('class_id') }}" required placeholder="Select class" />
    </div>
    <div class="col-md-6">
        <x-input name="name" label="Section name" value="{{ $section->name ?? '' }}" required placeholder="e.g. A, B, C" hint="Unique per class." />
    </div>
    <div class="col-md-4">
        <x-input name="room" label="Room / Room no." value="{{ $section->room ?? '' }}" placeholder="e.g. Room 201" />
    </div>
    <div class="col-md-4">
        <x-input name="capacity" label="Capacity" type="number" min="1" max="300" value="{{ $section->capacity ?? 40 }}" required />
    </div>
    <div class="col-md-4">
        <x-select name="class_teacher_id" label="Class teacher" :options="$teachers->pluck('name', 'id')" value="{{ $section->class_teacher_id ?? '' }}" placeholder="Not assigned" />
    </div>
    <div class="col-12 mt-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($section) ? 'Update' : 'Create' }} Section</button>
        <a href="{{ route('sections.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
