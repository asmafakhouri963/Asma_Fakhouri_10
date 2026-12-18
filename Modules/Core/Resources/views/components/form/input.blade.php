{{--
    Label + input + old() value + validation error, in one place.
    <x-form.input name="title" label="العنوان" required />
    <x-form.input name="starts_at" type="datetime-local" label="البداية" :value="$value" />
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])

<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type !== 'file' && $type !== 'password') value="{{ old($name, $value) }}" @endif
        {{ $attributes->class(['input', 'is-invalid' => $errors->has($name)]) }}
    >
    @if ($hint)
        <small class="muted">{{ $hint }}</small>
    @endif
    @error($name)
        <small class="error">{{ $message }}</small>
    @enderror
</div>
