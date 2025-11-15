<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {


        if (!in_array($locale, ['es', 'en'])) {
            $locale = 'es';
        }

        Session::put('locale', $locale);
        App::setLocale($locale);

        return redirect(url()->previous());
    }
}
