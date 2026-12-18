<?php

namespace Modules\Events\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Events\Enums\EventType;

class UpcomingEventsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'city' => ['nullable', 'string', 'max:60'],
            'category' => ['nullable', 'string', 'max:80'],
            'type' => ['nullable', Rule::enum(EventType::class)],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function attributes(): array
    {
        return [
            'city' => 'المدينة',
            'category' => 'التصنيف',
            'type' => 'نوع الفعالية',
            'date' => 'التاريخ',
        ];
    }

    public function messages(): array
    {
        return [
            'date.date_format' => 'صيغة التاريخ يجب أن تكون سنة-شهر-يوم.',
        ];
    }

    /** @return array{city: ?string, category: ?string, type: ?string, date: ?string} */
    public function filters(): array
    {
        return [
            'city' => $this->validated('city'),
            'category' => $this->validated('category'),
            'type' => $this->validated('type'),
            'date' => $this->validated('date'),
        ];
    }
}
