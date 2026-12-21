@extends('layouts.app')

@section('content')
    <section class="hero">
        <h1>🔧 {{ __('Car service where your car is') }}</h1>
        <p>{{ __('Book an oil change, brake pads, tyres and more. The mechanic comes to your home or office.') }}</p>
        @if ($area)<p>📍 {{ $area }}</p>@endif
        @if ($phone)<div class="hero-actions"><a class="button button-ghost" href="tel:{{ $phone }}">📞 {{ $phone }}</a><a class="button button-whatsapp" target="_blank" rel="noopener" href="{{ \App\Models\User::whatsappLink($phone, __('Hello, I would like to book a car service.')) }}">💬 WhatsApp</a></div>@endif
    </section>
    @if ($free === [] || $services->isEmpty())
        <div class="card"><x-empty icon="📅">{{ __('Booking online is closed for now. Please call or write on WhatsApp.') }}</x-empty></div>
    @else
        <form class="card form-card form-stack" method="post" action="{{ route('bookings.store') }}">
            @csrf
            <fieldset class="field-group">
                <legend>1. {{ __('What does the car need?') }}</legend>
                @foreach ($services as $service)
                    <label class="switch-row"><input type="checkbox" name="services[]" value="{{ $service->id }}" @checked(in_array((string) $service->id, (array) old('services', []), true))>
                        <span><strong>{{ __($service->name) }}</strong> · {{ $service->price !== null ? 'TSh '.number_format($service->price) : __('price after looking at the car') }} @if ($service->about)<br><small class="muted">{{ $service->about }}</small>@endif</span></label>
                @endforeach
                @error('services')<p class="field-error">{{ $message }}</p>@enderror
                <small class="muted">{{ __('Oil, pads and tyres are paid apart unless the price says so.') }}</small>
            </fieldset>
            <fieldset class="field-group">
                <legend>2. {{ __('When?') }}</legend>
                <div class="form-row">
                    <x-pick name="day" :label="__('Day')" :options="\App\Http\Controllers\BookingController::dayOptions($free)" required />
                    <x-pick name="time" :label="__('Time')" :options="array_map(fn ($text) => __($text), \App\Models\Booking::TIMES)" />
                </div>
            </fieldset>
            <fieldset class="field-group">
                <legend>3. {{ __('Your car and where it is') }}</legend>
                <div class="form-row">
                    <x-field name="car" :label="__('Car')" :placeholder="__('Toyota IST')" required maxlength="80" />
                    <x-field name="plate" :label="__('Plate number')" :hint="__('optional')" placeholder="T 123 ABC" maxlength="20" />
                </div>
                <x-field name="place" type="textarea" rows="2" :label="__('Where is the car?')" :placeholder="__('Mbezi Beach, near the church, white gate')" required maxlength="300" />
            </fieldset>
            <fieldset class="field-group">
                <legend>4. {{ __('You') }}</legend>
                <div class="form-row">
                    <x-field name="name" :label="__('Name')" :value="auth()->user()?->name" required maxlength="120" />
                    <x-field name="phone" type="tel" :label="__('Phone number')" :value="auth()->user()?->phone" required />
                </div>
                <x-field name="notes" type="textarea" rows="2" :label="__('Anything else?')" :hint="__('optional')" maxlength="1000" />
            </fieldset>
            <button class="button button-primary" type="submit">🔧 {{ __('Book') }}</button>
            @guest<p class="muted small">{{ __('No account needed. With an account you see all your bookings:') }} <a href="{{ route('register') }}">{{ __('Register for free') }}</a></p>@endguest
        </form>
    @endif
    @include('partials.install')
@endsection
