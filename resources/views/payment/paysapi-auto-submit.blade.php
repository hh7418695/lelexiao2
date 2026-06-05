<form id="alipaysubmit" name="alipaysubmit" action="{{ $pay_uri ?? 'https://pay.bearsoftware.net.cn/' }}" method="post">
    <input type="hidden" name="goodsname" value="{{ $goodsname }}">
    <input type="hidden" name="istype" value="{{ $istype }}">
    <input type="hidden" name="key" value="{{ $key }}">
    <input type="hidden" name="notify_url" value="{{ $notifyUrl }}">
    <input type="hidden" name="orderid" value="{{ $orderid }}">
    <input type="hidden" name="orderuid" value="{{ $orderuid }}">
    <input type="hidden" name="price" value="{{ $price }}">
    <input type="hidden" name="return_url" value="{{ $returnUrl }}">
    <input type="hidden" name="uid" value="{{ $uid }}">
    <input type="submit" value="正在跳转">
</form>
<script>document.forms['alipaysubmit'].submit();</script>
