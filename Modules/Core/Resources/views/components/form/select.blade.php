{{--
    <x-form.select name="type" label="النوع" :options="['in_person' => 'حضوري']" :value="$event->type?->value" />
--}}
@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null])

<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->class(['input', 'is-invalid' => $errors->has($name)]) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <small class="error">{{ $message }}</small>
    @enderror
</div>
