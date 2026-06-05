<!-- header start -->
<header class="header sticky-top">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="header-left clearfix">
                    <div class="logo text-center d-none d-md-block">
                        <a href="/">
                            <img src="{{ picture_ulr(lelexiao_config_get('img_logo')) }}" alt="{{ lelexiao_config_get('text_logo', '乐消宝') }}">
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="header-right clearfix">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <div class="container-fluid">
                            <a class="navbar-brand brand-lockup" href="/">
                                <span class="brand-title">{{ lelexiao_config_get('text_logo', '乐消宝') }}</span>
                                <span class="brand-subtitle">选购、支付、查单一条线完成</span>
                            </a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#navbarColor" aria-controls="navbarColor" aria-expanded="false"
                                    aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse" id="navbarColor">
                                <ul class="navbar-nav me-auto">
                                    <li class="nav-item">
                                        <a class="nav-link @if(\Illuminate\Support\Facades\Request::path() == '/') active @endif" href="/">{{ __('lelexiao.home_page') }}</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link @if(\Illuminate\Support\Facades\Request::url() == url('order-search')) active @endif" href="{{ url('order-search') }}">{{ __('lelexiao.order_search') }}</a>
                                    </li>
                                </ul>
                                @if(\Illuminate\Support\Facades\Request::path() == '/')
                                    <form class="catalog-search" id="catalogSearchForm">
                                        <span class="catalog-search-label">快速筛选</span>
                                        <input class="form-control form-control-sm me-sm-2" id="searchText" type="text" placeholder="{{ __('lelexiao.search_goods_name') }}">
                                        <button class="btn btn-secondary my-2 my-sm-0" type="button" id="searchBtn" aria-label="搜索商品">
                                            <i class="ali-icon">&#xe65c;</i>
                                        </button>
                                        <button class="btn btn-light my-2 my-sm-0" type="button" id="searchClear">清空</button>
                                    </form>
                                @else
                                    <div class="nav-shortcut">
                                        <span class="nav-shortcut-copy">下单完成后可随时回查进度和结果</span>
                                        <a href="{{ url('order-search') }}" class="btn btn-outline-primary btn-sm">查订单</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header end -->
