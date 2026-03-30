<?php

namespace App\Http\Middleware;

use App\Providers\AppServiceProvider;
use Closure;

class LelexiaoSystem
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->getScheme() == 'https') {
            $httpsConfig = [
                'https' => true,
            ];
            config([
                'admin' => array_merge(config('admin'), $httpsConfig),
            ]);
            (new AppServiceProvider(app()))->register();
        }

        return $next($request);
    }
}
