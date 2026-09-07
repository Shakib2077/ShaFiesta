@props(['name', 'label' => null, 'checked' => false, 'hint' => null, 'wrapper' => 'mb-3'])
<div class="{{ $wrapper }}">
    <div class="form-check form-switch ps-0 d-flex align-items-center gap-2">
        <input class="form-check-input ms-0 mt-0 @error($name) is-invalid @enderror"
               type="checkbox" role="switch" id="{{ $name }}" name="{{ $name }}" value="1"
               @checked(old($name, $checked))>
        <label class="form-check-label" for="{{ $name }}">{{ $label }}</label>
    </div>
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    @if($hint)<div class="form-text">{{ $hint }}</div>@endif
</div>
