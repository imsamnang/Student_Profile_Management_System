<?php

namespace App\Support;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

/**
 * Centralised locale handling for SPMS.
 *
 * Supported locales: en, kh.
 * Persistence order: session > cookie > config('app.locale').
 */
class LocaleManager
{
    public const SUPPORTED = ['en', 'kh'];

    public const COOKIE = 'spms_locale';

    public static function current(): string
    {
        $session = Session::get('locale');
        if (in_array($session, self::SUPPORTED, true)) {
            return $session;
        }

        $cookie = Cookie::get(self::COOKIE);
        if (in_array($cookie, self::SUPPORTED, true)) {
            return $cookie;
        }

        return in_array(config('app.locale'), self::SUPPORTED, true)
            ? config('app.locale')
            : 'en';
    }

    public static function set(string $locale): string
    {
        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = 'en';
        }

        Session::put('locale', $locale);
        Cookie::queue(self::COOKIE, $locale, 60 * 24 * 365);
        App::setLocale($locale);

        return $locale;
    }

    public static function apply(): string
    {
        $locale = self::current();
        App::setLocale($locale);

        return $locale;
    }
}
