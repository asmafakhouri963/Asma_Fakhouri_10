{{-- Uses the app layout so the page follows the CSP (no inline styles). --}}
<x-layouts.app>
    <x-slot:title>طلبات كثيرة</x-slot:title>

    <div class="card error-page">
        <div class="error-code">429</div>
        <p>أرسلت طلبات كثيرة خلال وقت قصير. انتظر قليلاً ثم حاول مجدداً.</p>
        <x-button href="/">العودة للرئيسية</x-button>
    </div>
</x-layouts.app>
