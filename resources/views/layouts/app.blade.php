<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.head')
    <title>@yield('title', __(config('site.tagline'))) · {{ config('site.name') }}</title>
    <meta name="description" content="@yield('description', __(config('site.description')))">
    @yield('meta')
</head>
<body class="{{ auth()->check() ? 'with-tabs' : 'public' }}">
    <header class="topbar">
        <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('home') }}"><img src="{{ asset('icon.svg') }}" alt="" width="34" height="34"><span>{{ config('site.name') }}</span></a>
        @auth
            <nav class="main-nav" aria-label="{{ __('Main menu') }}">
                @foreach (config('site.nav') as [$route, $pattern, $emoji, $label])
                    <a class="{{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ __($label) }}</a>
                @endforeach
                @if (auth()->user()->is_admin)
                    <a class="{{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">{{ __('Admin') }}</a>
                @endif
            </nav>
        @endauth
        <div class="top-actions">
            @include('partials.language')
            @auth
                <a class="avatar" href="{{ route('account.edit') }}" title="{{ __('My account') }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</a>
            @else
                <a class="button button-primary button-small" href="{{ route('login') }}">{{ __('Sign in') }}</a>
            @endauth
        </div>
    </header>

    @if (session('status'))
        <div class="toast" role="status">{{ session('status') }}</div>
    @endif

    <main class="page @yield('main-class')">
        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <strong>{{ __('Please check:') }}</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    @auth
        <nav class="tabbar" aria-label="{{ __('Quick menu') }}">
            @foreach (array_slice(config('site.nav'), 0, 4) as [$route, $pattern, $emoji, $label])
                <a class="{{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}"><span>{{ $emoji }}</span>{{ __($label) }}</a>
            @endforeach
            <details class="tab-more">
                <summary><span>☰</span>{{ __('More') }}</summary>
                <div class="tab-menu">
                    @foreach (array_slice(config('site.nav'), 4) as [$route, $pattern, $emoji, $label])
                        <a href="{{ route($route) }}">{{ $emoji }} {{ __($label) }}</a>
                    @endforeach
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.index') }}">🛡️ {{ __('Admin') }}</a>
                    @endif
                    <a href="{{ route('home') }}">🌍 {{ __('Front page') }}</a>
                    <a href="{{ route('account.edit') }}">👤 {{ __('My account') }}</a>
                </div>
            </details>
        </nav>
    @else
        <footer class="footer"><p>{{ config('site.name') }} · {{ __(config('site.tagline')) }}</p></footer>
    @endauth
</body>
</html>
