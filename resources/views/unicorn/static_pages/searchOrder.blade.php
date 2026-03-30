@extends('unicorn.layouts.default')
@section('content')
    <section class="main-container">
        <div class="container">
            <div class="checkout-shell">
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-10">
                        <div class="card m-3 search-card">
                            <div class="card-body p-4 p-lg-5">
                                <div class="checkout-header">
                                    <div>
                                        <div class="buy-caption">订单查询</div>
                                        <h1 class="checkout-title">{{ __('lelexiao.order_search') }}</h1>
                                        <p class="checkout-subtitle">支持订单号、下单邮箱和最近浏览器记录三种方式，适合不同购买场景。</p>
                                    </div>
                                    <div class="search-side-note">
                                        <strong>浏览器查询</strong>
                                        <span>{{ __('lelexiao.prompt.search_order_browser_tips') }}</span>
                                    </div>
                                </div>

                                <div class="search-mode-grid mt-4">
                                    <button type="button" class="search-mode-card is-active" data-search-target="#order_search_by_sn">
                                        <strong>订单号</strong>
                                        <span>适合单笔订单快速回查</span>
                                    </button>
                                    <button type="button" class="search-mode-card" data-search-target="#order_search_by_email">
                                        <strong>邮箱</strong>
                                        <span>适合查看同邮箱下的多笔订单</span>
                                    </button>
                                    <button type="button" class="search-mode-card" data-search-target="#order_search_by_browser">
                                        <strong>浏览器记录</strong>
                                        <span>适合刚下单后立即找回订单</span>
                                    </button>
                                </div>

                                <div class="buy-form mt-4">
                                    <ul class="nav nav-pills search-tabs mb-3">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-bs-toggle="tab" href="#order_search_by_sn">{{ __('lelexiao.order_search_by_sn') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#order_search_by_email">{{ __('lelexiao.order_search_by_email') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-bs-toggle="tab" href="#order_search_by_browser">{{ __('lelexiao.order_search_by_browser') }}</a>
                                        </li>
                                    </ul>

                                    <div id="searchTabContent" class="tab-content">
                                        <div class="tab-pane fade active show search-pane" id="order_search_by_sn">
                                            <form action="{{ url('search-order-by-sn') }}" method="post">
                                                {{ csrf_field() }}
                                                <div class="form-group row g-3">
                                                    <div class="col-12">
                                                        <div class="search-helper">
                                                            已有准确订单号时，优先使用这种方式，命中最快。
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-lg-8">
                                                        <label for="orderSN" class="col-form-label">{{ __('order.fields.order_sn') }}:</label>
                                                        <input type="text" class="form-control form-control-sm" id="orderSN" name="order_sn" required placeholder="例如：2026032912345678">
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-outline-primary submit-order-btn">
                                                            <i class="ali-icon">&#xe65c;</i> {{ __('lelexiao.search_now') }}</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade search-pane" id="order_search_by_email">
                                            <form action="{{ url('search-order-by-email') }}" method="post">
                                                {{ csrf_field() }}
                                                <div class="form-group row g-3">
                                                    <div class="col-12">
                                                        <div class="search-helper">
                                                            适合找回同一邮箱下的多笔订单记录。
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-lg-8">
                                                        <label for="email" class="col-form-label">{{ __('order.fields.email') }}:</label>
                                                        <input type="email" class="form-control form-control-sm" id="email" name="email" required placeholder="请输入下单时使用的邮箱">
                                                    </div>
                                                    @if(lelexiao_config_get('is_open_search_pwd', \App\Models\BaseModel::STATUS_CLOSE) == \App\Models\BaseModel::STATUS_OPEN)
                                                        <div class="col-12 col-lg-8">
                                                            <label for="searchPwd" class="col-form-label">{{ __('order.fields.search_pwd') }}:</label>
                                                            <input type="password" class="form-control form-control-sm" id="searchPwd" name="search_pwd" required placeholder="请输入查询密码">
                                                        </div>
                                                    @endif
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-outline-primary submit-order-btn">
                                                            <i class="ali-icon">&#xe65c;</i> {{ __('lelexiao.search_now') }}</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade search-pane" id="order_search_by_browser">
                                            <form action="{{ url('search-order-by-browser') }}" method="post">
                                                {{ csrf_field() }}
                                                <div class="form-group row g-3">
                                                    <div class="col-12">
                                                        <div class="search-helper">将读取当前浏览器最近保存的订单记录，不需要再次输入订单号。</div>
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-outline-primary submit-order-btn">
                                                            <i class="ali-icon">&#xe65c;</i> {{ __('lelexiao.search_now') }}</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop
@section('js')
<script>
    (function () {
        var cards = Array.prototype.slice.call(document.querySelectorAll('[data-search-target]'));
        if (!cards.length || typeof bootstrap === 'undefined') {
            return;
        }

        var focusMap = {
            '#order_search_by_sn': '#orderSN',
            '#order_search_by_email': '#email'
        };

        function syncActive(target) {
            cards.forEach(function (card) {
                card.classList.toggle('is-active', card.getAttribute('data-search-target') === target);
            });
        }

        cards.forEach(function (card) {
            card.addEventListener('click', function () {
                var target = card.getAttribute('data-search-target');
                var trigger = document.querySelector('.search-tabs a[href="' + target + '"]');
                if (!trigger) {
                    return;
                }

                bootstrap.Tab.getOrCreateInstance(trigger).show();
                syncActive(target);

                var focusSelector = focusMap[target];
                if (focusSelector) {
                    window.setTimeout(function () {
                        var input = document.querySelector(focusSelector);
                        if (input) {
                            input.focus();
                        }
                    }, 120);
                }
            });
        });

        document.querySelectorAll('.search-tabs a[data-bs-toggle="tab"]').forEach(function (tabTrigger) {
            tabTrigger.addEventListener('shown.bs.tab', function (event) {
                syncActive(event.target.getAttribute('href'));
            });
        });
    })();
</script>
@stop
