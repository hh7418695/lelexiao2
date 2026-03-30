<?php


namespace App\Http\Controllers;

class BaseController extends Controller
{

    /**
     * 渲染模板
     *
     * @param string $tpl 模板名称
     * @param array $data 数据
     * @param array $pageTitle 页面标题
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View

     */
    protected function render(string $tpl, $data = [], string $pageTitle = '')
    {
        $layout = lelexiao_config_get('template', 'unicorn');
        $tplPath = $layout . '/' .$tpl;
        if (! view()->exists($tplPath)) {
            $tplPath = 'unicorn/' . $tpl;
        }
        return view($tplPath, $data)->with('page_title', $pageTitle);
    }

    /**
     * 错误提示
     *
     * @param string $content 提示内容
     * @param string $jumpUri 跳转url
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View

     */
    protected function err(string $content, $jumpUri = '')
    {
        $layout = lelexiao_config_get('template', 'unicorn');
        $tplPath = $layout . '/errors/error';
        if (! view()->exists($tplPath)) {
            $tplPath = 'unicorn/errors/error';
        }
        return view($tplPath, ['title' => __('lelexiao.error_title'), 'content' => $content, 'url' => $jumpUri])
            ->with('page_title', __('lelexiao.error_title'));
    }

}
