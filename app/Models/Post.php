<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use Translatable;

    protected array $translatable = ['slug', 'title', 'summary', 'body'];

    protected $fillable = ['slug', 'title', 'summary', 'body', 'image', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('published_at', '<=', now())->latest('published_at');
    }
}
