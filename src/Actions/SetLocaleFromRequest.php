<?php

namespace Beholdr\FolioTranslate\Actions;

use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class SetLocaleFromRequest
{
    public function __invoke(Request $request)
    {
        $locale = $request->getPreferredLanguage();

        if (app()->getLocale() !== $locale && LaravelLocalization::checkLocaleInSupportedLocales($locale)) {
            LaravelLocalization::setLocale($locale);
        }
    }
}
