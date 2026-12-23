<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use Translatable;

    protected array $translatable = ['slug', 'title', 'summary', 'body', 'price'];

    protected $fillable = ['slug', 'title', 'summary', 'body', 'image', 'price', 'duration', 'position', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('position')->orderBy('id');
    }
}
