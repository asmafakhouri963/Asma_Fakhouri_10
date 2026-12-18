{{-- Anonymous component: the filters form of the upcoming events page. --}}
@props(['filters', 'cities', 'categories', 'types'])

<form method="GET" action="{{ route('events.index') }}" {{ $attributes->merge(['class' => 'card filters']) }}>
    <x-form.select name="city" label="المدينة" :options="$cities" :value="$filters['city']" placeholder="كل المدن" />
    <x-form.select name="category" label="التصنيف" :options="$categories" :value="$filters['category']" placeholder="كل التصنيفات" />
    <x-form.select name="type" label="النوع" :options="$types" :value="$filters['type']" placeholder="الكل" />
    <x-form.input name="date" type="date" label="التاريخ" :value="$filters['date']" />
    <div class="field">
        <x-button type="submit">بحث</x-button>
        <a href="{{ route('events.index') }}" class="muted">مسح الفلاتر</a>
    </div>
</form>
