<x-layouts.organizer>
    <x-slot:title>فعاليات {{ $community->name }}</x-slot:title>

    <x-slot:actions>
        <x-button :href="route('organizer.events.create', $community->id)">+ فعالية جديدة</x-button>
    </x-slot:actions>

    <x-slot:community>
        <a href="{{ route('communities.show', $community->slug) }}">{{ $community->name }}</a>
    </x-slot:community>

    @if ($events->isEmpty())
        <x-empty-state icon="📅">لا توجد فعاليات بعد.</x-empty-state>
    @else
        <div class="card">
            <table class="table">
                <thead>
                    <tr><th>الفعالية</th><th>الموعد</th><th>المقاعد</th><th>الحالة</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td>@datetime($event->starts_at)</td>
                            <td>{{ $event->seats_taken }} / {{ $event->capacity }}</td>
                            <td><x-status-badge :status="$event->status" /></td>
                            <td class="page-actions">
                                <x-button variant="ghost" :href="route('organizer.events.edit', $event->id)">تعديل</x-button>
                                {{-- Registrations module: registrants & check-in link --}}
                                <x-extension-slot name="organizer.event.actions" :context="['eventId' => $event->id]" />
                                @if ($event->status->canBePublished())
                                    <form method="POST" action="{{ route('organizer.events.publish', $event->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-button type="submit">نشر</x-button>
                                    </form>
                                @endif
                                @if ($event->status->canBeCancelled())
                                    <x-confirm :action="route('organizer.events.cancel', $event->id)" method="PATCH" label="إلغاء">
                                        سيتم إلغاء الفعالية وإبلاغ كل المسجلين. متأكد؟
                                    </x-confirm>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $events->links() }}
        </div>
    @endif
</x-layouts.organizer>
