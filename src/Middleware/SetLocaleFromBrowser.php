<?php

namespace Beholdr\FolioTranslate\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Mcamara\LaravelLocalization\LanguageNegotiator;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromBrowser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $negotiator = new LanguageNegotiator(LaravelLocalization::getDefaultLocale(), LaravelLocalization::getSupportedLocales(), $request);

        $clientLocale = $negotiator->negotiateLanguage();

        if (LaravelLocalization::getCurrentLocale() !== $clientLocale) {
            LaravelLocalization::setLocale($clientLocale);
        }

        return $next($request);
    }
}
