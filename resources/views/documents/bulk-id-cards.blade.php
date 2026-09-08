@php $info = school_info(); $logo = school_logo_url(); @endphp
<!DOCTYPE html>
<html><head><meta charset="utf-8">
<style>
body{margin:0;padding:10px;font-family:sans-serif}
.cards{display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
.card-item{width:340px;height:210px;border:2px solid #1e40af;border-radius:10px;overflow:hidden;font-size:9px;page-break-inside:avoid}
.card-header{background:#1e40af;color:#fff;text-align:center;padding:4px;font-size:10px;font-weight:bold}
.card-header small{font-weight:normal;font-size:8px;opacity:.8}
.card-body{display:flex;padding:6px;gap:8px}
.card-photo img{width:50px;height:55px;object-fit:cover;border-radius:4px;border:1px solid #ddd}
.card-info{flex:1;line-height:1.5}
.card-info .name{font-weight:bold;font-size:11px}
</style></head><body>
<div class="cards">
@foreach($students as $student)
<div class="card-item">
    <div class="card-header">
        @if($logo)<img src="{{ $logo }}" style="height:20px;vertical-align:middle;border-radius:50%;background:#fff;padding:1px;margin-right:4px">@endif
        {{ $info['school_name'] ?? 'SHAFIESTA' }}
        <br><small>{{ $info['school_address'] ?? '' }}</small>
    </div>
    <div class="card-body">
        <div class="card-photo">
            @if($student->photo)<img src="{{ public_path('storage/'.$student->photo) }}">
            @else<div style="width:50px;height:55px;background:#f1f5f9;text-align:center;line-height:55px;font-size:16px">👤</div>@endif
        </div>
        <div class="card-info">
            <div class="name">{{ $student->name }}</div>
            <div><span style="color:#666">ID:</span> {{ $student->student_id }}</div>
            <div><span style="color:#666">Adm:</span> {{ $student->admission_number }}</div>
            <div><span style="color:#666">Class:</span> {{ $student->schoolClass?->name ?? '-' }} {{ $student->section ? '- '.$student->section->name : '' }}</div>
            <div><span style="color:#666">Roll:</span> {{ $student->roll ?? '-' }}</div>
            <div><span style="color:#666">Year:</span> {{ $student->academicYear?->name ?? '-' }}</div>
        </div>
    </div>
</div>
@endforeach
</div>
</body></html>
