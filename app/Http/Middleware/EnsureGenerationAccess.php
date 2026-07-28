<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGenerationAccess
{
    /**
     * Handle an incoming request.
     * Checks if logged-in user is authorized to perform generation N+1 operations.
     */
    public function handle(Request $request, Closure $next, ?int $maxLevel = 4): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->generation_level > $maxLevel) {
            abort(403, 'Your generation level does not have permission to perform this action.');
        }

        return $next($request);
    }
}
