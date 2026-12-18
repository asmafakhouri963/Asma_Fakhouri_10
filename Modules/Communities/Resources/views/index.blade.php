<x-layouts.app>
    <x-slot:title>المجتمعات</x-slot:title>

    @if ($communities->isEmpty())
        <x-empty-state icon="👥">لا توجد مجتمعات بعد.</x-empty-state>
    @else
        <div class="grid">
            @foreach ($communities as $community)
                <x-communities::card :community="$community" />
            @endforeach
        </div>
        {{ $communities->links() }}
    @endif
</x-layouts.app>
