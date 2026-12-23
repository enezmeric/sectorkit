<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Appointment extends Model
{
    use Prunable;

    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    protected $fillable = [
        'team_member_id', 'service_id', 'starts_at', 'ends_at', 'status', 'guests', 'answer',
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
        static::saved(fn (self $appointment) => $appointment->holdTime());
    }

    /** The appointment and the time it holds are stored together or not at all. */
    public function save(array $options = []): bool
    {
        return DB::transaction(fn () => parent::save($options));
    }

    /** The unique keys make the database refuse a second booking of the same time. */
    private function holdTime(): void
    {
        if (! $this->wasRecentlyCreated && ! $this->wasChanged(['status', 'team_member_id', 'starts_at', 'ends_at'])) {
            return;
        }

        $this->holds()->delete();

        if ($this->status !== 'cancelled') {
            $this->holds()->insert(array_map(
                fn (string $key) => ['appointment_id' => $this->id, 'slot_key' => $key],
                $this->slotKeys(),
            ));
        }
    }

    /** @return list<string> one key for every five minutes */
    private function slotKeys(): array
    {
        $keys = [];
        $time = $this->starts_at->floorMinutes(5);

        do {
            $keys[] = $this->team_member_id.'|'.$time->format('Y-m-d H:i');
            $time = $time->addMinutes(5);
        } while ($time < $this->ends_at->floorMinutes(5));

        return $keys;
    }

    public function holds(): HasMany
    {
        return $this->hasMany(AppointmentHold::class);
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
