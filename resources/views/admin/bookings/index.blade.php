@extends('layouts.app')

@section('title', __('Bookings'))

@section('content')
    <x-heading :title="'🛠️ '.__('Bookings')" :back="route('admin.index')" :back-text="__('Admin')"><a class="button button-quiet" href="{{ route('admin.workshop') }}">⚙️ {{ __('Services and settings') }}</a></x-heading>
    @if ($late)<p class="notice notice-error">{{ trans_choice(':count booking from past days is not finished or cancelled.|:count bookings from past days are not finished or cancelled.', $late) }}</p>@endif
    <div class="filter-bar">
        <nav class="pills">
            @foreach (['coming' => __('Coming'), 'new' => __('Received'), 'unpaid' => __('Not paid'), 'done' => __('Finished'), 'cancelled' => __('Cancelled')] as $key => $label)
                <a class="pill {{ $show === $key && $search === '' ? 'active' : '' }}" href="{{ route('admin.bookings.index', ['show' => $key]) }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form class="search-inline" method="get"><input type="search" name="q" value="{{ $search }}" placeholder="{{ __('Code, name, phone or plate') }}"></form>
    </div>
    <section class="card">
        @forelse ($bookings as $booking)
            <a class="list-row" href="{{ route('admin.bookings.show', $booking) }}">
                <span class="row-icon">🚗</span>
                <span class="row-text"><strong>{{ $booking->day->format('d/m') }} {{ __(\App\Models\Booking::TIMES[$booking->time]) }} · {{ $booking->name }}</strong><small>{{ $booking->car }} {{ $booking->plate }} · {{ $booking->serviceNames() }} · {{ \Illuminate\Support\Str::limit($booking->place, 40) }}</small></span>
                <span class="row-status"><span class="badge">{{ __(\App\Models\Booking::STATUSES[$booking->status]) }}</span>@if ($booking->mechanic)<small>{{ $booking->mechanic }}</small>@endif</span>
            </a>
        @empty
            <x-empty icon="🚗">{{ __('No bookings here.') }}</x-empty>
        @endforelse
    </section>
    {{ $bookings->links() }}
@endsection
