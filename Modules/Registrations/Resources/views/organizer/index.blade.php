<x-layouts.organizer>
    <x-slot:title>المسجلون: {{ $event->title }}</x-slot:title>
    <x-slot:community>🗓️ @datetime($event->startsAt) · @seats($event)</x-slot:community>

    <div class="card">
        <h3>تسجيل الحضور برمز الدخول</h3>
        <form method="POST" action="{{ route('organizer.registrations.check-in', $event->id) }}" class="filters">
            @csrf
            <x-form.input name="code" label="رمز الدخول" maxlength="8" autocomplete="off" required />
            <div class="field"><x-button type="submit">تسجيل الحضور</x-button></div>
        </form>
    </div>

    <div class="card">
        @if ($registrants->isEmpty())
            <x-empty-state icon="🎟️">لا يوجد مسجلون بعد.</x-empty-state>
        @else
            <table class="table">
                <thead><tr><th>الاسم</th><th>البريد</th><th>الحالة</th><th>الانتظار</th><th>الحضور</th></tr></thead>
                <tbody>
                    @foreach ($registrants as $registration)
                        <tr>
                            <td>{{ $registration->user->name }}</td>
                            <td>{{ $registration->user->email }}</td>
                            <td><x-status-badge :status="$registration->status" /></td>
                            <td>{{ $registration->waitlist_position ?? '—' }}</td>
                            <td>@datetime($registration->checked_in_at)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $registrants->links() }}
        @endif
    </div>
</x-layouts.organizer>
