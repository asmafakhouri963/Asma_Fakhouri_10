<?php

namespace Modules\Events\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Modules\Events\Enums\EventType;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('organize-community', (int) $this->route('community'));
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'type' => ['required', Rule::enum(EventType::class)],
            'city' => ['required_if:type,in_person', 'nullable', 'string', 'max:60'],
            'venue' => ['required_if:type,in_person', 'nullable', 'string', 'max:200'],
            'online_url' => ['required_if:type,online', 'nullable', 'url:https', 'max:500'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:5000'],
            'members_only' => ['sometimes', 'boolean'],
            'publish' => ['sometimes', 'boolean'],
            // A real image only, 2MB max. The file is stored with a random name.
            'cover' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=200'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'عنوان الفعالية',
            'description' => 'الوصف',
            'category_id' => 'التصنيف',
            'type' => 'نوع الفعالية',
            'city' => 'المدينة',
            'venue' => 'المكان',
            'online_url' => 'رابط الجلسة',
            'starts_at' => 'موعد البداية',
            'ends_at' => 'موعد النهاية',
            'capacity' => 'عدد المقاعد',
            'cover' => 'صورة الغلاف',
        ];
    }

    public function messages(): array
    {
        return [
            'city.required_if' => 'المدينة مطلوبة للفعاليات الحضورية.',
            'venue.required_if' => 'المكان مطلوب للفعاليات الحضورية.',
            'online_url.required_if' => 'رابط الجلسة مطلوب للفعاليات الأونلاين.',
            'online_url.url' => 'رابط الجلسة يجب أن يبدأ بـ https.',
            'starts_at.after' => 'موعد البداية يجب أن يكون في المستقبل.',
            'ends_at.after' => 'موعد النهاية يجب أن يكون بعد موعد البداية.',
            'cover.image' => 'صورة الغلاف يجب أن تكون صورة حقيقية.',
            'cover.mimes' => 'صيغ الصور المسموحة: jpg, png, webp.',
            'cover.max' => 'حجم صورة الغلاف يجب ألا يتجاوز 2 ميغابايت.',
            'cover.dimensions' => 'أبعاد صورة الغلاف يجب أن تكون 400×200 على الأقل.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'members_only' => $this->boolean('members_only'),
            'publish' => $this->boolean('publish'),
        ]);
    }
}
