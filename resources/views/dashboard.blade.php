@extends('layouts.app')

@section('title', __('My bookings'))

@section('content')
    <x-heading :title="'📋 '.__('My bookings')"><a class="button button-primary" href="{{ route('home') }}">🔧 {{ __('Book') }}</a></x-heading>
    @if (auth()->user()->is_admin)<p><a class="button button-quiet" href="{{ route('admin.bookings.index') }}">🛠️ {{ __('Bookings of the workshop') }}</a></p>@endif
    <section class="card">
        @forelse ($bookings as $booking)
            <a class="list-row" href="{{ route('bookings.show', $booking) }}">
                <span class="row-icon">🚗</span>
                <span class="row-text"><strong>{{ $booking->car }} {{ $booking->plate }}</strong><small>{{ $booking->day->format('d/m/Y') }} · {{ $booking->serviceNames() }}</small></span>
                <span class="badge {{ ['done' => 'badge-green', 'cancelled' => '', 'new' => 'badge-yellow'][$booking->status] ?? 'badge-yellow' }}">{{ __(\App\Models\Booking::STATUSES[$booking->status]) }}</span>
            </a>
        @empty
            <x-empty icon="🚗">{{ __('No bookings yet.') }}</x-empty>
        @endforelse
    </section>
    @include('partials.install')
@endsection
