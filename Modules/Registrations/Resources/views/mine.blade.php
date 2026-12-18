<x-layouts.app>
    <x-slot:title>تسجيلاتي</x-slot:title>

    @if ($registrations->isEmpty())
        <x-empty-state icon="🎟️">
            لم تسجّل في أي فعالية بعد.
            <x-slot:action><x-button :href="route('events.index')">تصفّح الفعاليات</x-button></x-slot:action>
        </x-empty-state>
    @else
        <div class="card">
            <table class="table">
                <thead><tr><th>الفعالية</th><th>الموعد</th><th>الحالة</th><th>رمز الدخول</th></tr></thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <x-registrations::row :registration="$registration" :event="$registration->eventSnapshot" />
                    @endforeach
                </tbody>
            </table>
            {{ $registrations->links() }}
        </div>
    @endif
</x-layouts.app>
