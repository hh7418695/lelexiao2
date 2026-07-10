@extends('unicorn.layouts.default')
@section('content')
    <section class="main-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="pay-card m-3 p-4">
                        <div class="pay-card-head text-center mb-4">
                            <h5 class="mb-1">Stripe 银行卡支付</h5>
                            <p class="text-muted mb-0">订单号：{{ $orderid }}</p>
                            <p class="pay-amount">${{ $price }}</p>
                        </div>
                        <form id="stripe-payment-form">
                            <div id="card-element" class="stripe-card-element"></div>
                            <div id="card-errors" class="pay-inline-error" role="alert"></div>
                            <button id="stripe-submit" type="submit" class="btn btn-primary w-100 mt-3">
                                确认支付 ${{ $price }}
                            </button>
                        </form>
                        <p class="text-muted text-center mt-3 mb-0" style="font-size: 13px;">
                            支付由 Stripe 安全处理，本站不会存储您的卡片信息
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        (function () {
            var stripe = Stripe(@json($pk));
            var elements = stripe.elements();
            var card = elements.create('card', { hidePostalCode: true });
            card.mount('#card-element');

            var form = document.getElementById('stripe-payment-form');
            var button = document.getElementById('stripe-submit');
            var errorBox = document.getElementById('card-errors');

            card.on('change', function (event) {
                errorBox.textContent = event.error ? event.error.message : '';
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                button.disabled = true;
                stripe.createToken(card).then(function (result) {
                    if (result.error) {
                        errorBox.textContent = result.error.message;
                        button.disabled = false;
                        return;
                    }
                    var payload = new FormData();
                    payload.append('stripeToken', result.token.id);
                    payload.append('amount', @json($amount));
                    payload.append('orderid', @json($orderid));
                    fetch('{{ url('pay/stripe/charge') }}', { method: 'POST', body: payload })
                        .then(function (resp) { return resp.json(); })
                        .then(function (data) {
                            if (data.status === 'success') {
                                window.location.href = @json($returnUrl);
                            } else {
                                errorBox.textContent = data.msg || '支付失败，请稍后重试';
                                button.disabled = false;
                            }
                        })
                        .catch(function () {
                            errorBox.textContent = '网络异常，请稍后重试';
                            button.disabled = false;
                        });
                });
            });
        })();
    </script>
@endsection
