@extends('layouts.app')

@section('title', __('Register'))
@section('main-class', 'page-narrow')

@section('content')
    <div class="card auth-card">
        <h1>{{ __('Create your account') }}</h1>
        <ul class="perks">@foreach (config('site.perks') as $perk)<li>✅ {{ __($perk) }}</li>@endforeach</ul>
        <form method="post" action="{{ route('register') }}" class="form-stack">
            @csrf
            <x-field name="name" :label="__('Your full name')" required maxlength="100" autocomplete="name" />
            @if (config('site.organisation'))
                <x-field name="organisation" :label="__(config('site.organisation'))" required maxlength="150" />
            @endif
            <x-field name="phone" type="tel" :label="__('Phone number')" :hint="__('You sign in with this')" required autocomplete="tel" />
            <x-field name="password" type="password" :label="__('Password')" :hint="__('At least 6 characters')" required minlength="6" autocomplete="new-password" />
            <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required minlength="6" autocomplete="new-password" />
            <button class="button button-primary button-wide" type="submit">{{ __('Create my account') }}</button>
        </form>
        <p class="auth-switch">{{ __('Already registered?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p>
    </div>
@endsection
