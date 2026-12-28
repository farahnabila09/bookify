<?php

namespace App\Http\Middleware;

use App\Enums\Language;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Shows the pages in the language the logged-in user chose on their profile.
 * Guests and admins see English.
 */
class SetLanguageFromUser
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        $language = $user && $user->role !== 'admin' ? $user->language : Language::English;

        app()->setLocale(($language ?? Language::English)->value);

        return $next($request);
    }
}
