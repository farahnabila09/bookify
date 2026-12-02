<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStudent
{
    /**
     * Only students can make or view their own bookings; admins manage them instead.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role === 'admin') {
            return redirect()->route('admin.bookings')
                ->withErrors(['booking' => 'Admins cannot make bookings. You can manage facilities and booking requests here.']);
        }

        return $next($request);
    }
}
