{{-- Uses the app layout so the page follows the CSP (no inline styles). --}}
<x-layouts.app>
    <x-slot:title>غير مسموح</x-slot:title>

    <div class="card error-page">
        <div class="error-code">403</div>
        <p>ليس لديك صلاحية للوصول إلى هذه الصفحة.</p>
        <x-button href="/">العودة للرئيسية</x-button>
    </div>
</x-layouts.app>
