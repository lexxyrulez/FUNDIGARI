<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingAdminController extends Controller
{
    public function index(Request $request): View
    {
        $show = in_array($request->query('show'), ['new', 'coming', 'done', 'cancelled', 'unpaid'], true) ? $request->query('show') : 'coming';
        $search = trim((string) $request->query('q'));
        $bookings = Booking::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('code', $search)->orWhere('phone', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")->orWhere('plate', 'like', "%{$search}%")))
            ->when($search === '', fn ($query) => match ($show) {
                'coming' => $query->open()->whereDate('day', '>=', today())->orderBy('day')->orderByRaw("time = 'afternoon'"),
                'unpaid' => $query->where('status', 'done')->whereNull('paid_at')->latest('day'),
                default => $query->where('status', $show)->latest('day'),
            })
            ->latest('id')->paginate(40)->withQueryString();

        return view('admin.bookings.index', ['bookings' => $bookings, 'show' => $show, 'search' => $search, 'late' => Booking::open()->whereDate('day', '<', today())->count()]);
    }

    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', ['booking' => $booking, 'history' => Booking::where('phone', $booking->phone)->whereKeyNot($booking->id)->latest('day')->limit(10)->get()]);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Booking::STATUSES))],
            'mechanic' => ['nullable', 'string', 'max:80'],
            'price' => ['nullable', 'integer', 'between:0,100000000'],
            'workshop_note' => ['nullable', 'string', 'max:1000'],
            'paid' => ['boolean'],
        ]);
        $booking->update(collect($validated)->except('paid')->all() + ['paid_at' => $request->boolean('paid') ? ($booking->paid_at ?? now()) : null]);

        return back()->with('status', __('Saved.'));
    }

    public static function whatsapp(Booking $booking): string
    {
        $text = __('Hello :name. Your booking :code (:car, :day): :status.', ['name' => $booking->name, 'code' => $booking->code, 'car' => $booking->car, 'day' => $booking->day->format('d/m/Y'), 'status' => __(Booking::STATUSES[$booking->status])])
            .($booking->price !== null ? ' '.__('Price: :price.', ['price' => 'TSh '.number_format($booking->price)]) : '')
            .' '.route('bookings.show', $booking).' '.(Setting::read('phone') ?? '');

        return \App\Models\User::whatsappLink($booking->phone, trim($text));
    }
}
