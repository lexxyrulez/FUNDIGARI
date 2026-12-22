@extends('layouts.app')

@section('content')
    @php
        $open = $free !== [] && $services->isNotEmpty();
        $icon = fn (string $name) => collect(['engine' => '🛢️', 'gearbox' => '⚙️', 'brake' => '🛑', 'puncture' => '🔧', 'tyre' => '🛞', 'battery' => '🔋', 'wash' => '🫧'])
            ->first(fn ($emoji, $word) => str_contains(strtolower($name), $word), '🔩');
    @endphp

    <section class="fg-hero">
        <div class="fg-grid" aria-hidden="true"></div>
        <div>
            @if ($open)<p class="fg-chip"><span class="fg-dot"></span>{{ __('Booking is open') }}</p>@endif
            <h1><span>{{ __('Car service where your car is') }}</span></h1>
            <p class="fg-lead">{{ __('Book an oil change, brake pads, tyres and more. The mechanic comes to your home or office.') }}</p>
            @if ($area)<p class="fg-area">📍 {{ $area }}</p>@endif
            <div class="fg-actions">
                @if ($open)<a class="button button-primary button-big" href="#book">🔧 {{ __('Book now') }}</a>@endif
                @if ($phone)
                    <a class="button button-ghost button-big" href="tel:{{ $phone }}">📞 {{ $phone }}</a>
                    <a class="button button-whatsapp button-big" target="_blank" rel="noopener" href="{{ \App\Models\User::whatsappLink($phone, __('Hello, I would like to book a car service.')) }}">💬 WhatsApp</a>
                @endif
            </div>
        </div>
        <div class="fg-visual" aria-hidden="true">
            <svg viewBox="0 0 400 220" role="presentation">
                <defs>
                    <linearGradient id="fg-line" x1="0" x2="1"><stop offset="0" stop-color="#9fd8ff"/><stop offset=".5" stop-color="#ffffff"/><stop offset="1" stop-color="#38bdf8"/></linearGradient>
                    <linearGradient id="fg-scan" x1="0" x2="1"><stop offset="0" stop-color="#38bdf8" stop-opacity="0"/><stop offset=".5" stop-color="#38bdf8" stop-opacity=".55"/><stop offset="1" stop-color="#38bdf8" stop-opacity="0"/></linearGradient>
                    <clipPath id="fg-body"><path d="M28 150 L36 118 Q44 106 76 101 L128 96 L168 64 Q178 56 198 56 L262 56 Q284 56 300 72 L326 96 L360 104 Q378 108 380 126 L380 150 Z"/></clipPath>
                </defs>
                <line class="fg-ground" x1="0" y1="176" x2="400" y2="176"/>
                <path class="fg-car" d="M28 150 L36 118 Q44 106 76 101 L128 96 L168 64 Q178 56 198 56 L262 56 Q284 56 300 72 L326 96 L360 104 Q378 108 380 126 L380 150 Z"/>
                <path class="fg-window" d="M142 96 L174 70 Q181 64 194 64 L236 64 L236 96 Z"/>
                <path class="fg-window" d="M246 64 L262 64 Q278 64 290 76 L308 96 L246 96 Z"/>
                <g clip-path="url(#fg-body)"><rect class="fg-scan" x="0" y="40" width="46" height="120"/></g>
                <circle class="fg-wheel" cx="106" cy="152" r="26"/><circle class="fg-hub" cx="106" cy="152" r="14"/>
                <circle class="fg-wheel" cx="302" cy="152" r="26"/><circle class="fg-hub" cx="302" cy="152" r="14"/>
                <g class="fg-pin"><circle cx="70" cy="118" r="4"/><line x1="70" y1="118" x2="40" y2="34"/><rect x="6" y="14" width="70" height="22" rx="7"/><text x="41" y="29" text-anchor="middle">{{ __('Oil') }}</text></g>
                <g class="fg-pin"><circle cx="302" cy="152" r="4"/><line x1="302" y1="152" x2="352" y2="34"/><rect x="314" y="14" width="78" height="22" rx="7"/><text x="353" y="29" text-anchor="middle">{{ __('Tyres') }}</text></g>
                <g class="fg-pin"><circle cx="106" cy="152" r="4"/><line x1="106" y1="152" x2="190" y2="205"/><rect x="152" y="196" width="80" height="22" rx="7"/><text x="192" y="211" text-anchor="middle">{{ __('Brakes') }}</text></g>
            </svg>
        </div>
    </section>

    <div class="fg-features">
        <div class="fg-feature"><b>🏠</b><strong>{{ __('The mechanic comes to you') }}</strong><small>{{ __('No need to take the car to a garage.') }}</small></div>
        <div class="fg-feature"><b>📅</b><strong>{{ __('Pick the day and time') }}</strong><small>{{ __('Choose a free day that suits you.') }}</small></div>
        <div class="fg-feature"><b>📍</b><strong>{{ __('Follow your booking') }}</strong><small>{{ __('A link shows every step until the work is done.') }}</small></div>
    </div>

    @if (! $open)
        <div class="card"><x-empty icon="📅">{{ __('Booking online is closed for now. Please call or write on WhatsApp.') }}</x-empty></div>
    @else
        <form id="book" class="card fg-book form-stack" method="post" action="{{ route('bookings.store') }}">
            @csrf
            <div class="fg-book-head"><h2>{{ __('Book a service') }}</h2></div>
            <fieldset class="field-group">
                <legend><span class="fg-step">1</span>{{ __('What does the car need?') }}</legend>
                <div class="svc-grid">
                    @foreach ($services as $service)
                        <label class="svc">
                            <input type="checkbox" name="services[]" value="{{ $service->id }}" @checked(in_array((string) $service->id, (array) old('services', []), true))>
                            <span class="svc-card">
                                <span class="svc-tick" aria-hidden="true">✓</span>
                                <span class="svc-icon" aria-hidden="true">{{ $icon($service->name) }}</span>
                                <strong>{{ __($service->name) }}</strong>
                                <small class="svc-price">{{ $service->price !== null ? 'TSh '.number_format($service->price) : __('price after looking at the car') }}</small>
                                @if ($service->about)<small>{{ $service->about }}</small>@endif
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('services')<p class="field-error">{{ $message }}</p>@enderror
                <small class="muted">{{ __('Oil, pads and tyres are paid apart unless the price says so.') }}</small>
            </fieldset>
            <fieldset class="field-group">
                <legend><span class="fg-step">2</span>{{ __('When?') }}</legend>
                <div class="form-row">
                    <x-pick name="day" :label="__('Day')" :options="\App\Http\Controllers\BookingController::dayOptions($free)" required />
                    <x-pick name="time" :label="__('Time')" :options="array_map(fn ($text) => __($text), \App\Models\Booking::TIMES)" />
                </div>
            </fieldset>
            <fieldset class="field-group">
                <legend><span class="fg-step">3</span>{{ __('Your car and where it is') }}</legend>
                <div class="form-row">
                    <x-field name="car" :label="__('Car')" :placeholder="__('Toyota IST')" required maxlength="80" />
                    <x-field name="plate" :label="__('Plate number')" :hint="__('optional')" placeholder="T 123 ABC" maxlength="20" />
                </div>
                <x-field name="place" type="textarea" rows="2" :label="__('Where is the car?')" :placeholder="__('Mbezi Beach, near the church, white gate')" required maxlength="300" />
            </fieldset>
            <fieldset class="field-group">
                <legend><span class="fg-step">4</span>{{ __('You') }}</legend>
                <div class="form-row">
                    <x-field name="name" :label="__('Name')" :value="auth()->user()?->name" required maxlength="120" />
                    <x-field name="phone" type="tel" :label="__('Phone number')" :value="auth()->user()?->phone" required />
                </div>
                <x-field name="notes" type="textarea" rows="2" :label="__('Anything else?')" :hint="__('optional')" maxlength="1000" />
            </fieldset>
            <button class="button button-primary button-big" type="submit">🔧 {{ __('Book') }}</button>
            @guest<p class="muted small">{{ __('No account needed. With an account you see all your bookings:') }} <a href="{{ route('register') }}">{{ __('Register for free') }}</a></p>@endguest
        </form>
    @endif
    @include('partials.install')
@endsection
