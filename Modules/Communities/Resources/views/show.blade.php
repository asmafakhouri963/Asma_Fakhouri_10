<x-layouts.app>
    <x-slot:title>{{ $community->name }}</x-slot:title>

    <x-slot:actions>
        @auth
            @member($community)
                <x-status-badge :status="\Modules\Communities\Enums\MemberRole::Member" />
            @else
                <form method="POST" action="{{ route('communities.join', $community) }}">
                    @csrf
                    <x-button type="submit">انضم للمجتمع</x-button>
                </form>
            @endmember
        @else
            <x-button :href="route('login')">سجّل الدخول للانضمام</x-button>
        @endauth

        @organizer($community)
            <x-extension-slot name="community.organizer-actions" :context="['communityId' => $community->id]" />
        @endorganizer
    </x-slot:actions>

    <x-slot:sidebar>
        <div class="card">
            <div class="muted">📍 {{ $community->city }}</div>
            <h3>الأعضاء ({{ $community->members_count }})</h3>
            <x-communities::member-list :members="$community->members" />
        </div>
    </x-slot:sidebar>

    @if ($community->description)
        <div class="card pre-line">{{ $community->description }}</div>
    @endif

    {{-- The Events module adds the "upcoming events" section here. --}}
    <x-extension-slot name="community.show.main" :context="['communityId' => $community->id]" />

    <x-comments type="community" :id="$community->id" :comments="$community->comments" />
</x-layouts.app>
