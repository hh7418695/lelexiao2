@extends('unicorn.layouts.default')
@section('content')
    <section class="main-container">
        <div class="container">
            <div class="checkout-shell">
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-10">
                        <div class="journey-card m-3">
                            <div class="journey-step is-active">
                                <span class="journey-index">1</span>
                                <div>
                                    <strong>确认订单</strong>
                                    <p>核对商品、数量和收货信息</p>
                                </div>
                            </div>
                            <div class="journey-step">
                                <span class="journey-index">2</span>
                                <div>
                                    <strong>完成支付</strong>
                                    <p>跳转支付后等待系统回调</p>
                                </div>
                            </div>
                            <div class="journey-step">
                                <span class="journey-index">3</span>
                                <div>
                                    <strong>查看结果</strong>
                                    <p>支付成功后进入订单详情页</p>
                                </div>
                            </div>
                        </div>

                        <div class="card m-3 checkout-card">
                            <div class="card-body p-4 p-lg-5">
                                <div class="checkout-header">
                                    <div>
                                        <div class="buy-caption">订单确认</div>
                                        <h1 class="checkout-title">{{ $title }}</h1>
                                        <p class="checkout-subtitle">请在支付前再次确认商品、数量和收货方式，避免重复下单。</p>
                                    </div>
                                    <div class="checkout-price-box">
                                        <span class="checkout-price-label">{{ __('order.fields.actual_price') }}</span>
                                        <strong>{{ __('lelexiao.money_symbol') }}{{ $actual_price }}</strong>
                                    </div>
                                </div>

                                <div class="pay-meta-strip mt-4">
                                    <div class="pay-meta-item">
                                        <span>订单号</span>
                                        <strong>{{ $order_sn }}</strong>
                                    </div>
                                    <div class="pay-meta-item">
                                        <span>支付方式</span>
                                        <strong>{{ $pay['pay_name'] }}</strong>
                                    </div>
                                    <div class="pay-meta-item">
                                        <span>收货邮箱</span>
                                        <strong>{{ $email }}</strong>
                                    </div>
                                </div>

                                <div class="checkout-grid mt-4">
                                    <div class="checkout-panel">
                                        <div class="checkout-panel-title">订单信息</div>
                                        <div class="detail-list mt-3">
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.order_sn') }}</span>
                                                <strong>{{ $order_sn }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.goods_price') }}</span>
                                                <strong>{{ __('lelexiao.money_symbol') }}{{ $goods_price }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.buy_amount') }}</span>
                                                <strong>{{ $buy_amount }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.email') }}</span>
                                                <strong>{{ $email }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('lelexiao.payment_method') }}</span>
                                                <strong>{{ $pay['pay_name'] }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.order_created') }}</span>
                                                <strong>{{ $created_at }}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="checkout-panel">
                                        <div class="checkout-panel-title">支付摘要</div>
                                        <div class="checkout-tags">
                                            @if($type == \App\Models\Order::AUTOMATIC_DELIVERY)
                                                <span class="summary-pill">自动发货</span>
                                            @else
                                                <span class="summary-pill summary-pill-danger">人工处理</span>
                                            @endif
                                            <span class="summary-pill">支付后可查单</span>
                                            <span class="summary-pill">订单有效期有限</span>
                                        </div>

                                        <div class="detail-note">
                                            确认无误后直接跳转支付。若支付页未自动返回，仍可通过订单号或邮箱找回本单。
                                        </div>

                                        @if(!empty($coupon))
                                            <div class="detail-note">
                                                优惠码 <strong>{{ $coupon['coupon'] }}</strong> 已抵扣 {{ __('lelexiao.money_symbol') }}{{ $coupon_discount_price }}
                                            </div>
                                        @endif
                                        @if($wholesale_discount_price > 0 )
                                            <div class="detail-note">
                                                批量优惠已生效，累计减免 {{ __('lelexiao.money_symbol') }}{{ $wholesale_discount_price }}
                                            </div>
                                        @endif
                                        @if(!empty($info))
                                            <div class="detail-note detail-note-block">
                                                <span>{{ __('lelexiao.order_information') }}</span>
                                                <p class="mb-0">{{ $info }}</p>
                                            </div>
                                        @endif

                                        <div class="checkout-actions">
                                            <a href="{{ url('pay-gateway', ['handle' => urlencode($pay['pay_handleroute']),'payway' => $pay['pay_check'], 'orderSN' => $order_sn]) }}" class="btn btn-dark btn-lg submit-order-btn">
                                                <i class="ali-icon">&#xe673;</i> {{ __('lelexiao.pay_immediately') }}
                                            </a>
                                            <a href="{{ url('detail-order-sn', ['orderSN' => $order_sn]) }}" class="btn btn-outline-dark btn-lg submit-order-btn">
                                                查看订单详情
                                            </a>
                                        </div>
                                        <div class="submit-hint">如支付页未自动返回，可通过订单号再次查询当前状态。</div>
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
@stop
