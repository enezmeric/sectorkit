<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use Prunable;

    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    protected $fillable = [
        'team_member_id', 'service_id', 'starts_at', 'ends_at', 'status',
        'name', 'phone', 'email', 'note', 'locale', 'consented_at',
    ];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return ['starts_at' => 'immutable_datetime', 'ends_at' => 'immutable_datetime', 'consented_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(fn (self $appointment) => $appointment->reference ??= Str::upper(Str::random(12)));

        // The unique slot_key makes the database refuse a second booking of the same time.
        static::saving(function (self $appointment) {
            $appointment->slot_key = $appointment->status === 'cancelled'
                ? null
                : $appointment->team_member_id.'|'.$appointment->starts_at->format('Y-m-d H:i');
        });
    }

    public function teamMember(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function prunable(): Builder
    {
        return static::query()->where('starts_at', '<', now()->subMonths(max(1, (int) setting('retention_months', 12))));
    }
}
