@csrf
<div class="row g-3">
    <div class="col-md-8"><x-input name="title" label="Notice title" value="{{ $notice->title ?? '' }}" required placeholder="e.g. Half-yearly Exam Routine" /></div>
    <div class="col-md-4">
        <x-select name="audience" label="Audience" :options="['all'=>'Everyone','students'=>'Students','teachers'=>'Teachers','staff'=>'Staff','parents'=>'Parents']" value="{{ $notice->audience ?? 'all' }}" required />
    </div>
    <div class="col-12"><x-textarea name="body" label="Notice body" rows="6" value="{{ $notice->body ?? '' }}" required placeholder="Write the full announcement…" /></div>
    <div class="col-md-6"><x-input name="publish_date" label="Publish date" type="date" value="{{ isset($notice->publish_date) && $notice->publish_date ? $notice->publish_date->format('Y-m-d') : date('Y-m-d') }}" /></div>
    <div class="col-md-6 d-flex align-items-end pb-3"><x-check name="is_published" label="Publish immediately" :checked="$notice->is_published ?? true" /></div>
    <div class="col-12 mt-1">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($notice) ? 'Update Notice' : 'Publish Notice' }}</button>
        <a href="{{ route('notices.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
