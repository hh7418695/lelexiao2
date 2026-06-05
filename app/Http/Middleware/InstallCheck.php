<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class InstallCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // 安装检查
        $installLock = base_path().DIRECTORY_SEPARATOR.'install.lock';
        if (file_exists($installLock)) {
            return redirect(url('/'));
        }

        return $next($request);
    }
}
