@props([
    'name', 'label' => null, 'options' => [], 'value' => null, 'required' => false,
    'placeholder' => null, 'hint' => null, 'wrapper' => 'mb-3',
    'depend' => null, 'source' => null, 'disabled' => false, 'multiple' => false,
])
@php
    $selected = old($name, is_array($value) ? $value : ($value ?? ''));
@endphp
<div class="{{ $wrapper }}">
    @if($label)
        <label for="{{ $name }}" class="form-label {{ $required ? 'required' : '' }}">{{ $label }}</label>
    @endif
    <select
        id="{{ $name }}" name="{{ $multiple ? $name.'[]' : $name }}"
        class="form-select @error($name) is-invalid @enderror"
        @if($required) required @endif
        @if($depend) data-depend="{{ $depend }}" @endif
        @if($source) data-source="{{ $source }}" @endif
        @if($disabled) disabled @endif
        @if($multiple) multiple size="6" @endif
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $optValue => $optLabel)
            @if(is_array($optLabel))
                <optgroup label="{{ $optValue }}">
                    @foreach($optLabel as $gv => $gl)
                        <option value="{{ $gv }}" @selected(in_array($gv, (array) $selected))>{{ $gl }}</option>
                    @endforeach
                </optgroup>
            @else
                <option value="{{ $optValue }}" @selected(in_array($optValue, (array) $selected))>{{ $optLabel }}</option>
            @endif
        @endforeach
    </select>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($hint)<div class="form-text">{{ $hint }}</div>@endif
</div>
