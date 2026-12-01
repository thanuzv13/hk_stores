<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to access the songs library.');
        }

        $user = Auth::user();

        // Admins bypass approval check; users must be approved.
        if (!$user->isAdmin() && !$user->is_approved) {
            return redirect()->route('home')->with('info', 'Your account is pending approval by the administrator.');
        }

        return $next($request);
    }
}
