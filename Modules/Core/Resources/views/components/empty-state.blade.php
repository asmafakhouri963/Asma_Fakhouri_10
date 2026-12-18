{{-- <x-empty-state>لا توجد فعاليات</x-empty-state> --}}
@props(['icon' => '○'])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <div class="empty-icon" aria-hidden="true">{{ $icon }}</div>
    <p>{{ $slot }}</p>
    @isset($action)
        <div>{{ $action }}</div>
    @endisset
</div>
