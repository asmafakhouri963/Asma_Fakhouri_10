{{-- Uses the app layout so the page follows the CSP (no inline styles). --}}
<x-layouts.app>
    <x-slot:title>انتهت صلاحية الصفحة</x-slot:title>

    <div class="card error-page">
        <div class="error-code">419</div>
        <p>انتهت صلاحية النموذج. حدّث الصفحة وحاول مرة أخرى.</p>
        <x-button href="/">العودة للرئيسية</x-button>
    </div>
</x-layouts.app>
