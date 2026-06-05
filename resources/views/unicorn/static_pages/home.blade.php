@extends('unicorn.layouts.default')
@section('content')
    @php
        $groupCount = count($data ?? []);
        $goodsCollection = collect($data ?? [])->flatMap(function ($group) {
            return $group['goods'] ?? [];
        });
        $goodsCount = $goodsCollection->count();
        $autoGoodsCount = $goodsCollection->where('type', \App\Models\Goods::AUTOMATIC_DELIVERY)->count();
    @endphp

    <section class="hero-panel">
        <div class="container">
            <div class="hero-surface">
                <div class="row align-items-center g-4">
                    <div class="col-12 col-lg-7">
                        <div class="hero-copy">
                            <span class="hero-kicker">LELEXIAO</span>
                            <h1>{{ lelexiao_config_get('title', lelexiao_config_get('text_logo', '乐消宝')) }}</h1>
                            <p>{{ lelexiao_config_get('description', '精选商品统一展示，支持快速下单、自动交付与订单自助查询。') }}</p>
                            <div class="hero-actions">
                                <a href="#catalog" class="btn btn-primary btn-lg">立即选购</a>
                                <a href="{{ url('order-search') }}" class="btn btn-outline-secondary btn-lg">查询订单</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="hero-metrics">
                            <div class="metric-card">
                                <span class="metric-value">{{ $goodsCount }}</span>
                                <span class="metric-label">在售商品</span>
                            </div>
                            <div class="metric-card">
                                <span class="metric-value">{{ $groupCount }}</span>
                                <span class="metric-label">商品分组</span>
                            </div>
                            <div class="metric-card">
                                <span class="metric-value">{{ $autoGoodsCount }}</span>
                                <span class="metric-label">自动发货商品</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-trustbar">
                    <div class="hero-trust-item">
                        <strong>下单更快</strong>
                        <span>从选购到查单保持同一条清晰路径</span>
                    </div>
                    <div class="hero-trust-item">
                        <strong>状态透明</strong>
                        <span>支付、处理中、完成结果都能直接回看</span>
                    </div>
                    <div class="hero-trust-item">
                        <strong>移动端友好</strong>
                        <span>手机打开也能完成下单和订单找回</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(trim((string) lelexiao_config_get('notice', '')) !== '')
        <div class="notice">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="card notice-card mt-3">
                            <div class="card-body">
                                <div class="notice-title">{{ __('lelexiao.site_announcement') }}</div>
                                <div class="notice-body">{!! lelexiao_config_get('notice') !!}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <section class="main-container" id="catalog">
        <div class="category">
            <div class="container">
                <div class="row align-items-end">
                    <div class="col-md-7">
                        <h3 class="catalog-title">{{ __('lelexiao.equipment.what_do_you_need_today') }}</h3>
                        <p class="catalog-subtitle">{{ lelexiao_config_get('description', '按分类浏览，快速找到你需要的商品。') }}</p>
                    </div>
                    <div class="col-md-5">
                        <div class="catalog-feedback text-md-end">
                            <span id="catalogStatus">共 {{ $goodsCount }} 件商品</span>
                        </div>
                    </div>
                    @if($goodsCount > 0)
                        <div class="col-md-12">
                            <div class="category-menus">
                                <ul class="nav nav-pills justify-content-center justify-content-md-start">
                                    <li class="nav-item">
                                        <a href="#group-all" data-bs-toggle="tab" class="btn btn-outline-secondary active">{{ __('lelexiao.group_all') }}</a>
                                    </li>
                                    @foreach($data as $group)
                                        <li class="nav-item">
                                            <a href="#group-{{ $group['id'] }}" data-bs-toggle="tab" class="btn btn-outline-secondary">{{ $group['gp_name'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="goods">
            <div class="container">
                @if($goodsCount === 0)
                    <div class="empty-card">
                        <h4>商品目录正在整理中</h4>
                        <p>当前还没有可展示的商品。你可以先进入订单查询页，或稍后再回来查看。</p>
                        <a href="{{ url('order-search') }}" class="btn btn-outline-primary">前往查单</a>
                    </div>
                @else
                <div class="goods-list mb-5">
                    <div id="goodsTabContent" class="tab-content">
                        <div class="tab-pane fade active show" id="group-all">
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-4 goods-grid">
                                @foreach($data as $group)
                                    @foreach($group['goods'] as $goods)
                                        <div class="col goods-item" data-name="{{ strtolower($goods['gd_name']) }}" data-group="{{ strtolower($group['gp_name']) }}">
                                            @php
                                                $isAuto = $goods['type'] == \App\Models\Goods::AUTOMATIC_DELIVERY;
                                                $stockValue = (int) $goods['in_stock'];
                                            @endphp
                                            <div class="card goods-card h-100 position-relative">
                                                <div class="goods-card-top">
                                                    @if($isAuto)
                                                        <span class="badge bg-success goods-badge">
                                                            <i class="ali-icon">&#xe7db;</i>
                                                            {{ __('goods.fields.automatic_delivery') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning goods-badge">
                                                            <i class="ali-icon">&#xe74b;</i>
                                                            {{ __('goods.fields.manual_processing') }}
                                                        </span>
                                                    @endif
                                                    <span class="goods-group-tag">{{ $group['gp_name'] }}</span>
                                                </div>
                                                <img src="{{ picture_ulr($goods['picture']) }}" class="card-img-top goods-cover" alt="{{ $goods['gd_name'] }}">
                                                <div class="card-body">
                                                    <h5 class="card-title goods-title">{{ $goods['gd_name'] }}</h5>
                                                    <div class="goods-quickline">
                                                        <span>{{ $isAuto ? '支付后自动交付' : '支付后人工处理' }}</span>
                                                        <span>{{ $stockValue > 0 ? '可直接下单' : '库存紧张' }}</span>
                                                    </div>
                                                    <div class="goods-meta">
                                                        <span class="goods-price">{{ __('lelexiao.money_symbol') }}{{ $goods['actual_price'] }}</span>
                                                        <span class="goods-stock @if($stockValue <= 5) is-low @endif">{{ __('goods.fields.in_stock') }}：{{ $stockValue }}</span>
                                                    </div>
                                                    <div class="goods-flags">
                                                        @if($goods['wholesale_price_cnf'])
                                                            <span class="goods-flag goods-flag-discount">{{ __('lelexiao.home_discount') }}</span>
                                                        @endif
                                                        <span class="goods-flag">{{ $isAuto ? '快发' : '人工' }}</span>
                                                    </div>
                                                    <a href="{{ url("/buy/{$goods['id']}") }}" class="btn btn-primary goods-cta">
                                                        <i class="ali-icon">&#xe7d8;</i>
                                                        立即查看并下单
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>

                        @foreach($data as $group)
                            <div class="tab-pane fade" id="group-{{ $group['id'] }}">
                                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-4 goods-grid">
                                    @foreach($group['goods'] as $goods)
                                        <div class="col goods-item" data-name="{{ strtolower($goods['gd_name']) }}" data-group="{{ strtolower($group['gp_name']) }}">
                                            @php
                                                $isAuto = $goods['type'] == \App\Models\Goods::AUTOMATIC_DELIVERY;
                                                $stockValue = (int) $goods['in_stock'];
                                            @endphp
                                            <div class="card goods-card h-100 position-relative">
                                                <div class="goods-card-top">
                                                    @if($isAuto)
                                                        <span class="badge bg-success goods-badge">
                                                            <i class="ali-icon">&#xe7db;</i>
                                                            {{ __('goods.fields.automatic_delivery') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning goods-badge">
                                                            <i class="ali-icon">&#xe74b;</i>
                                                            {{ __('goods.fields.manual_processing') }}
                                                        </span>
                                                    @endif
                                                    <span class="goods-group-tag">{{ $group['gp_name'] }}</span>
                                                </div>
                                                <img src="{{ picture_ulr($goods['picture']) }}" class="card-img-top goods-cover" alt="{{ $goods['gd_name'] }}">
                                                <div class="card-body">
                                                    <h5 class="card-title goods-title">{{ $goods['gd_name'] }}</h5>
                                                    <div class="goods-quickline">
                                                        <span>{{ $isAuto ? '支付后自动交付' : '支付后人工处理' }}</span>
                                                        <span>{{ $stockValue > 0 ? '可直接下单' : '库存紧张' }}</span>
                                                    </div>
                                                    <div class="goods-meta">
                                                        <span class="goods-price">{{ __('lelexiao.money_symbol') }}{{ $goods['actual_price'] }}</span>
                                                        <span class="goods-stock @if($stockValue <= 5) is-low @endif">{{ __('goods.fields.in_stock') }}：{{ $stockValue }}</span>
                                                    </div>
                                                    <div class="goods-flags">
                                                        @if($goods['wholesale_price_cnf'])
                                                            <span class="goods-flag goods-flag-discount">{{ __('lelexiao.home_discount') }}</span>
                                                        @endif
                                                        <span class="goods-flag">{{ $isAuto ? '快发' : '人工' }}</span>
                                                    </div>
                                                    <a href="{{ url("/buy/{$goods['id']}") }}" class="btn btn-primary goods-cta">
                                                        <i class="ali-icon">&#xe7d8;</i>
                                                        立即查看并下单
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="catalogEmptyState" class="catalog-empty d-none">
                    <div class="empty-card">
                        <h4>没有找到匹配商品</h4>
                        <p>试试更短的关键词，或者切换分类重新浏览。</p>
                    </div>
                </div>

                <section class="experience-strip">
                    <div class="row g-4">
                        <div class="col-12 col-lg-4">
                            <div class="experience-card">
                                <span class="experience-index">01</span>
                                <h4>先选商品</h4>
                                <p>按分类浏览，在售状态、库存和交付方式都直接可见。</p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="experience-card">
                                <span class="experience-index">02</span>
                                <h4>再确认订单</h4>
                                <p>提交前再次校验库存、限购和联系方式，减少误下单。</p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="experience-card">
                                <span class="experience-index">03</span>
                                <h4>最后查结果</h4>
                                <p>支付完成后直达订单详情，支持浏览器记录和邮箱回查。</p>
                            </div>
                        </div>
                    </div>
                </section>
                @endif
            </div>
        </div>
    </section>
@stop

@section('js')
    <script>
        (function () {
            var input = document.getElementById('searchText');
            var searchBtn = document.getElementById('searchBtn');
            var clearBtn = document.getElementById('searchClear');
            var status = document.getElementById('catalogStatus');
            var emptyState = document.getElementById('catalogEmptyState');

            if (!input || !status || !emptyState) {
                return;
            }

            var tabs = document.querySelectorAll('#goodsTabContent .tab-pane');

            function activePane() {
                return document.querySelector('#goodsTabContent .tab-pane.active.show') || tabs[0];
            }

            function applyFilter() {
                var keyword = (input.value || '').trim().toLowerCase();
                var pane = activePane();
                var items = pane ? pane.querySelectorAll('.goods-item') : [];
                var visibleCount = 0;

                items.forEach(function (item) {
                    var name = item.getAttribute('data-name') || '';
                    var group = item.getAttribute('data-group') || '';
                    var matched = !keyword || name.indexOf(keyword) !== -1 || group.indexOf(keyword) !== -1;
                    item.classList.toggle('d-none', !matched);
                    if (matched) {
                        visibleCount += 1;
                    }
                });

                status.textContent = keyword ? ('关键词“' + input.value.trim() + '”匹配 ' + visibleCount + ' 件') : ('当前展示 ' + visibleCount + ' 件');
                emptyState.classList.toggle('d-none', visibleCount > 0);
            }

            input.addEventListener('input', applyFilter);
            searchBtn.addEventListener('click', applyFilter);
            input.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    applyFilter();
                }
            });
            clearBtn.addEventListener('click', function () {
                input.value = '';
                applyFilter();
                input.focus();
            });

            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (tab) {
                tab.addEventListener('shown.bs.tab', applyFilter);
            });

            applyFilter();
        })();
    </script>
@stop
