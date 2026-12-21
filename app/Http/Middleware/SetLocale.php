<?php

namespace App\Http\Middleware;

use App\Http\Controllers\LocaleController;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kiswahili by default; English if the visitor chose it.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', $request->cookie('locale'));

        app()->setLocale(array_key_exists((string) $locale, LocaleController::LOCALES) ? $locale : 'sw');

        return $next($request);
    }
}
