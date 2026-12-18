<x-layouts.app>
    <x-slot:title>الفعاليات القادمة</x-slot:title>

    <x-events::filters :filters="$filters" :cities="$cities" :categories="$categories" :types="$types" />

    @if ($events->isEmpty())
        <x-empty-state icon="📅">لا توجد فعاليات تطابق البحث.</x-empty-state>
    @else
        <div class="grid">
            @foreach ($events as $event)
                <x-events::card :event="$event" :community="$communities[$event->community_id] ?? null" />
            @endforeach
        </div>
        {{ $events->links() }}
    @endif
</x-layouts.app>
