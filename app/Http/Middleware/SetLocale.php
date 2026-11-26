<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', 'bn'); // ডিফল্ট ভাষা বাংলা
        if (! in_array($locale, ['bn', 'en'])) {
            $locale = 'bn';
        }
        app()->setLocale($locale);

        return $next($request);
    }
}
