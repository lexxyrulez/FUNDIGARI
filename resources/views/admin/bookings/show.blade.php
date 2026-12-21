@extends('layouts.app')

@section('title', $booking->code)

@section('content')
    <x-heading :title="$booking->name.' · '.$booking->code" :back="route('admin.bookings.index')" :back-text="__('Bookings')" />
    <div class="contact-actions">
        <a class="button button-quiet" href="tel:{{ $booking->phone }}">📞 {{ $booking->phone }}</a>
        <a class="button button-whatsapp" target="_blank" rel="noopener" href="{{ \App\Http\Controllers\Admin\BookingAdminController::whatsapp($booking) }}">💬 {{ __('Tell the customer') }}</a>
        <a class="button button-quiet" href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($booking->place) }}" target="_blank" rel="noopener">🗺️ {{ __('Map') }}</a>
    </div>
    <div class="two-col">
        <section class="card">
            <dl class="receipt-lines">
                <dt>{{ __('Day') }}</dt><dd>{{ $booking->day->translatedFormat('l, j F Y') }}, {{ __(\App\Models\Booking::TIMES[$booking->time]) }}</dd>
                <dt>{{ __('Car') }}</dt><dd>{{ $booking->car }} {{ $booking->plate }}</dd>
                <dt>{{ __('Where') }}</dt><dd>{{ $booking->place }}</dd>
                <dt>{{ __('Services') }}</dt><dd>@foreach ($booking->services as $service){{ __($service['name']) }} ({{ $service['price'] !== null ? 'TSh '.number_format($service['price']) : '?' }})@if (! $loop->last), @endif @endforeach</dd>
                @if ($booking->notes)<dt>{{ __('Customer notes') }}</dt><dd class="pre-line">{{ $booking->notes }}</dd>@endif
                <dt>{{ __('Booked') }}</dt><dd>{{ $booking->created_at->format('d/m/Y H:i') }}</dd>
            </dl>
            @if ($history->isNotEmpty())
                <h2 style="margin-top:1rem">{{ __('Earlier bookings of this customer') }}</h2>
                @foreach ($history as $old)
                    <a class="list-row" href="{{ route('admin.bookings.show', $old) }}"><span class="row-text"><strong>{{ $old->day->format('d/m/Y') }} · {{ $old->car }}</strong><small>{{ $old->serviceNames() }}</small></span><span class="badge">{{ __(\App\Models\Booking::STATUSES[$old->status]) }}</span></a>
                @endforeach
            @endif
        </section>
        <form class="card form-stack" method="post" action="{{ route('admin.bookings.update', $booking) }}">
            @csrf
            @method('PATCH')
            <x-pick name="status" :label="__('Status')" :value="$booking->status" :options="array_map(fn ($text) => __($text), \App\Models\Booking::STATUSES)" />
            <x-field name="mechanic" :label="__('Mechanic')" :value="$booking->mechanic" maxlength="80" />
            <x-field name="price" type="number" :label="__('Price (TSh)')" :hint="$booking->listPrice() !== null ? __('Price list: :price', ['price' => number_format($booking->listPrice())]) : null" :value="$booking->price" />
            <x-field name="workshop_note" type="textarea" :label="__('Note for the customer')" :hint="__('The customer sees it')" :value="$booking->workshop_note" maxlength="1000" />
            <label class="switch-row"><input type="checkbox" name="paid" value="1" @checked($booking->paid_at)> <span>{{ __('Paid') }}</span></label>
            <button class="button button-primary" type="submit">{{ __('Save') }}</button>
        </form>
    </div>
@endsection
