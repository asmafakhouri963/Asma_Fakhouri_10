<x-layouts.organizer>
    <x-slot:title>فعالية جديدة</x-slot:title>
    <x-slot:community>{{ $community->name }}</x-slot:community>

    <x-events::form
        :action="route('organizer.events.store', $community->id)"
        :categories="$categories"
        :types="$types"
        submit="إنشاء الفعالية" />
</x-layouts.organizer>
