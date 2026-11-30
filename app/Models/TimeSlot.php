<?php

namespace App\Models;

use Database\Factories\TimeSlotFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['resource_id', 'date', 'start_time', 'end_time'])]
class TimeSlot extends Model
{
    /** @use HasFactory<TimeSlotFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'slot_id');
    }

    public function activeReservation(): HasOne
    {
        return $this->hasOne(Reservation::class, 'slot_id')
            ->where('status', Reservation::STATUS_ACTIVE);
    }

    /**
     * @param  Builder<TimeSlot>  $query
     * @return Builder<TimeSlot>
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereDoesntHave('reservations', function (Builder $reservationQuery): void {
            $reservationQuery->where('status', Reservation::STATUS_ACTIVE);
        });
    }

    public function label(): string
    {
        return sprintf(
            '%s, %s–%s',
            $this->date->translatedFormat('d M Y'),
            mb_substr($this->start_time, 0, 5),
            mb_substr($this->end_time, 0, 5),
        );
    }
}
