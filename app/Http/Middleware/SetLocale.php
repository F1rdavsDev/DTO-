<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $rawLocale = $request->header('Accept-Language', config('app.locale'));
        $locale = strtolower(trim(explode(',', $rawLocale)[0]));
        $locale = explode('-', $locale)[0];

        if (!in_array($locale, config('app.available_locales', ['en', 'uz', 'ru']))) {
            $locale = config('app.fallback_locale', 'en');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
