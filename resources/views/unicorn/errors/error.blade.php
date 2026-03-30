@extends('unicorn.layouts.default')

@section('content')
    <section class="main-container">
        <div class="container">
            <div class="checkout-shell">
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-9">
                        <div class="card m-3 error-card">
                            <div class="card-body p-4 p-lg-5">
                                <div class="error-header">
                                    <div class="error-badge">ERROR</div>
                                    <h1 class="checkout-title h2 mb-2">{{ $title }}</h1>
                                    <p class="checkout-subtitle">当前页面没有继续执行，通常是订单不存在、商品已下架，或查询条件不完整。</p>
                                </div>

                                <div class="error-grid">
                                    <div class="error-panel">
                                        <div class="checkout-panel-title">具体提示</div>
                                        <div class="detail-note detail-note-danger mt-3">
                                            <strong class="d-block mb-1">{{ $content }}</strong>
                                            <span>建议返回上一步重新提交，或直接前往订单查询页重新检索。</span>
                                        </div>
                                    </div>

                                    <div class="error-panel">
                                        <div class="checkout-panel-title">接下来可以做什么</div>
                                        <div class="buy-checklist">
                                            <div class="check-item">返回商品页重新确认库存、数量和支付方式</div>
                                            <div class="check-item">如果已经下单，直接使用订单查询重新定位记录</div>
                                            <div class="check-item">仍然异常时，保留截图和订单号再联系处理</div>
                                        </div>

                                        <div class="checkout-actions">
                                            @if(!$url)
                                                <a href="javascript:history.back(-1);" class="btn btn-dark btn-lg submit-order-btn">{{ __('lelexiao.callback') }}</a>
                                            @else
                                                <a href="{{ $url }}" class="btn btn-dark btn-lg submit-order-btn">{{ __('lelexiao.callback') }}</a>
                                            @endif
                                            <a href="{{ url('order-search') }}" class="btn btn-outline-dark btn-lg submit-order-btn">前往订单查询</a>
                                            <a href="/" class="btn btn-outline-secondary btn-lg submit-order-btn">返回首页</a>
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
