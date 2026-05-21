<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        $availableLocales = ['es', 'en', 'gl'];

        if (in_array($locale, $availableLocales)) {

            Session::put('locale', $locale);

            App::setLocale($locale);
        }

        return redirect()->back();
    }
}
