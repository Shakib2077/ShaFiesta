@php $info = school_info(); $logo = school_logo_url(); @endphp
<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>
body{margin:0;padding:0;font-family:sans-serif}.card{width:100%;height:100%;border:2px solid #16a34a;border-radius:10px;overflow:hidden}
.header{background:#16a34a;color:#fff;text-align:center;padding:8px 10px}.header h2{margin:0;font-size:14px}.header p{margin:2px 0 0;font-size:9px;opacity:.85}
.body{display:flex;padding:10px;gap:10px}.photo img{width:65px;height:72px;object-fit:cover;border-radius:5px;border:1px solid #ccc}
.info{flex:1;font-size:10px;line-height:1.7}.info .name{font-size:13px;font-weight:bold;margin-bottom:3px}.info span{color:#666}
.footer{text-align:center;font-size:8px;color:#999;border-top:1px solid #eee;padding:3px}
</style></head><body>
<div class="card">
<div class="header">
@if($logo)<img src="{{ $logo }}" style="height:28px;vertical-align:middle;border-radius:50%;background:#fff;padding:1px;margin-right:5px">@endif
<h2>{{ $info['school_name'] ?? 'SHAFIESTA' }}</h2><p>TEACHER ID</p></div>
<div class="body">
<div class="photo">@if($teacher->photo)<img src="{{ public_path('storage/'.$teacher->photo) }}">@else<div style="width:65px;height:72px;background:#f1f5f9;text-align:center;line-height:72px;font-size:24px">👤</div>@endif</div>
<div class="info"><div class="name">{{ $teacher->name }}</div><div><span>ID:</span> {{ $teacher->teacher_id }}</div><div><span>Designation:</span> {{ $teacher->designation ?? '-' }}</div><div><span>Phone:</span> {{ $teacher->phone ?? '-' }}</div></div>
</div>
<div class="footer">{{ $info['school_phone'] ?? '' }} · {{ $info['school_email'] ?? '' }}</div>
</div></body></html>
