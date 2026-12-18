{{--
    <x-button>Save</x-button>
    <x-button variant="danger" type="submit">Delete</x-button>
    <x-button :href="route('events.index')" variant="ghost">Back</x-button>
--}}
@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "btn btn-{$variant}"]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "btn btn-{$variant}"]) }}>{{ $slot }}</button>
@endif
