<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * An invented workshop owner, customer and bookings, for a computer where you try things.
     */
    public function run(): void
    {
        $owner = User::firstOrCreate(['phone' => '0700000001'], ['name' => 'Fundi Musa', 'password' => 'demo1234']);
        $owner->forceFill(['is_admin' => true])->save();
        $customer = User::firstOrCreate(['phone' => '0700000002'], ['name' => 'Asha Juma', 'password' => 'demo1234']);
        Booking::whereIn('phone', ['0700000002', '0713000000'])->delete();
        Setting::write('phone', '0700000001');
        Setting::write('area', 'Dar es Salaam (mfano)');
        Setting::write('days', '1,2,3,4,5,6,0');
        Service::where('name', 'Engine oil change')->update(['price' => 30000]);
        $services = Service::active()->limit(2)->get()->map(fn (Service $service) => ['id' => $service->id, 'name' => $service->name, 'price' => $service->price])->all();

        foreach ([[$customer->id, $customer->phone, 'done', -20], [$customer->id, $customer->phone, 'confirmed', 2], [null, '0713000000', 'new', 3]] as [$user, $phone, $status, $days]) {
            Booking::create(['user_id' => $user, 'name' => $user ? 'Asha Juma' : 'Juma Ali', 'phone' => $phone, 'car' => 'Toyota IST', 'plate' => 'T 123 ABC', 'place' => 'Mbezi Beach, karibu na kanisa', 'services' => $services, 'day' => today()->addDays($days), 'time' => 'morning', 'status' => $status, 'price' => $status === 'done' ? 45000 : null, 'paid_at' => $status === 'done' ? now() : null, 'mechanic' => $status === 'new' ? null : 'Musa']);
        }
    }
}
