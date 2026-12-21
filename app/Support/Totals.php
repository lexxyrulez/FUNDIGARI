<?php

namespace App\Support;

use App\Models\Booking;

class Totals
{
    /**
     * Numbers for the admin page.
     *
     * @return array<string, int>
     */
    public static function all(): array
    {
        return [
            'New bookings' => Booking::where('status', 'new')->count(),
            'Coming bookings' => Booking::open()->whereDate('day', '>=', today())->count(),
            'Jobs done' => Booking::where('status', 'done')->count(),
        ];
    }
}
