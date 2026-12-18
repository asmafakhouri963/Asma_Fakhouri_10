{{-- <x-form.textarea name="description" label="الوصف" :value="$event->description" rows="6" /> --}}
@props(['name', 'label', 'value' => null])

<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['input', 'is-invalid' => $errors->has($name)])->merge(['rows' => 4]) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <small class="error">{{ $message }}</small>
    @enderror
</div>
