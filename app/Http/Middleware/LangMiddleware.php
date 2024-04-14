<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

class LangMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $lang = strtolower(session()->get('lang'));
        if($lang) {
            app()->setLocale(strtolower($lang));
            session()->put('lang', strtolower($lang));
        } else {
            session()->put('lang', 'fr');
            app()->setLocale('fr');
        }

        return $next($request);
    }
}
