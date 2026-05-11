<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        if (!in_array($locale, ['ar', 'fr', 'en'])) {
            abort(400);
        }

        $request->session()->put('locale', $locale);

        return redirect()->back()->withCookie(
            cookie('locale', $locale, 60 * 24 * 365)
        );
    }
}
