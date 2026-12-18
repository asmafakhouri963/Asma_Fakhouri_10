<article {{ $attributes->class(['card', 'event-card', 'almost-full' => $almostFull]) }}>
    @if ($coverUrl)
        <img class="cover" src="{{ $coverUrl }}" alt="{{ $event->title }}" loading="lazy">
    @else
        <div class="cover" aria-hidden="true"></div>
    @endif

    <div class="body">
        <div>
            <x-status-badge :status="$event->type" />
            @if ($event->members_only)
                <span class="badge badge-gray">للأعضاء فقط</span>
            @endif
        </div>

        <h3><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3>

        <div class="meta">🗓️ @datetime($event->starts_at)</div>
        <div class="meta">📍 {{ $event->city ?? 'أونلاين' }}@if ($event->venue) · {{ $event->venue }}@endif</div>
        @if ($community)
            <div class="meta">👥 <a href="{{ route('communities.show', $community->slug) }}">{{ $community->name }}</a></div>
        @endif

        <div class="footer-row">
            <span @class(['seats', 'full' => $isFull])>@seats($event)</span>
            @if ($event->relationLoaded('category'))
                <span class="muted">{{ $event->category->name }}</span>
            @endif
        </div>

        {{ $slot ?? '' }}
    </div>
</article>
