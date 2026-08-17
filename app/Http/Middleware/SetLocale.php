<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', config('app.locale'));

        if (!in_array($locale, ['en', 'ar'])) {
            $locale = config('app.locale');
        }

        App::setLocale($locale);
        View::share('currentLocale', $locale);

        return $next($request);
    }
}
