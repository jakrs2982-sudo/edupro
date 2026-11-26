<?php

namespace App\Http\Controllers;

class LangController extends Controller
{
    public function switch(string $locale)
    {
        if (in_array($locale, ['bn', 'en'])) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }
}
