@extends('layouts.app')

@section('title', __('Sign in'))
@section('main-class', 'page-narrow')

@section('content')
    <div class="card auth-card">
        <h1>{{ __('Welcome back') }} 👋</h1>
        <form method="post" action="{{ route('login') }}" class="form-stack">
            @csrf
            <x-field name="phone" type="tel" :label="__('Phone number')" required autofocus autocomplete="tel" />
            <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
            <button class="button button-primary button-wide" type="submit">{{ __('Sign in') }}</button>
        </form>
        <p class="auth-switch">{{ __('No account yet?') }} <a href="{{ route('register') }}">{{ __('Register for free') }}</a></p>
    </div>
    @include('partials.install')
@endsection
