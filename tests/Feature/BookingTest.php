<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\Calendar;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use LazilyRefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function form(array $changes = []): array
    {
        return $changes + ['services' => [Service::first()->id], 'name' => 'Juma', 'phone' => '0713 000 111', 'car' => 'Toyota IST', 'place' => 'Mbezi', 'day' => array_key_first(Calendar::free()), 'time' => 'morning'];
    }

    public function test_every_page_opens_in_both_languages(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);
        $owner = User::where('phone', '0700000001')->sole();
        $customer = User::where('phone', '0700000002')->sole();

        foreach (['sw', 'en'] as $locale) {
            $this->withSession(['locale' => $locale]);
            $this->get(route('home'))->assertOk()->assertSee(__('Engine oil change', [], $locale));

            foreach (Booking::all() as $booking) {
                $this->get(route('bookings.show', $booking))->assertOk()->assertSee($booking->code);
            }

            $this->actingAs($customer)->get(route('dashboard'))->assertOk()->assertSee('T 123 ABC');
            $this->get(route('home'))->assertOk()->assertSee('Asha Juma');

            foreach ([route('dashboard'), route('admin.index'), route('admin.bookings.index'), route('admin.bookings.index', ['show' => 'unpaid']), route('admin.bookings.index', ['q' => '0713']), route('admin.workshop'), ...Booking::all()->map(fn ($booking) => route('admin.bookings.show', $booking))] as $page) {
                $this->actingAs($owner)->get($page)->assertOk();
            }

            auth()->logout();
        }
    }

    public function test_a_guest_books_and_follows_the_booking_with_its_code(): void
    {
        $this->travelTo('2026-12-23 10:00'); // Wednesday: the first open day is Saturday.
        $this->assertSame('2026-12-26', array_key_first(Calendar::free()));

        $this->post(route('bookings.store'), $this->form(['plate' => 't 123 abc', 'services' => Service::limit(2)->pluck('id')->all()]))->assertSessionHasNoErrors();
        $booking = Booking::sole();
        $this->assertSame(['0713000111', 'T 123 ABC', 'new', null, 2], [$booking->phone, $booking->plate, $booking->status, $booking->user_id, count($booking->services)]);
        $this->assertMatchesRegularExpression('/^[2-9A-HJ-NP-Z]{8}$/', $booking->code);

        $this->get(route('bookings.show', $booking))->assertOk()->assertHeader('X-Robots-Tag', 'noindex')->assertSee('Toyota IST');
        $this->get('/b/'.$booking->id)->assertNotFound();
    }

    public function test_closed_days_full_times_and_past_days_are_refused(): void
    {
        $this->travelTo('2026-12-23 10:00');
        // Eight bookings in a row: more than one person may send in a minute.
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        Setting::write('per_time', '1');

        foreach (['2026-12-24', '2026-12-23', '2026-12-19', '2027-02-27', 'kesho'] as $day) {
            $this->post(route('bookings.store'), $this->form(['day' => $day]))->assertSessionHasErrors('day');
        }

        $this->post(route('bookings.store'), $this->form(['day' => '2026-12-26']))->assertSessionHasNoErrors();
        $this->post(route('bookings.store'), $this->form(['day' => '2026-12-26']))->assertSessionHasErrors('day');
        $this->post(route('bookings.store'), $this->form(['day' => '2026-12-26', 'time' => 'afternoon']))->assertSessionHasNoErrors();
        $this->assertArrayNotHasKey('2026-12-26', Calendar::free());

        // A cancelled booking makes room again.
        Booking::first()->update(['status' => 'cancelled']);
        $this->assertSame(['morning'], Calendar::free()['2026-12-26']);

        Setting::write('days', '');
        $this->get(route('home'))->assertOk()->assertDontSee(route('bookings.store'));
    }

    public function test_a_hidden_service_cannot_be_booked_and_prices_are_kept_from_the_day_of_booking(): void
    {
        $service = Service::first();
        $service->update(['price' => 30000]);
        $this->post(route('bookings.store'), $this->form())->assertSessionHasNoErrors();
        $service->update(['price' => 99000, 'is_active' => false]);

        $this->post(route('bookings.store'), $this->form())->assertSessionHasErrors('services.0');
        $this->post(route('bookings.store'), $this->form(['services' => []]))->assertSessionHasErrors('services');
        $this->assertSame(30000, Booking::sole()->listPrice());
    }

    public function test_the_customer_cancels_only_before_the_mechanic_leaves(): void
    {
        $this->post(route('bookings.store'), $this->form());
        $booking = Booking::sole();

        $booking->update(['status' => 'on_the_way']);
        $this->patch(route('bookings.cancel', $booking))->assertSessionHasErrors('booking');
        $booking->update(['status' => 'confirmed']);
        $this->patch(route('bookings.cancel', $booking))->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_an_account_sees_its_bookings_and_older_ones_made_with_its_phone(): void
    {
        $this->post(route('bookings.store'), $this->form(['car' => 'Gari la zamani']));
        $user = User::factory()->create(['phone' => '0713000111']);
        $this->actingAs($user)->post(route('bookings.store'), $this->form(['car' => 'Gari jipya', 'phone' => '0755000000']));
        $this->assertSame($user->id, Booking::where('car', 'Gari jipya')->sole()->user_id);

        $this->get(route('dashboard'))->assertSee('Gari la zamani')->assertSee('Gari jipya');
        $this->actingAs(User::factory()->create())->get(route('dashboard'))->assertDontSee('Gari la zamani')->assertDontSee('Gari jipya');
    }

    public function test_only_the_workshop_manages_bookings(): void
    {
        $this->post(route('bookings.store'), $this->form());
        $booking = Booking::sole();
        $this->actingAs(User::factory()->create());

        foreach ([['get', route('admin.bookings.index')], ['get', route('admin.bookings.show', $booking)], ['patch', route('admin.bookings.update', $booking)], ['get', route('admin.workshop')], ['post', route('admin.services.store')], ['put', route('admin.settings')]] as [$method, $url]) {
            $this->assertContains($this->{$method}($url)->status(), [403, 404]);
        }

        $this->actingAs(User::factory()->admin()->create());
        $this->patch(route('admin.bookings.update', $booking), ['status' => 'done', 'mechanic' => 'Musa', 'price' => 45000, 'workshop_note' => 'Oil 4L', 'paid' => 1])->assertSessionHasNoErrors();
        $paid = $booking->fresh()->paid_at;
        $this->patch(route('admin.bookings.update', $booking), ['status' => 'done', 'price' => 45000, 'paid' => 1]);
        $this->assertEquals($paid, $booking->fresh()->paid_at);
        $this->get(route('bookings.show', $booking))->assertSee('TSh 45,000')->assertSee('Oil 4L');

        $this->post(route('admin.services.store'), ['name' => 'Battery check', 'price' => 10000, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->put(route('admin.settings'), ['days' => [1, 6], 'per_time' => 2, 'phone' => '+255 700 000 009', 'area' => 'Arusha'])->assertSessionHasNoErrors();
        $this->assertSame([[1, 6], 2, '0700000009'], [Calendar::openDays(), Calendar::perTime(), Setting::read('phone')]);
        $this->get(route('home'))->assertSee('Battery check')->assertSee('Arusha');
    }
}
