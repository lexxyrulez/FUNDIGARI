<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'name', 'phone', 'car', 'plate', 'place', 'services', 'day', 'time', 'notes', 'status', 'mechanic', 'price', 'workshop_note', 'paid_at'])]
class Booking extends Model
{
    /** @var array<string, string> */
    public const STATUSES = ['new' => 'Received', 'confirmed' => 'Confirmed', 'on_the_way' => 'Mechanic on the way', 'working' => 'Work in progress', 'done' => 'Finished', 'cancelled' => 'Cancelled'];

    /** @var array<string, string> */
    public const TIMES = ['morning' => 'Morning (8:00 to 12:00)', 'afternoon' => 'Afternoon (12:00 to 17:00)'];

    /** @var array<int, string> */
    public const DAYS = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 0 => 'Sunday'];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            // No 0/O or 1/I, so a code read over the phone is not mistaken.
            do {
                $booking->code = collect(range(1, 8))->map(fn () => '23456789ABCDEFGHJKLMNPQRSTUVWXYZ'[random_int(0, 31)])->implode('');
            } while (self::where('code', $booking->code)->exists());
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['services' => 'array', 'day' => 'immutable_date', 'price' => 'integer', 'paid_at' => 'datetime'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  Builder<Booking>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNotIn('status', ['done', 'cancelled']);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['new', 'confirmed'], true);
    }

    /**
     * The sum of the listed prices, when every service has one.
     */
    public function listPrice(): ?int
    {
        $prices = array_column($this->services, 'price');

        return in_array(null, $prices, true) ? null : array_sum($prices);
    }

    public function serviceNames(): string
    {
        return implode(', ', array_map(fn (array $service) => __($service['name']), $this->services));
    }

    public function step(): int
    {
        return (int) array_search($this->status, array_keys(self::STATUSES), true);
    }
}
