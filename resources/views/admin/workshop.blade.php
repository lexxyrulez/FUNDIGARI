@extends('layouts.app')

@section('title', __('Services and settings'))

@section('content')
    <x-heading :title="'⚙️ '.__('Services and settings')" :back="route('admin.bookings.index')" :back-text="__('Bookings')" />
    <section class="card">
        <h2>{{ __('Services') }}</h2>
        @foreach ($services as $service)
            <form class="list-row wrap" method="post" action="{{ route('admin.services.update', $service) }}">
                @csrf
                @method('PUT')
                <input name="name" value="{{ $service->name }}" maxlength="80" required aria-label="{{ __('Name') }}">
                <input name="price" type="number" min="0" value="{{ $service->price }}" placeholder="{{ __('after looking') }}" aria-label="{{ __('Price (TSh)') }}">
                <input name="about" value="{{ $service->about }}" maxlength="200" placeholder="{{ __('Short note') }}" aria-label="{{ __('Short note') }}">
                <label class="switch-row"><input type="checkbox" name="is_active" value="1" @checked($service->is_active)> <span>{{ __('Shown') }}</span></label>
                <button class="button button-quiet button-small" type="submit">{{ __('Save') }}</button>
            </form>
        @endforeach
        <p class="muted small">{{ __('A price left empty means that the price is given after looking at the car.') }}</p>
    </section>
    <form class="card form-stack" method="post" action="{{ route('admin.services.store') }}">
        @csrf
        <h2>{{ __('Add a service') }}</h2>
        <div class="form-row">
            <x-field name="name" :label="__('Name')" required maxlength="80" />
            <x-field name="price" type="number" :label="__('Price (TSh)')" :hint="__('optional')" />
        </div>
        <x-field name="about" :label="__('Short note')" :hint="__('optional')" maxlength="200" />
        <input type="hidden" name="is_active" value="1">
        <button class="button button-primary" type="submit">{{ __('Add') }}</button>
    </form>
    <form class="card form-stack" method="post" action="{{ route('admin.settings') }}">
        @csrf
        @method('PUT')
        <h2>{{ __('Settings') }}</h2>
        <fieldset class="field-group">
            <legend>{{ __('Days you work') }}</legend>
            @foreach (\App\Models\Booking::DAYS as $number => $day)
                <label class="switch-row"><input type="checkbox" name="days[]" value="{{ $number }}" @checked(in_array($number, $days, true))> <span>{{ __($day) }}</span></label>
            @endforeach
        </fieldset>
        <x-field name="per_time" type="number" min="1" max="100" :label="__('Cars in each time')" :hint="__('Morning and afternoon each take this many')" :value="$perTime" required />
        <x-field name="phone" type="tel" :label="__('Workshop phone and WhatsApp')" :value="$phone" />
        <x-field name="area" :label="__('Where you work')" :placeholder="__('Dar es Salaam: Kinondoni, Ubungo and Ilala')" :value="$area" maxlength="300" />
        <button class="button button-primary" type="submit">{{ __('Save') }}</button>
    </form>
@endsection
