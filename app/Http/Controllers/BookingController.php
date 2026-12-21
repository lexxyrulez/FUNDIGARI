<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\Calendar;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        return view('home', ['services' => Service::active()->get(), 'free' => Calendar::free(), 'area' => Setting::read('area'), 'phone' => Setting::read('phone')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['phone' => User::normalisePhone($request->input('phone'))]);
        $validated = $request->validate([
            'services' => ['required', 'array', 'min:1', 'max:10'],
            'services.*' => ['integer', Rule::exists('services', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^0[67]\d{8}$/'],
            'car' => ['required', 'string', 'max:80'],
            'plate' => ['nullable', 'string', 'max:20'],
            'place' => ['required', 'string', 'max:300'],
            'day' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', Rule::in(array_keys(Booking::TIMES))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], ['phone.regex' => __('Enter a Tanzanian mobile number, e.g. 0712 345 678.'), 'services.required' => __('Choose at least one service.')]);

        if (! in_array($validated['time'], Calendar::free()[$validated['day']] ?? [], true)) {
            throw ValidationException::withMessages(['day' => __('That day and time is full or closed. Please choose another.')]);
        }

        $services = Service::whereKey($validated['services'])->orderBy('position')->get()->map(fn (Service $service) => ['id' => $service->id, 'name' => $service->name, 'price' => $service->price])->all();
        $booking = Booking::create(['services' => $services, 'user_id' => auth()->id(), 'plate' => isset($validated['plate']) ? mb_strtoupper($validated['plate']) : null] + collect($validated)->except(['services', 'plate'])->all());

        return redirect()->route('bookings.show', $booking)->with('status', __('Thank you! Your booking is received. Keep this page to follow it.'));
    }

    public function show(Booking $booking): Response
    {
        return response()->view('bookings.show', ['booking' => $booking, 'phone' => Setting::read('phone')])->header('X-Robots-Tag', 'noindex')->header('Cache-Control', 'private, no-store');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        if (! $booking->canBeCancelled()) {
            return back()->withErrors(['booking' => __('The mechanic is already on the way. Please call the workshop.')]);
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('status', __('Your booking is cancelled.'));
    }

    /**
     * Bookings made with this account, and those made earlier with the same phone number.
     */
    public function mine(): View
    {
        $user = $this->user();

        return view('dashboard', ['bookings' => Booking::where(fn ($query) => $query->where('user_id', $user->id)->orWhere(fn ($query) => $query->whereNull('user_id')->where('phone', $user->phone)))->latest('day')->latest('id')->get()]);
    }

    /**
     * @return array<string, string>
     */
    public static function dayOptions(array $free): array
    {
        return collect($free)->mapWithKeys(fn (array $times, string $day) => [$day => CarbonImmutable::parse($day)->translatedFormat('l, j F')])->all();
    }
}
