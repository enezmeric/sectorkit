<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use Translatable;

    protected array $translatable = ['slug', 'title', 'bio', 'credentials'];

    protected $fillable = [
        'name', 'slug', 'title', 'bio', 'credentials', 'room', 'seats', 'photo',
        'takes_appointments', 'position', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'takes_appointments' => 'boolean'];
    }

    /** @return list<string> */
    public function credentialLines(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", $this->t('credentials') ?? ''))));
    }

    /** A table without a number of seats fits everybody. */
    public function seatsFor(?int $guests): bool
    {
        return ! $guests || ! $this->seats || $this->seats >= $guests;
    }

    public function scopeBookable(Builder $query): void
    {
        $query->published()->where('takes_appointments', true);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('position')->orderBy('id');
    }
}
