<x-layouts.app>
    <x-slot:title>تسجيل الدخول</x-slot:title>

    <div class="card narrow">
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <x-form.input name="email" type="email" label="البريد الإلكتروني" required autofocus />
            <x-form.input name="password" type="password" label="كلمة المرور" required />
            <label class="checkbox"><input type="checkbox" name="remember" value="1"> تذكرني</label>
            <x-button type="submit" class="block">دخول</x-button>
        </form>
        <p class="muted">ما عندك حساب؟ <a href="{{ route('register') }}">أنشئ حساباً</a></p>
    </div>
</x-layouts.app>
