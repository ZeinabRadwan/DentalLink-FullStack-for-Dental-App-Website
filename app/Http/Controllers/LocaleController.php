<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, SetLocale::SUPPORTED, true)) {
            abort(404);
        }

        $request->session()->put('locale', $locale);

        $previous = url()->previous();
        $fallback = url('/');

        if (! is_string($previous) || $previous === '' || ! str_starts_with($previous, url('/'))) {
            return redirect($fallback);
        }

        return redirect($previous);
    }
}
