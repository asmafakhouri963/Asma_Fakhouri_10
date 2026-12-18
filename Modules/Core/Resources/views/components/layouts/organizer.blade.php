{{--
    Organizer dashboard layout, built on top of <x-layouts.app>.
    Slots:
      $slot       (default) page body
      $title      (named, required)
      $actions    (named, optional)
      $community  (named, optional) context shown under the menu (community name...)
--}}
<x-layouts.app>
    <x-slot:title>{{ $title }}</x-slot:title>

    @isset($actions)
        <x-slot:actions>{{ $actions }}</x-slot:actions>
    @endisset

    <x-slot:sidebar>
        <div class="card">
            <strong>لوحة المنظم</strong>
            <ul class="menu">
                <li><a href="{{ route('organizer.home') }}">مجتمعاتي</a></li>
            </ul>
            @isset($community)
                <div class="sidebar-context">{{ $community }}</div>
            @endisset
        </div>
    </x-slot:sidebar>

    {{ $slot }}
</x-layouts.app>
