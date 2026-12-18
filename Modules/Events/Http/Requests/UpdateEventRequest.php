<?php

namespace Modules\Events\Http\Requests;

/**
 * Same rules as StoreEventRequest; authorization uses the EventPolicy.
 * The "capacity >= seats_taken" rule is checked inside EventService::update()
 * under a row lock, because seats can change between validation and saving.
 */
class UpdateEventRequest extends StoreEventRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('managedEvent'));
    }

    public function rules(): array
    {
        $rules = parent::rules();
        unset($rules['publish']);
        // An already-started event can still be edited (e.g. fix a typo).
        $rules['starts_at'] = ['required', 'date'];

        return $rules;
    }
}
