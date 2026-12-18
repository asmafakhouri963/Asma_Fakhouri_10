{{--
    Shared create/edit form (no duplicated HTML between the two pages).
    <x-events::form :action="..." method="PUT" :event="$event" :categories="$categories" :types="$types" />
--}}
@props(['action', 'method' => 'POST', 'event' => null, 'categories', 'types', 'submit' => 'حفظ'])

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" {{ $attributes->merge(['class' => 'card']) }}>
    @csrf
    @method($method)

    <x-form.input name="title" label="عنوان الفعالية" :value="$event?->title" required />
    <x-form.textarea name="description" label="الوصف" :value="$event?->description" rows="6" required />

    <div class="form-grid">
        <x-form.select name="category_id" label="التصنيف" :options="$categories" :value="$event?->category_id" placeholder="اختر التصنيف" />
        <x-form.select name="type" label="نوع الفعالية" :options="$types" :value="$event?->type?->value" />
        <x-form.input name="city" label="المدينة (للحضوري)" :value="$event?->city" />
        <x-form.input name="venue" label="المكان (للحضوري)" :value="$event?->venue" />
        <x-form.input name="online_url" type="url" label="رابط الجلسة (للأونلاين)" :value="$event?->online_url" />
        <x-form.input name="capacity" type="number" min="1" label="عدد المقاعد" :value="$event?->capacity" required />
        <x-form.input name="starts_at" type="datetime-local" label="موعد البداية (بتوقيت دمشق)" :value="$event?->localInputValue('starts_at')" required />
        <x-form.input name="ends_at" type="datetime-local" label="موعد النهاية (بتوقيت دمشق)" :value="$event?->localInputValue('ends_at')" required />
    </div>

    <x-form.input name="cover" type="file" accept="image/jpeg,image/png,image/webp" label="صورة الغلاف" hint="صورة فقط، 2 ميغابايت كحد أقصى، 400×200 على الأقل" />

    <label class="checkbox">
        <input type="hidden" name="members_only" value="0">
        <input type="checkbox" name="members_only" value="1" @checked(old('members_only', $event?->members_only))>
        للأعضاء فقط
    </label>

    @unless ($event)
        <label class="checkbox">
            <input type="checkbox" name="publish" value="1" @checked(old('publish'))>
            نشر مباشرة (وإلا تُحفظ كمسودة)
        </label>
    @endunless

    <x-button type="submit">{{ $submit }}</x-button>
</form>
