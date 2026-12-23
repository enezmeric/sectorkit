<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkingHour extends Model
{
    public $timestamps = false;

    protected $fillable = ['weekday', 'opens_at', 'closes_at', 'break_starts_at', 'break_ends_at'];
}
