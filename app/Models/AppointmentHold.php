<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Five minutes of one team member's day, taken by an appointment. */
class AppointmentHold extends Model
{
    public $timestamps = false;

    protected $fillable = ['appointment_id', 'slot_key'];
}
