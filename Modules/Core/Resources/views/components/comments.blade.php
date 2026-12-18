{{--
    Polymorphic comments for any commentable model.
    <x-comments type="event" :id="$event->id" :comments="$event->comments" />
--}}
@props(['type', 'id', 'comments'])

<section {{ $attributes->merge(['class' => 'card comments']) }}>
    <h2>التعليقات ({{ $comments->count() }})</h2>

    @forelse ($comments as $comment)
        <article class="comment">
            <div class="comment-meta">
                <strong>{{ $comment->user->name }}</strong>
                <span class="muted">@datetime($comment->created_at)</span>
            </div>
            {{-- {{ }} escapes HTML; pre-line keeps the user's line breaks without trusting HTML --}}
            <p class="pre-line">{{ $comment->body }}</p>
        </article>
    @empty
        <x-empty-state icon="💬">لا توجد تعليقات بعد.</x-empty-state>
    @endforelse

    @auth
        <form method="POST" action="{{ route('comments.store', ['type' => $type, 'id' => $id]) }}">
            @csrf
            <x-form.textarea name="body" label="أضف تعليقاً" rows="3" />
            <x-button type="submit">نشر</x-button>
        </form>
    @else
        <p class="muted"><a href="{{ route('login') }}">سجّل الدخول</a> لإضافة تعليق.</p>
    @endauth
</section>
