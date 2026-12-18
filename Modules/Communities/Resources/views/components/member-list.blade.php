{{-- <x-communities::member-list :members="$community->members" /> --}}
@props(['members'])

<ul {{ $attributes->merge(['class' => 'menu']) }}>
    @forelse ($members as $member)
        <li>
            {{ $member->name }}
            <x-status-badge :status="$member->pivot->role" />
        </li>
    @empty
        <li class="muted">لا يوجد أعضاء بعد.</li>
    @endforelse
</ul>
