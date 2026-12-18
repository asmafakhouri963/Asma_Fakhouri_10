<?php

namespace Modules\Registrations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Modules\Core\Contracts\EventCatalog;

class CheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = app(EventCatalog::class)->find((int) $this->route('eventId'));

        return $event !== null && Gate::allows('organize-community', $event->communityId);
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'size:8', 'alpha_num'],
        ];
    }

    public function attributes(): array
    {
        return ['code' => 'رمز الدخول'];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'يرجى إدخال رمز الدخول.',
            'code.size' => 'رمز الدخول يتكون من 8 أحرف.',
            'code.alpha_num' => 'رمز الدخول يحتوي على حروف وأرقام فقط.',
        ];
    }
}
