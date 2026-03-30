@extends('unicorn.layouts.default')
@section('content')
    <section class="main-container">
        <div class="container">
            <div class="checkout-shell">
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-10">
                        <div class="journey-card m-3">
                            <div class="journey-step">
                                <span class="journey-index">1</span>
                                <div>
                                    <strong>确认订单</strong>
                                    <p>订单已生成，等待支付</p>
                                </div>
                            </div>
                            <div class="journey-step is-active">
                                <span class="journey-index">2</span>
                                <div>
                                    <strong>完成支付</strong>
                                    <p>扫码后等待系统确认到账</p>
                                </div>
                            </div>
                            <div class="journey-step">
                                <span class="journey-index">3</span>
                                <div>
                                    <strong>交付结果</strong>
                                    <p>支付成功后自动跳转详情</p>
                                </div>
                            </div>
                        </div>

                        <div class="card m-3 pay-card">
                            <div class="card-body p-4 p-lg-5">
                                <div class="checkout-header">
                                    <div>
                                        <div class="buy-caption">扫码支付</div>
                                        <h1 class="checkout-title">{{ $payname }}</h1>
                                        <p class="checkout-subtitle">{{ __('lelexiao.pay_order_expiration_date_prompt', ['min' => lelexiao_config_get('order_expire_time', 5)]) }}</p>
                                    </div>
                                    <div class="checkout-price-box">
                                        <span class="checkout-price-label">{{ __('lelexiao.amount_to_be_paid') }}</span>
                                        <strong>{{ $actual_price }}</strong>
                                    </div>
                                </div>

                                <div class="pay-meta-strip mt-4">
                                    <div class="pay-meta-item">
                                        <span>订单号</span>
                                        <strong>{{ $orderid }}</strong>
                                    </div>
                                    <div class="pay-meta-item">
                                        <span>支付方式</span>
                                        <strong>{{ $payname }}</strong>
                                    </div>
                                    <div class="pay-meta-item">
                                        <span>当前状态</span>
                                        <strong id="payStatusInline">等待支付</strong>
                                    </div>
                                </div>

                                <div class="pay-grid mt-4">
                                    <div class="pay-qr-panel">
                                        <div class="pay-qr-box">
                                            <img src="data:image/png;base64,{!! base64_encode(QrCode::format('png')->size(240)->generate($qr_code)) !!}" alt="{{ __('lelexiao.scan_qrcode_to_pay') }}">
                                        </div>
                                        <div class="submit-hint">若二维码失效，请返回重新下单。</div>
                                    </div>

                                    <div class="checkout-panel">
                                        <div class="checkout-panel-title">支付指引</div>
                                        <div class="buy-checklist">
                                            <div class="check-item">使用 {{ $payname }} 扫描左侧二维码完成付款</div>
                                            <div class="check-item">系统会每 5 秒自动检测支付状态</div>
                                            <div class="check-item">支付成功后自动进入订单详情页</div>
                                        </div>

                                        <div class="status-board mt-3">
                                            <span class="status-dot" id="statusDot"></span>
                                            <div>
                                                <strong id="statusTitle">等待支付</strong>
                                                <p id="statusText" class="mb-0">请保持此页面开启，支付完成后会自动刷新状态。</p>
                                            </div>
                                        </div>
                                        <div class="inline-feedback is-visible is-success mt-3" id="payInlineFeedback" role="status" aria-live="polite">
                                            正在轮询支付状态，无需手动刷新页面。
                                        </div>

                                        @if(Agent::isMobile() && isset($jump_payuri))
                                            <a href="{{ $jump_payuri }}" class="btn btn-dark btn-lg submit-order-btn mt-3">
                                                {{ __('lelexiao.open_the_app_to_pay') }}
                                            </a>
                                        @endif

                                        <a href="{{ url('detail-order-sn', ['orderSN' => $orderid]) }}" class="btn btn-outline-dark btn-lg submit-order-btn mt-3">
                                            手动查看订单
                                        </a>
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
        function setPayInlineFeedback(message, type) {
            $('#payInlineFeedback')
                .text(message)
                .removeClass('is-success is-danger')
                .addClass('is-visible is-' + type);
        }

        function updatePayStatus(title, text, isSuccess) {
            $('#statusTitle').text(title);
            $('#statusText').text(text);
            $('#payStatusInline').text(title);
            $('#statusDot').toggleClass('is-success', !!isSuccess);
        }

        var getting = {
            url:'{{ url('check-order-status', ['orderSN' => $orderid]) }}',
            dataType:'json',
            success:function(res) {
                if (res.code == 400001) {
                    window.clearTimeout(timer);
                    updatePayStatus('订单已失效', "{{ __('lelexiao.prompt.order_is_expired') }}", false);
                    setPayInlineFeedback("{{ __('lelexiao.prompt.order_is_expired') }}，3 秒后返回首页。", 'danger');
                    setTimeout("window.location.href ='/'",3000);
                }
                if (res.code == 200) {
                    window.clearTimeout(timer);
                    updatePayStatus('支付成功', "{{ __('lelexiao.prompt.payment_successful') }}", true);
                    setPayInlineFeedback("{{ __('lelexiao.prompt.payment_successful') }}，3 秒后跳转订单详情。", 'success');
                    setTimeout("window.location.href ='{{ url('detail-order-sn', ['orderSN' => $orderid]) }}'",3000);
                }
            }
        };
        var timer = window.setInterval(function(){$.ajax(getting)},5000);
    </script>
@stop
