<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Service extends Model
{
    use Translatable;

    protected array $translatable = ['slug', 'title', 'summary', 'body', 'price', 'category'];

    protected $fillable = ['slug', 'title', 'category', 'summary', 'body', 'image', 'price', 'duration', 'team_ids', 'position', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'team_ids' => 'array'];
    }

    /**
     * The people who offer this service. When nobody is chosen, everybody does.
     *
     * @param  Collection<int, TeamMember>  $team
     * @return Collection<int, TeamMember>
     */
    public function offeredBy(Collection $team): Collection
    {
        return $this->team_ids ? $team->whereIn('id', $this->team_ids)->values() : $team;
    }

    /**
     * Services under their headings, in the order the headings first appear. Without headings it is one group with an empty name.
     *
     * @param  Collection<int, self>  $services
     * @return Collection<string, Collection<int, self>>
     */
    public static function byCategory(Collection $services): Collection
    {
        return $services->groupBy(fn (self $service) => $service->t('category') ?? '');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('position')->orderBy('id');
    }
}
