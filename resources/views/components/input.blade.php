@props([
    'name', 'label' => null, 'type' => 'text', 'value' => null, 'required' => false,
    'placeholder' => null, 'hint' => null, 'wrapper' => 'mb-3', 'autofocus' => false,
    'step' => null, 'min' => null, 'max' => null, 'maxlength' => null,
])
<div class="{{ $wrapper }}">
    @if($label)
        <label for="{{ $name }}" class="form-label {{ $required ? 'required' : '' }}">{{ $label }}</label>
    @endif
    <input
        id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        value="{{ old($name, $value ?? '') }}"
        class="form-control @error($name) is-invalid @enderror"
        @if($required) required @endif
        @if($placeholder) placeholder="{{ $placeholder }}" @endif
        @if($autofocus) autofocus @endif
        @if($step) step="{{ $step }}" @endif
        @if($min !== null) min="{{ $min }}" @endif
        @if($max !== null) max="{{ $max }}" @endif
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
    >
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($hint)<div class="form-text">{{ $hint }}</div>@endif
</div>
