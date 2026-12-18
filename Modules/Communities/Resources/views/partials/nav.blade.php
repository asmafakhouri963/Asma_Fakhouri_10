<a href="{{ route('communities.index') }}" @class(['active' => request()->routeIs('communities.*')])>المجتمعات</a>
@auth
    <a href="{{ route('organizer.home') }}" @class(['active' => request()->routeIs('organizer.*')])>لوحة المنظم</a>
@endauth
