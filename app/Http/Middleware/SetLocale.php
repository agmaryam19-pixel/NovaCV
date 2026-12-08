<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $allowedLocales = ['fr', 'en'];
        // Priorite: session, puis cookie HTTP, puis valeur par defaut.
        $locale = $request->session()->get('locale');
        if (!$locale) {
            $locale = $request->cookie('locale', config('app.locale', 'fr'));
        }

        // Securise la valeur pour eviter une locale inconnue.
        if (!in_array($locale, $allowedLocales, true)) {
            $locale = config('app.locale', 'fr');
        }

        // Resynchronise la session pour les requetes suivantes.
        $request->session()->put('locale', $locale);

        // Applique la langue a toute la requete courante.
        App::setLocale($locale);

        return $next($request);
    }
}
