<?php

namespace App\Http\Middleware;

use App\Models\BaseModel;
use Closure;

class LelexiaoBoot
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        // 安装检查
        $installLock = base_path('install.lock');
        if (! file_exists($installLock)) {
            return redirect(url('install'));
        }

        // QQ/微信反红跳转
        $userAgent = $request->header('user-agent');
        $nowUri = site_url().$request->path();
        if (
            (strpos($userAgent, 'QQ/') !== false
            || strpos($userAgent, 'MicroMessenger') !== false)
            && lelexiao_config_get('is_open_anti_red', BaseModel::STATUS_OPEN) == BaseModel::STATUS_OPEN
        ) {
            return response()->view('common/notencent', ['nowUri' => $nowUri]);
        }

        // 语言设置
        $lang = lelexiao_config_get('language', 'zh_CN');
        app()->setLocale($lang);

        return $next($request);
    }
}
