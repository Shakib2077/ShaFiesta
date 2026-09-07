@props([
    'name', 'label' => null, 'value' => null, 'required' => false, 'rows' => 3,
    'placeholder' => null, 'hint' => null, 'wrapper' => 'mb-3',
])
<div class="{{ $wrapper }}">
    @if($label)
        <label for="{{ $name }}" class="form-label {{ $required ? 'required' : '' }}">{{ $label }}</label>
    @endif
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
              class="form-control @error($name) is-invalid @enderror"
              @if($required) required @endif
              @if($placeholder) placeholder="{{ $placeholder }}" @endif>{{ old($name, $value ?? '') }}</textarea>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($hint)<div class="form-text">{{ $hint }}</div>@endif
</div>
