<?php

namespace App\Http\Requests;

class MessageRequest extends PublicFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:190'],
            'phone' => ['nullable', 'required_without:email', ...$this->phoneRules()],
            'body' => ['required', 'string', 'max:3000'],
            'consent' => ['accepted'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return lroute('contact').'#form';
    }
}
