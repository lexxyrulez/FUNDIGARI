@extends('layouts.app')

@section('title', __('Booking :code', ['code' => $booking->code]))
@section('meta')<meta name="robots" content="noindex">@endsection

@section('content')
    <x-heading :title="__('Booking :code', ['code' => $booking->code])" />
    <section class="fg-status fg-status-{{ $booking->status }}">
        <div class="fg-grid" aria-hidden="true"></div>
        <div class="fg-status-top">
            <span class="fg-chip"><span class="fg-dot"></span>{{ __(\App\Models\Booking::STATUSES[$booking->status]) }}</span>
            <span class="code">#{{ $booking->code }}</span>
        </div>
        <h2>{{ $booking->car }} @if ($booking->plate)<small>{{ $booking->plate }}</small>@endif</h2>
        @if ($booking->status !== 'cancelled')
            <ol class="fg-track" style="--done: {{ min($booking->step(), 4) }}">
                @foreach (array_slice(\App\Models\Booking::STATUSES, 0, 5) as $status => $label)
                    <li class="{{ $loop->index < $booking->step() || $booking->status === 'done' ? 'is-done' : ($loop->index === $booking->step() ? 'is-now' : '') }}">{{ __($label) }}</li>
                @endforeach
            </ol>
        @endif
        <div class="fg-facts">
            <span><small>{{ __('Day') }}</small> {{ $booking->day->translatedFormat('l, j F') }}</span>
            <span><small>{{ __('Time') }}</small> {{ __(\App\Models\Booking::TIMES[$booking->time]) }}</span>
            @if ($booking->mechanic)<span><small>{{ __('Mechanic') }}</small> {{ $booking->mechanic }}</span>@endif
        </div>
    </section>
    <section class="card">
        <dl class="receipt-lines">
            <dt>{{ __('Services') }}</dt><dd>{{ $booking->serviceNames() }}</dd>
            <dt>{{ __('Where') }}</dt><dd>{{ $booking->place }}</dd>
            <dt>{{ __('Price') }}</dt><dd>
                @if ($booking->price !== null) @tsh($booking->price) {{ $booking->paid_at ? '· '.__('Paid') : '' }}
                @elseif ($booking->listPrice() !== null) @tsh($booking->listPrice()) <small>{{ __('(price list)') }}</small>
                @else {{ __('The workshop will tell you the price.') }} @endif
            </dd>
            @if ($booking->workshop_note)<dt>{{ __('From the workshop') }}</dt><dd class="pre-line">{{ $booking->workshop_note }}</dd>@endif
        </dl>
    </section>
    <div class="contact-actions">
        @if ($phone)
            <a class="button button-quiet" href="tel:{{ $phone }}">📞 {{ __('Call the workshop') }}</a>
            <a class="button button-whatsapp" target="_blank" rel="noopener" href="{{ \App\Models\User::whatsappLink($phone, __('Hello, about my booking :code.', ['code' => $booking->code])) }}">💬 WhatsApp</a>
        @endif
    </div>
    <p class="muted small">{{ __('Keep this link. It is the only way to open the booking without an account.') }}</p>
    @if ($booking->canBeCancelled())
        <details class="danger-zone">
            <summary>{{ __('Cancel the booking') }}</summary>
            <form method="post" action="{{ route('bookings.cancel', $booking) }}" data-confirm="{{ __('Cancel the booking?') }}">@csrf @method('PATCH')<button class="button button-danger" type="submit">{{ __('Cancel the booking') }}</button></form>
        </details>
    @endif
@endsection
