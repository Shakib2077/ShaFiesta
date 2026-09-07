@props(['model', 'size' => '', 'name' => null])
@php
    $name ??= $model->name ?? '';
    $photo = $model->photo ?? null;
    $usePhoto = $photo && is_file(public_path('storage/'.$photo));
@endphp
@if($usePhoto)
    <img src="{{ asset('storage/'.$photo) }}" class="person-avatar {{ $size }}" alt="">
@else
    <span class="person-avatar {{ $size }}">{{ \App\Support\Avatar::initials($name) }}</span>
@endif
