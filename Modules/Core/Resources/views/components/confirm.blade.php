{{--
    Confirmation without JavaScript (works with the strict CSP):
    the form only appears after the user opens the <details> element.

    <x-confirm :action="route('registrations.destroy', $registration)" method="DELETE" label="إلغاء التسجيل">
        هل أنت متأكد؟
    </x-confirm>
--}}
@props(['action', 'method' => 'POST', 'label', 'confirmLabel' => 'نعم، متأكد', 'variant' => 'danger'])

<details {{ $attributes->merge(['class' => 'confirm']) }}>
    <summary class="btn btn-{{ $variant }}">{{ $label }}</summary>
    <div class="confirm-body">
        <p>{{ $slot }}</p>
        <form method="POST" action="{{ $action }}">
            @csrf
            @method($method)
            <x-button :variant="$variant" type="submit">{{ $confirmLabel }}</x-button>
        </form>
    </div>
</details>
