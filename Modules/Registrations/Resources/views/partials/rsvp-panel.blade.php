{{-- Added to the event page by the Registrations module. Data comes from RsvpPanelComposer. --}}
<div class="card">
    <h3>التسجيل</h3>

    @if ($registration && $registration->status->isActive())
        <p>حالتك: <x-status-badge :status="$registration->status" /></p>

        @if ($registration->check_in_code)
            <p>رمز الدخول: <code class="code">{{ $registration->check_in_code }}</code></p>
        @endif

        @if ($waitlistRank)
            <p class="muted">ترتيبك في قائمة الانتظار: {{ $waitlistRank }}</p>
        @endif

        @if ($canCancel)
            <x-confirm :action="route('registrations.destroy', $registration)" method="DELETE" label="إلغاء التسجيل">
                يمكنك الإلغاء حتى @datetime($cancelDeadline). متأكد؟
            </x-confirm>
        @else
            <p class="muted">انتهت مهلة الإلغاء (3 ساعات قبل البداية).</p>
        @endif
    @elseif ($registration && $registration->status === \Modules\Registrations\Enums\RegistrationStatus::Attended)
        <x-alert type="success">سجّلت حضورك، شكراً لمشاركتك!</x-alert>
    @elseif ($event && $event->acceptsRegistrations)
        @auth
            <form method="POST" action="{{ route('registrations.store', $event->id) }}">
                @csrf
                <x-button type="submit" class="block">
                    {{ $event->hasFreeSeat() ? 'سجّل حضورك' : 'انضم لقائمة الانتظار' }}
                </x-button>
            </form>
        @else
            <x-button :href="route('login')" class="block">سجّل الدخول للتسجيل</x-button>
        @endauth
    @else
        <p class="muted">التسجيل مغلق لهذه الفعالية.</p>
    @endif

    @if ($waitlistCount > 0)
        <p class="muted">في قائمة الانتظار: {{ $waitlistCount }}</p>
    @endif
</div>
