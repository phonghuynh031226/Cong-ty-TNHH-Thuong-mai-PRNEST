<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $requestedLocale = $request->query('lang');

    if (in_array($requestedLocale, ['vi', 'en'], true)) {
        $request->session()->put('site_locale', $requestedLocale);
    }

    $locale = $request->session()->get('site_locale');

    if (! in_array($locale, ['vi', 'en'], true)) {
        $countryCode = strtoupper((string) $request->header('CF-IPCountry', ''));

        if (! preg_match('/^[A-Z]{2}$/', $countryCode) || $countryCode === 'XX') {
            $ipAddress = $request->ip();

            if (filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                try {
                    $response = Http::acceptJson()
                        ->timeout(1.2)
                        ->get('https://ipwho.is/'.rawurlencode($ipAddress), [
                            'fields' => 'success,country_code',
                        ]);

                    if ($response->successful() && $response->json('success') === true) {
                        $countryCode = strtoupper((string) $response->json('country_code', ''));
                    }
                } catch (\Throwable) {
                    // Use the browser language if the geolocation service is unavailable.
                }
            }
        }

        if (preg_match('/^[A-Z]{2}$/', $countryCode) && $countryCode !== 'XX') {
            $locale = $countryCode === 'VN' ? 'vi' : 'en';
        } else {
            $preferredLanguage = strtolower((string) $request->header('Accept-Language', ''));
            $locale = $preferredLanguage === '' || str_starts_with($preferredLanguage, 'vi') ? 'vi' : 'en';
        }

        $request->session()->put('site_locale', $locale);
    }

    App::setLocale($locale);

    return view('index', ['locale' => $locale]);
});
