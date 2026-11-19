<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request and set application locale.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['en', 'id'];

        // 1. Check session
        if (Session::has('locale') && in_array(Session::get('locale'), $supportedLocales, true)) {
            App::setLocale(Session::get('locale'));
        }
        // 2. Check cookie if session is not set
        elseif ($request->hasCookie('cargo_locale') && in_array($request->cookie('cargo_locale'), $supportedLocales, true)) {
            $locale = $request->cookie('cargo_locale');
            App::setLocale($locale);
            Session::put('locale', $locale);
        } else {
            App::setLocale('id');
            Session::put('locale', 'id');
        }

        return $next($request);
    }
}
