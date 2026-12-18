<x-layouts.app>
    <x-slot:title>إنشاء حساب</x-slot:title>

    <div class="card narrow">
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <x-form.input name="name" label="الاسم" required autofocus />
            <x-form.input name="email" type="email" label="البريد الإلكتروني" required />
            <x-form.input name="password" type="password" label="كلمة المرور" hint="8 أحرف على الأقل، فيها حروف وأرقام" required />
            <x-form.input name="password_confirmation" type="password" label="تأكيد كلمة المرور" required />
            <x-button type="submit" class="block">إنشاء الحساب</x-button>
        </form>
    </div>
</x-layouts.app>
