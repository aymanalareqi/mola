<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Symfony\Component\HttpFoundation\Response;

class SetPublicLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale') ?? 'ar';

        if ($request->route('locale') === 'ar') {
            return redirect()->to(LaravelLocalization::getLocalizedURL(false, $request->fullUrl()) ?: route('home'), 301);
        }

        LaravelLocalization::setLocale($locale);

        return $next($request);
    }
}
