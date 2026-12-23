<?php

namespace App\Models;

use App\Support\Locales;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A visitor describes a job and asks what it would cost. */
class Quote extends Model
{
    use Prunable;

    public const STATUSES = ['new', 'offered', 'accepted', 'declined'];

    protected $fillable = [
        'service_id', 'status', 'answers', 'name', 'phone', 'email', 'note',
        'price', 'message', 'offered_at', 'locale', 'consented_at',
    ];

    protected $attributes = ['status' => 'new'];

    protected function casts(): array
    {
        return ['answers' => 'array', 'offered_at' => 'datetime', 'consented_at' => 'datetime'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** @return list<array{question: string, answer: string}> in the current language */
    public function facts(): array
    {
        $text = fn (array $values) => ($values[app()->getLocale()] ?? null) ?: ($values[Locales::default()] ?? null) ?: (string) reset($values);

        return array_map(fn (array $row) => ['question' => $text($row['question']), 'answer' => $text($row['answer'])], $this->answers ?? []);
    }

    /** WhatsApp needs the country code, so this works only for numbers that start with + or 00. */
    public function whatsapp(): ?string
    {
        $number = preg_replace('/[^0-9+]/', '', $this->phone);

        return preg_match('/^(\+|00)([1-9]\d{6,14})$/', $number, $found) ? $found[2] : null;
    }

    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subMonths(max(1, (int) setting('retention_months', 12))));
    }
}
