<?php

return [
    'name' => 'Fundi Gari',
    'color' => '#0b2259',
    'tagline' => 'Car service where your car is',
    'description' => 'Book an oil change, brake pads, tyres and more. The mechanic comes to your home or office.',
    'organisation' => null,
    'perks' => ['Book in a minute, no account needed', 'Follow your booking and see the price', 'The history of your car in one place'],
    'nav' => [
        ['home', ['home', 'bookings.create'], '🔧', 'Book'],
        ['dashboard', ['dashboard', 'bookings.show'], '📋', 'My bookings'],
        ['account.edit', 'account.*', '👤', 'My account'],
    ],
    'words' => [App\Models\Booking::STATUSES, App\Models\Booking::TIMES, App\Models\Booking::DAYS],
];
