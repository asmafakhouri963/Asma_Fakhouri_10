{{-- Uses the app layout so the page follows the CSP (no inline styles). --}}
<x-layouts.app>
    <x-slot:title>الصفحة غير موجودة</x-slot:title>

    <div class="card error-page">
        <div class="error-code">404</div>
        <p>الرابط الذي فتحته غير موجود أو تم حذفه.</p>
        <x-button href="/">العودة للرئيسية</x-button>
    </div>
</x-layouts.app>
