<?php

namespace App\Models;

use App\Support\Locales;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** One question on the quote form, such as "Which floor is it on?". */
class QuoteQuestion extends Model
{
    use Translatable;

    public const KINDS = ['text', 'long', 'number', 'date', 'yes_no', 'choice'];

    protected array $translatable = ['question', 'hint', 'choices'];

    protected $fillable = ['question', 'hint', 'kind', 'choices', 'is_required', 'position', 'is_published'];

    protected $attributes = ['kind' => 'text', 'is_required' => false];

    protected function casts(): array
    {
        return ['is_required' => 'boolean', 'is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('position')->orderBy('id');
    }

    /** What the visitor can pick from. Empty when they write the answer themselves. */
    public function options(?string $locale = null): array
    {
        if ($this->kind === 'yes_no') {
            $locale ??= app()->getLocale();

            return [sector()->defaultLabel('quote.yes', $locale), sector()->defaultLabel('quote.no', $locale)];
        }

        if ($this->kind !== 'choice') {
            return [];
        }

        // A translation with a missing line would shift the answers, so use the default language then.
        $default = $this->lines(Locales::default());
        $lines = $this->lines($locale ?? app()->getLocale());

        return count($lines) === count($default) ? $lines : $default;
    }

    /** @return list<mixed> */
    public function rules(): array
    {
        $required = $this->is_required ? 'required' : 'nullable';

        return match (true) {
            $this->options() !== [] => [$required, 'integer', 'min:0', 'max:'.(count($this->options()) - 1)],
            $this->kind === 'number' => [$required, 'integer', 'min:0', 'max:1000000'],
            $this->kind === 'date' => [$required, 'date_format:Y-m-d', 'after_or_equal:today'],
            $this->kind === 'long' => [$required, 'string', 'max:1000'],
            default => [$required, 'string', 'max:200'],
        };
    }

    /**
     * Question and answer in every language, ready to be stored with the request.
     *
     * @return array{question: array<string, string>, answer: array<string, string>}
     */
    public function answered(string $value): array
    {
        return [
            'question' => $this->question,
            'answer' => collect(Locales::codes())->mapWithKeys(fn (string $locale) => [$locale => match (true) {
                $this->options() !== [] => $this->options($locale)[(int) $value],
                $this->kind === 'date' => Carbon::parse($value)->locale($locale)->isoFormat('dddd D MMMM YYYY'),
                default => $value,
            }])->all(),
        ];
    }

    /** @return list<string> */
    private function lines(string $locale): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $this->t('choices', $locale))), fn (string $line) => $line !== ''));
    }
}
