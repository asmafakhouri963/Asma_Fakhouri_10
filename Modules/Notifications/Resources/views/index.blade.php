<x-layouts.app>
    <x-slot:title>الإشعارات</x-slot:title>

    <x-slot:actions>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <x-button variant="ghost" type="submit">تعليم الكل كمقروء</x-button>
        </form>
    </x-slot:actions>

    <div class="card">
        @forelse ($notifications as $notification)
            <x-notifications::item :notification="$notification" />
        @empty
            <x-empty-state icon="🔔">لا توجد إشعارات.</x-empty-state>
        @endforelse
        {{ $notifications->links() }}
    </div>
</x-layouts.app>
