<?php

namespace Tests\Feature;

use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Home\OrderController;
use App\Http\Middleware\LelexiaoBoot;
use App\Http\Middleware\LelexiaoSystem;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Mockery;
use Tests\TestCase;

class UpgradeBaselineTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    public function testCriticalRoutesAreRegistered()
    {
        $routes = $this->app['router']->getRoutes();
        $checks = [
            ['GET', '/'],
            ['GET', '/buy/1'],
            ['GET', '/order-search'],
            ['POST', '/create-order'],
            ['GET', '/admin'],
            ['GET', '/admin/auth/login'],
        ];

        foreach ($checks as [$method, $uri]) {
            $route = $routes->match(Request::create($uri, $method));

            $this->assertNotNull($route, sprintf('Route [%s %s] should be registered.', $method, $uri));
        }
    }

    public function testHomeControllerIndexRendersViewWithMockedGoodsService()
    {
        $goodsService = Mockery::mock();
        $goodsService->shouldReceive('withGroup')->once()->andReturn(collect());

        $this->app->instance('Service\GoodsService', $goodsService);
        $this->withoutMiddleware([LelexiaoBoot::class, LelexiaoSystem::class]);

        $response = $this->app->make(HomeController::class)->index(Request::create('/', 'GET'));

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('unicorn.static_pages.home', $response->name());
    }

    public function testOrderControllerSearchPageRendersView()
    {
        $this->withoutMiddleware([LelexiaoBoot::class, LelexiaoSystem::class]);
        $response = $this->app->make(OrderController::class)->orderSearch(Request::create('/order-search', 'GET'));

        $this->assertInstanceOf(View::class, $response);
        $this->assertSame('unicorn.static_pages.searchOrder', $response->name());
    }
}
