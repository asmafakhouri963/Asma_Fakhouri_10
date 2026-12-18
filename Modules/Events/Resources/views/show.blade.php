<x-layouts.app>
    <x-slot:title>{{ $event->title }}</x-slot:title>

    <x-slot:actions>
        <x-status-badge :status="$event->status" />
        @organizer($event->community_id)
            <x-button variant="ghost" :href="route('organizer.events.edit', $event->id)">تعديل الفعالية</x-button>
        @endorganizer
    </x-slot:actions>

    <x-slot:sidebar>
        <div class="card">
            <dl class="kv">
                <dt>الموعد</dt><dd>@datetime($event->starts_at)</dd>
                <dt>ينتهي</dt><dd>@datetime($event->ends_at)</dd>
                <dt>النوع</dt><dd><x-status-badge :status="$event->type" /></dd>
                @if ($event->city)
                    <dt>المكان</dt><dd>{{ $event->city }} · {{ $event->venue }}</dd>
                @endif
                <dt>التصنيف</dt><dd>{{ $event->category->name }}</dd>
                <dt>المقاعد</dt><dd>@seats($event) من {{ $event->capacity }}</dd>
                @if ($community)
                    <dt>المجتمع</dt><dd><a href="{{ route('communities.show', $community->slug) }}">{{ $community->name }}</a></dd>
                @endif
            </dl>
            @if ($event->members_only)
                <x-alert type="info" class="mt">هذه الفعالية لأعضاء المجتمع فقط.</x-alert>
            @endif
        </div>

        {{-- The Registrations module adds the RSVP / cancel / waitlist panel here. --}}
        <x-extension-slot name="event.show.sidebar" :context="['eventId' => $event->id]" />
    </x-slot:sidebar>

    @if ($event->cover)
        <img class="detail-hero" src="{{ $event->cover->url() }}" alt="{{ $event->title }}">
    @endif

    {{-- Escaped output: a script typed in the description is shown as text, never executed. --}}
    <div class="card pre-line">{{ $event->description }}</div>

    <x-comments type="event" :id="$event->id" :comments="$event->comments" />
</x-layouts.app>
