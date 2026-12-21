@extends('layouts.app')

@section('title', __('My account'))

@section('content')
    <x-heading :title="'👤 '.__('My account')" />
    <div class="two-col">
        <form class="card form-stack" method="post" action="{{ route('account.update') }}">
            @csrf
            @method('PUT')
            <h2>{{ __('My details') }}</h2>
            <x-field name="name" :label="__('Your full name')" :value="$user->name" required maxlength="100" />
            @if (config('site.organisation'))
                <x-field name="organisation" :label="__(config('site.organisation'))" :value="$user->organisation" required maxlength="150" />
            @endif
            <x-field name="phone" type="tel" :label="__('Phone number')" :hint="__('You sign in with this')" :value="$user->phone" required />
            <button class="button button-primary" type="submit">{{ __('Save changes') }}</button>
        </form>
        <div>
            <form class="card form-stack" method="post" action="{{ route('account.password') }}">
                @csrf
                @method('PUT')
                <h2>🔑 {{ __('Change password') }}</h2>
                <x-field name="current_password" type="password" :label="__('Current password')" required autocomplete="current-password" />
                <x-field name="password" type="password" :label="__('New password')" required minlength="6" autocomplete="new-password" />
                <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required minlength="6" autocomplete="new-password" />
                <button class="button button-quiet" type="submit">{{ __('Change password') }}</button>
            </form>
            <form class="card" method="post" action="{{ route('logout') }}">
                @csrf
                <button class="button button-quiet button-wide" type="submit">🚪 {{ __('Sign out') }}</button>
            </form>
        </div>
    </div>
    @include('partials.install')
    <details class="danger-zone">
        <summary>{{ __('Delete my account') }}</summary>
        <form class="form-inline" method="post" action="{{ route('account.destroy') }}" data-confirm="{{ __('Delete your account and all its records forever?') }}">
            @csrf
            @method('DELETE')
            <x-field name="delete_password" type="password" :label="__('Type your password to confirm')" required autocomplete="current-password" />
            <button class="button button-danger" type="submit">{{ __('Delete everything') }}</button>
        </form>
    </details>
@endsection
