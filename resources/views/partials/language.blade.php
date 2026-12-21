@if (app()->getLocale() === 'sw')
    <a class="lang-switch" href="{{ route('locale', 'en') }}" title="Switch to English">EN</a>
@else
    <a class="lang-switch" href="{{ route('locale', 'sw') }}" title="Badili kwenda Kiswahili">SW</a>
@endif
