<?php

namespace Modules\Core\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:2', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['body' => 'التعليق'];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'لا يمكن إرسال تعليق فارغ.',
            'body.max' => 'التعليق طويل جداً (الحد الأقصى 1000 حرف).',
        ];
    }
}
