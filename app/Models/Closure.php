<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A single day on which the practice is closed. */
class Closure extends Model
{
    use Translatable;

    protected array $translatable = ['reason'];

    protected $fillable = ['date', 'reason'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }
}
