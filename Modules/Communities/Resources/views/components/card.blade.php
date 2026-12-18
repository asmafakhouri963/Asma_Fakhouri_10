{{--
    Anonymous component: display only, no logic.
    <x-communities::card :community="$community" />
--}}
@props(['community'])

<article {{ $attributes->merge(['class' => 'card']) }}>
    <h3><a href="{{ route('communities.show', $community) }}">{{ $community->name }}</a></h3>
    <div class="muted">📍 {{ $community->city }} · {{ $community->members_count ?? 0 }} عضو</div>
    @if ($community->description)
        <p>{{ \Illuminate\Support\Str::limit($community->description, 120) }}</p>
    @endif
    {{ $slot }}
</article>
