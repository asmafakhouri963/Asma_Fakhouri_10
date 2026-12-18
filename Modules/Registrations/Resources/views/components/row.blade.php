{{--
    One registration in "My registrations".
    <x-registrations::row :registration="$registration" :event="$registration->eventSnapshot" />
--}}
@props(['registration', 'event' => null])

<tr {{ $attributes }}>
    <td>
        @if ($event)
            <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
        @else
            <span class="muted">فعالية محذوفة</span>
        @endif
    </td>
    <td>@if ($event) @datetime($event->startsAt) @endif</td>
    <td><x-status-badge :status="$registration->status" /></td>
    <td>
        @if ($registration->check_in_code)
            <code class="code">{{ $registration->check_in_code }}</code>
        @elseif ($registration->waitlist_position)
            <span class="muted">انتظار #{{ $registration->waitlist_position }}</span>
        @endif
    </td>
</tr>
