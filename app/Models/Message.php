<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class Message extends Model
{
    use Prunable;

    protected $fillable = ['name', 'email', 'phone', 'body', 'locale', 'consented_at', 'read_at'];

    protected function casts(): array
    {
        return ['consented_at' => 'datetime', 'read_at' => 'datetime'];
    }

    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subMonths(max(1, (int) setting('retention_months', 12))));
    }
}
