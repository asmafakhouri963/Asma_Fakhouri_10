{{-- Added to the community page by the Events module. $events comes from CommunityEventsComposer. --}}
<section class="card">
    <h2>الفعاليات القادمة</h2>
    @if ($events->isEmpty())
        <x-empty-state icon="📅">لا توجد فعاليات قادمة لهذا المجتمع.</x-empty-state>
    @else
        <div class="grid">
            @foreach ($events as $event)
                <x-events::card :event="$event" />
            @endforeach
        </div>
    @endif
</section>
