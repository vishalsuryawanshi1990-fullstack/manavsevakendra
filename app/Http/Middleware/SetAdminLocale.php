<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the admin panel language chosen with the मराठी / English switch.
 * Marathi is the default; the Marathi text in the views doubles as the
 * translation key, and lang/en.json holds the English versions.
 */
class SetAdminLocale
{
    public const LOCALES = ['mr' => 'मराठी', 'en' => 'English'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('admin_locale', 'mr');
        app()->setLocale(array_key_exists($locale, self::LOCALES) ? $locale : 'mr');

        return $next($request);
    }
}
