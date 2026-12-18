{{--
    Main layout.
    Slots:
      $slot      (default) page body
      $title     (named, required) page heading and <title>
      $actions   (named, optional) buttons at the top of the page
      $sidebar   (named, optional) side column
--}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trim(strip_tags((string) $title)) }} — لَمّة</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <a href="{{ url('/') }}" class="brand">لَمّة</a>

        {{-- Each module adds its own links (see ViewSlots). --}}
        <nav class="nav">
            <x-extension-slot name="nav.links" />
        </nav>

        <div class="nav-user">
            @auth
                <span class="muted">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button variant="ghost" type="submit">خروج</x-button>
                </form>
            @else
                <a href="{{ route('login') }}">دخول</a>
                <x-button :href="route('register')">إنشاء حساب</x-button>
            @endauth
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif
        @if (session('error'))
            <x-alert type="error">{{ session('error') }}</x-alert>
        @endif

        <div class="page-header">
            <h1>{{ $title }}</h1>
            @isset($actions)
                <div class="page-actions">{{ $actions }}</div>
            @endisset
        </div>

        @isset($sidebar)
            <div class="with-sidebar">
                <aside class="sidebar">{{ $sidebar }}</aside>
                <section>{{ $slot }}</section>
            </div>
        @else
            {{ $slot }}
        @endisset
    </main>

    <footer class="footer muted">لَمّة — منصة فعاليات المجتمعات المحلية</footer>
</body>
</html>
