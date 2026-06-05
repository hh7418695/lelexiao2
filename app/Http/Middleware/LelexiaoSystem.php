<?php

namespace App\Http\Middleware;

use Closure;

class LelexiaoSystem
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        if ($request->getScheme() == 'https') {
            config(['admin.https' => true]);
        }

        return $next($request);
    }
}
