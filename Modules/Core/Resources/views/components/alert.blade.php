{{-- <x-alert type="success|error|info|warning">...</x-alert> --}}
@props(['type' => 'info'])

<div {{ $attributes->merge(['class' => "alert alert-{$type}", 'role' => 'alert']) }}>
    {{ $slot }}
</div>
