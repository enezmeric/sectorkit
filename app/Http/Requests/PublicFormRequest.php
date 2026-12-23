<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class PublicFormRequest extends FormRequest
{
    /** Hidden field that people never see but simple bots fill in. */
    public const TRAP = 'website';

    public function authorize(): bool
    {
        return true;
    }

    public function isTrapped(): bool
    {
        return $this->filled(self::TRAP);
    }

    public function attributes(): array
    {
        return collect(array_keys($this->rules()))
            ->mapWithKeys(fn (string $field) => [$field => mb_strtolower(label("fields.{$field}"))])
            ->all();
    }

    public function messages(): array
    {
        return ['consent.accepted' => label('form.consent_required')];
    }

    /** @return list<string> */
    protected function phoneRules(): array
    {
        return ['string', 'max:40', 'regex:/^[0-9+() .\-]{7,40}$/'];
    }
}
