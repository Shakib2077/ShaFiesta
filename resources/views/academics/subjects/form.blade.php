@csrf
<div class="row g-3">
    <div class="col-md-8">
        <x-input name="name" label="Subject name" value="{{ $subject->name ?? '' }}" required placeholder="e.g. Mathematics" />
    </div>
    <div class="col-md-4">
        <x-input name="code" label="Subject code" value="{{ $subject->code ?? '' }}" required placeholder="e.g. MATH" hint="Uppercased automatically." />
    </div>
    <div class="col-md-6">
        <x-select name="class_id" label="Class" :options="$classes->pluck('name', 'id')" value="{{ $subject->class_id ?? old('class_id') }}" required placeholder="Select class" />
    </div>
    <div class="col-md-6">
        <x-select name="type" label="Subject type" :options="['theory' => 'Theory', 'practical' => 'Practical', 'theory_practical' => 'Theory + Practical']" value="{{ $subject->type ?? 'theory' }}" required />
    </div>
    <div class="col-md-3"><x-input name="full_marks" label="Full marks" type="number" min="1" max="1000" value="{{ $subject->full_marks ?? 100 }}" required /></div>
    <div class="col-md-3"><x-input name="pass_marks" label="Pass marks" type="number" min="0" max="1000" value="{{ $subject->pass_marks ?? 33 }}" required /></div>
    <div class="col-md-3"><x-input name="theory_marks" label="Theory marks" type="number" min="0" max="1000" value="{{ $subject->theory_marks ?? 0 }}" required hint="Weight of the theory paper." /></div>
    <div class="col-md-3"><x-input name="practical_marks" label="Practical marks" type="number" min="0" max="1000" value="{{ $subject->practical_marks ?? 0 }}" required hint="Weight of practical/lab work." /></div>
    <div class="col-12 mt-2">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($subject) ? 'Update' : 'Create' }} Subject</button>
        <a href="{{ route('subjects.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
