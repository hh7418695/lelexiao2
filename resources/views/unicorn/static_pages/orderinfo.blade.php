@extends('unicorn.layouts.default')
@section('content')
    <section class="main-container">
        <div class="container">
            <div class="checkout-shell">
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-10">
                        <div class="journey-card mt-3">
                            <div class="journey-step">
                                <span class="journey-index">1</span>
                                <div>
                                    <strong>确认订单</strong>
                                    <p>商品和支付方式已锁定</p>
                                </div>
                            </div>
                            <div class="journey-step">
                                <span class="journey-index">2</span>
                                <div>
                                    <strong>支付处理中</strong>
                                    <p>根据状态决定是否等待或重试</p>
                                </div>
                            </div>
                            <div class="journey-step is-active">
                                <span class="journey-index">3</span>
                                <div>
                                    <strong>订单详情</strong>
                                    <p>查看交付内容、处理结果和后续线索</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @forelse($orders as $order)
                    <div class="col-12 col-xl-10">
                        @php
                            $statusLabel = '';
                            $statusClass = 'is-info';

                            switch ($order['status']) {
                                case \App\Models\Order::STATUS_EXPIRED:
                                    $statusLabel = __('order.fields.status_expired');
                                    $statusClass = 'is-danger';
                                    break;
                                case \App\Models\Order::STATUS_WAIT_PAY:
                                    $statusLabel = __('order.fields.status_wait_pay');
                                    $statusClass = 'is-muted';
                                    break;
                                case \App\Models\Order::STATUS_PENDING:
                                    $statusLabel = __('order.fields.status_pending');
                                    $statusClass = 'is-info';
                                    break;
                                case \App\Models\Order::STATUS_PROCESSING:
                                    $statusLabel = __('order.fields.status_processing');
                                    $statusClass = 'is-info';
                                    break;
                                case \App\Models\Order::STATUS_COMPLETED:
                                    $statusLabel = __('order.fields.status_completed');
                                    $statusClass = 'is-success';
                                    break;
                                case \App\Models\Order::STATUS_FAILURE:
                                    $statusLabel = __('order.fields.status_failure');
                                    $statusClass = 'is-danger';
                                    break;
                                case \App\Models\Order::STATUS_ABNORMAL:
                                    $statusLabel = __('order.fields.status_abnormal');
                                    $statusClass = 'is-danger';
                                    break;
                            }
                        @endphp
                        <div class="card mt-3 order-detail-card">
                            <div class="row g-0">
                                <div class="col-12 col-lg-7">
                                    <div class="card-body p-4 p-lg-5">
                                        <div class="order-header">
                                            <div>
                                                <div class="buy-caption">订单详情</div>
                                                <h2 class="checkout-title h3 mb-1">{{ $order['title'] }}</h2>
                                                <p class="checkout-subtitle mb-0">{{ __('order.fields.order_sn') }}：{{ $order['order_sn'] }}</p>
                                            </div>
                                            <div class="order-status-chip {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </div>
                                        </div>

                                        <div class="pay-meta-strip mt-4">
                                            <div class="pay-meta-item">
                                                <span>订单状态</span>
                                                <strong>{{ $statusLabel }}</strong>
                                            </div>
                                            <div class="pay-meta-item">
                                                <span>支付方式</span>
                                                <strong>{{ $order['pay']['pay_name'] ?? '未记录' }}</strong>
                                            </div>
                                            <div class="pay-meta-item">
                                                <span>下单邮箱</span>
                                                <strong>{{ $order['email'] }}</strong>
                                            </div>
                                        </div>

                                        <div class="detail-list mt-4">
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.buy_amount') }}</span>
                                                <strong>{{ $order['buy_amount'] }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.actual_price') }}</span>
                                                <strong>{{ $order['actual_price'] }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.order_created') }}</span>
                                                <strong>{{ $order['created_at'] }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.email') }}</span>
                                                <strong>{{ $order['email'] }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('order.fields.type') }}</span>
                                                <strong>{{ $order['type'] == \App\Models\Order::AUTOMATIC_DELIVERY ? __('goods.fields.automatic_delivery') : __('goods.fields.manual_processing') }}</strong>
                                            </div>
                                            <div class="detail-item">
                                                <span>{{ __('lelexiao.payment_method') }}</span>
                                                <strong>{{ $order['pay']['pay_name'] ?? '未记录' }}</strong>
                                            </div>
                                        </div>

                                        <div class="order-tips">
                                            @if($order['status'] == \App\Models\Order::STATUS_WAIT_PAY)
                                                <div class="detail-note">订单尚未支付，请尽快完成付款，超时后将自动失效。</div>
                                            @elseif($order['status'] == \App\Models\Order::STATUS_COMPLETED)
                                                <div class="detail-note detail-note-success">订单已完成，可直接复制下方结果；如未及时保存，后续仍可通过订单查询页回看。</div>
                                            @elseif(in_array($order['status'], [\App\Models\Order::STATUS_FAILURE, \App\Models\Order::STATUS_ABNORMAL]))
                                                <div class="detail-note detail-note-danger">当前订单状态异常，建议保留订单号并联系后台处理。</div>
                                            @else
                                                <div class="detail-note">系统正在处理该订单，请稍后刷新查看结果。</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-5">
                                    <div class="card-body p-4 p-lg-5 order-result-panel">
                                        <div class="checkout-panel-title">{{ __('order.fields.info') }}</div>
                                        <div class="detail-note mt-3">交付结果已汇总在下方文本框内，建议复制后保存一份。</div>
                                        <div class="card-info mt-3">
                                            <textarea class="form-control order-info-box" rows="9" readonly>{{ $order['info'] }}</textarea>
                                        </div>
                                        <button class="btn btn-primary mt-3 copy-card-btn submit-order-btn" data-clipboard-text="{{ $order['info'] }}">复制交付结果</button>
                                        <div class="copy-feedback" role="status" aria-live="polite"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 col-xl-10">
                        <div class="card mt-3 empty-card">
                            <h3 class="h5">暂无订单记录</h3>
                            <p class="mb-0">可以返回首页重新选购，或使用其他查询方式再次检索。</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@stop
@section('js')
<script src="/assets/unicorn/js/clipboard.min.js"></script>
<script>
    var clipboard = new ClipboardJS(".copy-card-btn");

    function showCopyFeedback(button, message, type) {
        var panel = button ? button.closest('.order-result-panel') : null;
        var feedback = panel ? panel.querySelector('.copy-feedback') : null;

        if (!feedback) {
            return;
        }

        feedback.textContent = message;
        feedback.className = 'copy-feedback is-visible' + (type ? ' is-' + type : '');

        window.clearTimeout(feedback._timer);
        feedback._timer = window.setTimeout(function () {
            feedback.className = 'copy-feedback';
        }, 2200);
    }

    clipboard.on('success', function (e) {
        showCopyFeedback(e.trigger, "{{ __('lelexiao.prompt.copy_text_success') }}", 'success');
    });
    clipboard.on('error', function (e) {
        showCopyFeedback(e.trigger, "{{ __('lelexiao.prompt.copy_text_failed') }}", 'danger');
    });
</script>
@stop
