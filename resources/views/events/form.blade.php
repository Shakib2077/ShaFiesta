@csrf
<div class="row g-3">
    <div class="col-md-8"><x-input name="title" label="Event title" value="{{ $event->title ?? '' }}" required placeholder="e.g. Annual Sports Day 2026" /></div>
    <div class="col-md-4"><x-input name="location" label="Location" value="{{ $event->location ?? '' }}" placeholder="Main playground / Hall 1" /></div>
    <div class="col-12"><x-textarea name="description" label="Description (optional)" rows="3" value="{{ $event->description ?? '' }}" /></div>
    <div class="col-md-4"><x-input name="event_date" label="Event date" type="date" value="{{ isset($event->event_date) && $event->event_date ? $event->event_date->format('Y-m-d') : '' }}" required /></div>
    <div class="col-md-4"><x-input name="start_time" label="Start time" type="time" value="{{ $event->start_time ?? '' }}" /></div>
    <div class="col-md-4 d-flex align-items-end pb-3"><x-check name="is_published" label="Visible on dashboard alerts" :checked="$event->is_published ?? true" /></div>
    <div class="col-12 mt-1">
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ isset($event) ? 'Update' : 'Add' }} Event</button>
        <a href="{{ route('events.index') }}" class="btn btn-light px-4">Cancel</a>
    </div>
</div>
