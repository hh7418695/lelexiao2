<?php

namespace App\Http\Controllers\Home;

use App\Exceptions\RuleValidationException;
use App\Http\Controllers\BaseController;
use App\Models\Pay;
use App\Service\GoodsService;
use App\Service\PayService;
use Illuminate\Database\QueryException;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HomeController extends BaseController
{
    public function __construct(
        private readonly GoodsService $goodsService,
        private readonly PayService $payService,
    ) {}

    /**
     * 首页.
     */
    public function index(Request $request)
    {
        $goods = $this->goodsService->withGroup();

        return $this->render('static_pages/home', ['data' => $goods], __('lelexiao.page-title.home'));
    }

    /**
     * 商品详情.
     */
    public function buy(int $id)
    {
        try {
            $goods = $this->goodsService->detail($id);
            if (! $goods) {
                return $this->err(__('lelexiao.prompt.goods_does_not_exist'));
            }
            $this->goodsService->validatorGoodsStatus($goods);

            if (count($goods->coupon)) {
                $goods->open_coupon = 1;
            }
            $formatGoods = $this->goodsService->format($goods);

            // 加载支付方式
            $client = $this->isMobile() ? Pay::PAY_CLIENT_MOBILE : Pay::PAY_CLIENT_PC;
            $formatGoods->payways = $this->payService->pays($client);

            return $this->render('static_pages/buy', $formatGoods, $formatGoods->gd_name);
        } catch (RuleValidationException $e) {
            return $this->err($e->getMessage());
        }
    }

    /**
     * 极验行为验证 — stub（geetest 包已移除，可通过自定义实现替代）.
     */
    public function geetest(Request $request)
    {
        return response()->json(['success' => 1]);
    }

    /**
     * 安装页面.
     */
    public function install(Request $request)
    {
        return view('common/install');
    }

    /**
     * 执行安装.
     */
    public function doInstall(Request $request)
    {
        try {
            $dbConfig = config('database');
            $mysqlDB = [
                'host' => $request->input('db_host'),
                'port' => $request->input('db_port'),
                'database' => $request->input('db_database'),
                'username' => $request->input('db_username'),
                'password' => $request->input('db_password'),
            ];
            $dbConfig['connections']['mysql'] = array_merge($dbConfig['connections']['mysql'], $mysqlDB);

            $redisDB = [
                'host' => $request->input('redis_host'),
                'password' => $request->input('redis_password', 'null'),
                'port' => $request->input('redis_port'),
            ];
            $dbConfig['redis']['default'] = array_merge($dbConfig['redis']['default'], $redisDB);
            config(['database' => $dbConfig]);
            DB::purge();

            DB::connection()->select('select 1 limit 1');
            Redis::set('lelexiao_com', 'ok');
            Redis::get('lelexiao_com');

            $envExamplePath = base_path('.env.example');
            $envPath = base_path('.env');
            $installLock = base_path('install.lock');
            $installSql = database_path('sql/install.sql');

            $envTemp = file_get_contents($envExamplePath);
            $postData = $request->all();
            $postData['app_key'] = 'base64:'.base64_encode(Encrypter::generateKey(config('app.cipher')));

            foreach ($postData as $key => $item) {
                $envTemp = str_replace('{'.$key.'}', $item, $envTemp);
            }

            file_put_contents($envPath, $envTemp);
            DB::unprepared(file_get_contents($installSql));
            file_put_contents($installLock, 'install ok');

            return 'success';
        } catch (\RedisException $e) {
            return 'Redis配置错误 :'.$e->getMessage();
        } catch (QueryException $e) {
            return '数据库配置错误 :'.$e->getMessage();
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * 简易移动端检测（替代已移除的 jenssegers/agent）.
     */
    private function isMobile(): bool
    {
        $ua = request()->userAgent();

        return (bool) preg_match('/(Mobile|Android|iPhone|iPad|iPod|webOS|BlackBerry|Windows Phone)/i', $ua);
    }
}
