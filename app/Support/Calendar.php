<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Setting;
use Carbon\CarbonImmutable;

/**
 * The days and times a customer can choose.
 */
class Calendar
{
    /**
     * @return array<int, int> 0 is Sunday
     */
    public static function openDays(): array
    {
        $days = Setting::read('days');

        return $days === null || $days === '' ? [] : array_map(intval(...), explode(',', $days));
    }

    public static function perTime(): int
    {
        return max(1, (int) (Setting::read('per_time') ?? 3));
    }

    /**
     * The next 30 days that are open, from tomorrow, with the times that still have room.
     *
     * @return array<string, array<int, string>> Y-m-d => times
     */
    public static function free(): array
    {
        $open = self::openDays();
        $days = collect(range(1, 30))->map(fn (int $days) => CarbonImmutable::today()->addDays($days))->filter(fn (CarbonImmutable $day) => in_array($day->dayOfWeek, $open, true));

        if ($days->isEmpty()) {
            return [];
        }

        $taken = Booking::open()->whereBetween('day', [$days->first(), $days->last()->endOfDay()])->get(['day', 'time'])
            ->countBy(fn (Booking $booking) => $booking->day->format('Y-m-d').' '.$booking->time);
        $free = [];

        foreach ($days as $day) {
            $times = array_values(array_filter(array_keys(Booking::TIMES), fn (string $time) => ($taken[$day->format('Y-m-d').' '.$time] ?? 0) < self::perTime()));

            if ($times !== []) {
                $free[$day->format('Y-m-d')] = $times;
            }
        }

        return $free;
    }
}
