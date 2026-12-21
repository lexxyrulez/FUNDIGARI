<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public const LOCALES = ['sw' => 'Kiswahili', 'en' => 'English'];

    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, self::LOCALES), 404);

        $request->session()->put('locale', $locale);

        return back()->withCookie(cookie()->forever('locale', $locale));
    }
}
