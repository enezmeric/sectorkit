<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AppointmentRequest extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'team_member_id' => ['required', Rule::exists('team_members', 'id')->where('is_published', true)->where('takes_appointments', true)],
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('is_published', true)],
            'guests' => sector()->booksTables() ? ['required', 'integer', 'min:1', 'max:100'] : ['prohibited'],
            // One question of the owner's own, such as the make of the car.
            'answer' => setting('booking_question') ? [setting('booking_question_required', false) ? 'required' : 'nullable', 'string', 'max:200'] : ['exclude'],
            'time' => ['required', 'date_format:Y-m-d H:i'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', ...$this->phoneRules()],
            'email' => ['nullable', 'email', 'max:190'],
            'note' => ['nullable', 'string', 'max:500'],
            'consent' => ['accepted'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return lroute('appointment');
    }
}
