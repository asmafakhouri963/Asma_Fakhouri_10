<x-layouts.organizer>
    <x-slot:title>مجتمعاتي</x-slot:title>

    @if ($communities->isEmpty())
        <x-empty-state icon="🗂️">أنت لست منظماً في أي مجتمع حالياً.</x-empty-state>
    @else
        <div class="grid">
            @foreach ($communities as $community)
                <x-communities::card :community="$community">
                    <x-extension-slot name="community.organizer-actions" :context="['communityId' => $community->id]" />
                </x-communities::card>
            @endforeach
        </div>
    @endif
</x-layouts.organizer>
