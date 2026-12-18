{{-- <x-notifications::item :notification="$notification" /> --}}
@props(['notification'])

<article {{ $attributes->class(['comment', 'muted' => $notification->read_at !== null]) }}>
    <div class="comment-meta">
        <strong>{{ $notification->data['title'] ?? '' }}</strong>
        <span class="muted">@datetime($notification->created_at)</span>
    </div>
    @if (! empty($notification->data['check_in_code']))
        <p>رمز الدخول: <code class="code">{{ $notification->data['check_in_code'] }}</code></p>
    @endif
</article>
