<x-layouts.organizer>
    <x-slot:title>تعديل: {{ $event->title }}</x-slot:title>
    <x-slot:community>{{ $community->name }}</x-slot:community>

    @if ($event->cover)
        <img class="detail-hero" src="{{ $event->cover->url() }}" alt="{{ $event->title }}">
    @endif

    <x-events::form
        :action="route('organizer.events.update', $event->id)"
        method="PUT"
        :event="$event"
        :categories="$categories"
        :types="$types"
        submit="حفظ التعديلات" />
</x-layouts.organizer>
