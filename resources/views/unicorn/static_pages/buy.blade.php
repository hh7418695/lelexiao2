@extends('unicorn.layouts.seo')
@section('content')
    <section class="main-container">
        <div class="container">
            <div class="good-card">
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-10">
                        <div class="card mt-3 buy-hero-card">
                            <div class="row g-0">
                                <div class="col-lg-4">
                                    <div class="buy-cover-panel">
                                        <img src="{{ picture_url($picture) }}" class="card-img-top buy-cover-image" alt="{{ $gd_name }}">
                                        @if($type == \App\Models\Goods::AUTOMATIC_DELIVERY)
                                            <span class="badge bg-success goods-badge buy-badge">
                                                <i class="ali-icon">&#xe7db;</i>
                                                {{ __('goods.fields.automatic_delivery') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning goods-badge buy-badge">
                                                <i class="ali-icon">&#xe74b;</i>
                                                {{ __('goods.fields.manual_processing') }}
                                            </span>
                                        @endif

                                        <div class="buy-trust">
                                            <div class="trust-item">安全支付</div>
                                            <div class="trust-item">订单可查</div>
                                            <div class="trust-item">{{ $type == \App\Models\Goods::AUTOMATIC_DELIVERY ? '即时交付' : '人工处理' }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="card-body p-4">
                                        <div class="buy-overview">
                                            <div>
                                                <div class="buy-caption">商品详情</div>
                                                <h1 class="buy-title">{{ $gd_name }}</h1>
                                                <div class="buy-summary">
                                                    <span class="summary-pill">{{ __('goods.fields.in_stock') }}：{{ $in_stock }}</span>
                                                    @if($buy_limit_num > 0)
                                                        <span class="summary-pill summary-pill-danger">{{ __('lelexiao.purchase_limit') }} {{ $buy_limit_num }}</span>
                                                    @endif
                                                    <span class="summary-pill">{{ $type == \App\Models\Goods::AUTOMATIC_DELIVERY ? '自动发货' : '人工处理' }}</span>
                                                </div>
                                            </div>
                                            <div class="buy-price-panel">
                                                <span class="buy-price-label">{{ __('lelexiao.price') }}</span>
                                                <span class="buy-price-value">{{ __('lelexiao.money_symbol') }} {{ $actual_price }}</span>
                                            </div>
                                        </div>

                                        <div class="buy-quickfacts">
                                            <div class="quickfact-card">
                                                <span class="quickfact-label">交付方式</span>
                                                <strong>{{ $type == \App\Models\Goods::AUTOMATIC_DELIVERY ? '支付后自动发货' : '支付后人工处理' }}</strong>
                                            </div>
                                            <div class="quickfact-card">
                                                <span class="quickfact-label">订单追踪</span>
                                                <strong>支持订单号、邮箱和浏览器记录查询</strong>
                                            </div>
                                            <div class="quickfact-card">
                                                <span class="quickfact-label">当前库存</span>
                                                <strong>{{ $in_stock }} 件可下单</strong>
                                            </div>
                                        </div>

                                        @if(!empty($wholesale_price_cnf) && is_array($wholesale_price_cnf))
                                            <div class="sale buy-sale">
                                                @foreach($wholesale_price_cnf as $ws)
                                                    <span class="badge bg-dark mt-1 mb-1 sale-badge">
                                                        <i class="ali-icon">&#xe77d;</i>
                                                        {{ __('lelexiao.by_amount') }}{{ $ws['number'] }}{{ __('lelexiao.or_the_above') }}，{{ __('lelexiao.each') }} {{ $ws['price']  }}{{ __('lelexiao.money_symbol') }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="buy-checklist">
                                            <div class="check-item">填写收货邮箱后可自动接收订单结果</div>
                                            <div class="check-item">库存和限购会在提交前校验</div>
                                            <div class="check-item">支付完成后可在“订单查询”页面查看详情</div>
                                        </div>

                                        <div class="buy-form mt-3">
                                            <form action="{{ url('create-order') }}" method="post" id="orderForm">
                                                {{ csrf_field() }}
                                                <div class="form-group row g-3">
                                                    <div class="col-12 col-md-6">
                                                        <input type="hidden" name="gid" value="{{ $id }}">
                                                        <label for="email" class="col-form-label">{{ __('lelexiao.email') }}:</label>
                                                        <input type="email" class="form-control form-control-sm" name="email" id="email" required placeholder="用于接收订单与发货结果">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label for="shop-number" class="col-form-label">{{ __('lelexiao.by_amount') }}:</label>
                                                        <div class="quantity-control">
                                                            <button type="button" class="quantity-btn" data-quantity-step="-1" aria-label="减少数量">-</button>
                                                            <input type="number" class="form-control form-control-sm" id="shop-number" name="by_amount" min="1" value="1">
                                                            <button type="button" class="quantity-btn" data-quantity-step="1" aria-label="增加数量">+</button>
                                                        </div>
                                                        <div class="field-hint">默认 1 件，可按库存和限购范围调整。</div>
                                                    </div>
                                                    @if(isset($open_coupon))
                                                        <div class="col-12 col-md-6">
                                                            <label for="coupon" class="col-form-label">{{ __('lelexiao.coupon_code') }}:</label>
                                                            <input type="text" class="control form-control form-control-sm" id="coupon" name="coupon_code" placeholder="有优惠码再填写" value="">
                                                        </div>
                                                    @endif
                                                    @if(lelexiao_config_get('is_open_search_pwd') == \App\Models\Goods::STATUS_OPEN)
                                                        <div class="col-12 col-md-6">
                                                            <label for="search_pwd" class="col-form-label">{{ __('lelexiao.search_password') }}:</label>
                                                            <input type="text" class="control form-control form-control-sm" id="search_pwd" name="search_pwd" required placeholder="建议使用容易记住但不重复的查询密码" value="">
                                                        </div>
                                                    @endif

                                                    @if(lelexiao_config_get('is_open_img_code') == \App\Models\Goods::STATUS_OPEN)
                                                        <div class="col-12 col-md-6">
                                                            <label for="verifyCode" class="col-form-label">{{ __('lelexiao.img_verify_code') }}:</label>
                                                            <div class="input-group captcha-wrap">
                                                                <input type="text" name="img_verify_code" class="form-control form-control-sm" id="verifyCode" required placeholder="输入右侧验证码">
                                                                <img src="{{ captcha_src('buy') . time() }}" height="33" alt="{{ __('lelexiao.img_verify_code') }}" onclick="refresh()" id="imageCode">
                                                                <script>
                                                                    function refresh(){
                                                                        $('#imageCode').attr('src','{{ captcha_src('buy') }}'+Math.random());
                                                                    }
                                                                </script>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="form-group row g-3">
                                                    @if($type == \App\Models\Goods::MANUAL_PROCESSING && is_array($other_ipu))
                                                        @foreach($other_ipu as $ipu)
                                                            <div class="col-12 col-md-6">
                                                                <label for="{{ $ipu['field'] }}" class="col-form-label">{{ $ipu['desc'] }}:</label>
                                                                <input type="text" class="control form-control form-control-sm" id="{{ $ipu['field'] }}" name="{{ $ipu['field'] }}" @if($ipu['rule'] !== false) required @endif placeholder="请输入{{ $ipu['desc'] }}">
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                    <div class="col-12">
                                                        <fieldset>
                                                            <label for="coupon" class="col-form-label">{{ __('lelexiao.payment_method') }}：</label>
                                                            <div class="payway-grid">
                                                                @foreach($payways as $index => $way)
                                                                    <label class="payway-card @if($index == 0) is-active @endif" data-pay-label="{{ $way['pay_name'] }}">
                                                                        <input type="radio" class="form-check-input" name="payway" value="{{ $way['id'] }}" @if($index == 0) checked="checked" @endif>
                                                                        <span class="payway-title">{{ $way['pay_name'] }}</span>
                                                                        <span class="payway-copy">{{ str_contains(strtolower($way['pay_name']), '扫码') ? '扫码完成支付' : '跳转后完成支付' }}</span>
                                                                    </label>
                                                                @endforeach
                                                            </div>
                                                            <div class="field-hint">当前选择：<strong id="selectedPayway">{{ $payways[0]['pay_name'] ?? '未选择' }}</strong></div>
                                                        </fieldset>
                                                    </div>
                                                    <div class="col-12 mt-2">
                                                        <button type="submit" id="submit" class="btn btn-primary btn-lg submit-order-btn">
                                                            <i class="ali-icon">&#xe7d8;</i>
                                                            {{ __('lelexiao.order_now') }}
                                                        </button>
                                                        <div class="submit-hint">提交前会再次校验库存、限购与验证码。</div>
                                                        <div class="inline-feedback" id="buyInlineFeedback" role="status" aria-live="polite"></div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                        <div class="buy-order-preview">
                                            <div class="checkout-panel-title">下单前确认</div>
                                            <div class="preview-grid">
                                                <div class="preview-item">
                                                    <span>商品</span>
                                                    <strong>{{ $gd_name }}</strong>
                                                </div>
                                                <div class="preview-item">
                                                    <span>单价</span>
                                                    <strong>{{ __('lelexiao.money_symbol') }} {{ $actual_price }}</strong>
                                                </div>
                                                <div class="preview-item">
                                                    <span>默认数量</span>
                                                    <strong id="previewAmount">1 件</strong>
                                                </div>
                                                <div class="preview-item">
                                                    <span>支付方式</span>
                                                    <strong id="previewPayway">{{ $payways[0]['pay_name'] ?? '未选择' }}</strong>
                                                </div>
                                                <div class="preview-item">
                                                    <span>预计支付</span>
                                                    <strong id="previewPrice">{{ __('lelexiao.money_symbol') }} {{ number_format((float) $actual_price, 2, '.', '') }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-12 col-xl-10">
                        <div class="card mt-3 mb-3">
                            <div class="card-header">
                                <h5>{{ __('goods.fields.description') }}</h5>
                            </div>
                            <div class="card-body goods-description">
                                {!! $description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">{{ __('goods.fields.buy_prompt') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {!! $buy_prompt !!}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('lelexiao.close') }}</button>
                </div>
            </div>
        </div>
    </div>
@stop
@section('js')
<script src="/assets/unicorn/js/bootstrap-input-spinner.js"></script>
<script>
    var myModal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
    var amountInput = document.querySelector("input[name='by_amount']");
    var inlineFeedback = document.getElementById('buyInlineFeedback');
    var stockLimit = {{ (int) $in_stock }};
    var buyLimit = {{ (int) $buy_limit_num }};
    @if(!empty($buy_prompt))
    $(function(){
        myModal.show();
    });
    @endif

    $("input[type='number']").inputSpinner();

    function setInlineFeedback(message, type) {
        if (!inlineFeedback) {
            return;
        }

        inlineFeedback.textContent = message || '';
        inlineFeedback.className = 'inline-feedback' + (message ? ' is-visible is-' + type : '');
    }

    function normalizedAmount() {
        var raw = parseInt((amountInput && amountInput.value) || '1', 10);
        var value = isNaN(raw) || raw < 1 ? 1 : raw;

        if (stockLimit > 0 && value > stockLimit) {
            value = stockLimit;
        }

        if (buyLimit > 0 && value > buyLimit) {
            value = buyLimit;
        }

        if (amountInput) {
            amountInput.value = value;
        }

        return value;
    }

    function updatePreview() {
        var amount = normalizedAmount();
        var price = parseFloat("{{ (float) $actual_price }}") || 0;
        var checked = document.querySelector("input[name='payway']:checked");
        var paywayCard = checked ? checked.closest('.payway-card') : null;
        var paywayLabel = paywayCard ? paywayCard.getAttribute('data-pay-label') : '未选择';

        $('#previewAmount').text(amount + ' 件');
        $('#previewPrice').text("{{ __('lelexiao.money_symbol') }} " + (price * amount).toFixed(2));
        $('#previewPayway').text(paywayLabel);
        $('#selectedPayway').text(paywayLabel);
    }

    function syncPaywayCards() {
        document.querySelectorAll('.payway-card').forEach(function (card) {
            var input = card.querySelector("input[name='payway']");
            card.classList.toggle('is-active', !!(input && input.checked));
        });
    }

    $("input[name='by_amount']").on('input change', function () {
        setInlineFeedback('', 'success');
        updatePreview();
    });

    document.querySelectorAll('[data-quantity-step]').forEach(function (button) {
        button.addEventListener('click', function () {
            var next = normalizedAmount() + parseInt(button.getAttribute('data-quantity-step'), 10);
            if (amountInput) {
                amountInput.value = next;
            }
            updatePreview();
            amountInput.focus();
        });
    });

    document.querySelectorAll("input[name='payway']").forEach(function (input) {
        input.addEventListener('change', function () {
            syncPaywayCards();
            updatePreview();
        });
    });

    updatePreview();
    syncPaywayCards();

    $('#submit').click(function(){
        var amount = normalizedAmount();

        if(amount > stockLimit){
            setInlineFeedback("{{ __('lelexiao.prompt.inventory_shortage') }}", 'danger');
            return false;
        }
        if(buyLimit > 0 && amount > buyLimit){
            setInlineFeedback("{{ __('lelexiao.prompt.purchase_limit_exceeded') }}", 'danger');
            return false;
        }

        setInlineFeedback('订单校验通过，正在提交...', 'success');
    });
</script>

@stop
