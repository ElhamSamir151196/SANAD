<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    public function switch(Request $request, string $lang): RedirectResponse
    {
        $supported = ['ar', 'en'];
        if (in_array($lang, $supported)) {
            session(['locale' => $lang]);
            app()->setLocale($lang);
        }
        return back();
    }
}