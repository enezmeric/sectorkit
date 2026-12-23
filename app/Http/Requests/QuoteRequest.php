<?php

namespace App\Http\Requests;

use App\Models\QuoteQuestion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;

class QuoteRequest extends PublicFormRequest
{
    private ?Collection $questions = null;

    /** @return Collection<int, QuoteQuestion> */
    public function questions(): Collection
    {
        return $this->questions ??= QuoteQuestion::query()->published()->get();
    }

    public function rules(): array
    {
        return [
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('is_published', true)],
            'answers' => ['nullable', 'array'],
            ...$this->questions()->mapWithKeys(fn (QuoteQuestion $question) => ["answers.{$question->id}" => $question->rules()])->all(),
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', ...$this->phoneRules()],
            'email' => ['nullable', 'email', 'max:190'],
            'note' => ['nullable', 'string', 'max:2000'],
            'consent' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            ...parent::attributes(),
            ...$this->questions()->mapWithKeys(fn (QuoteQuestion $question) => ["answers.{$question->id}" => '"'.$question->t('question').'"'])->all(),
        ];
    }

    /** The answers that were given, each with its question. */
    public function answered(): array
    {
        return $this->questions()
            ->filter(fn (QuoteQuestion $question) => filled($this->validated("answers.{$question->id}")))
            ->map(fn (QuoteQuestion $question) => $question->answered((string) $this->validated("answers.{$question->id}")))
            ->values()->all();
    }

    protected function getRedirectUrl(): string
    {
        return lroute('quote').'#form';
    }
}
