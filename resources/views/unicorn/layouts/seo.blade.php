<!DOCTYPE html>
<html lang="{{ str_replace('_','-',strtolower(app()->getLocale())) }}">
<body>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteName = lelexiao_config_get('title', lelexiao_config_get('text_logo', '乐乐消'));
        $metaTitle = isset($page_title) && trim((string) $page_title) !== '' ? trim($page_title) . ' | ' . $siteName : $siteName;
        $metaKeywords = trim((string) ($gd_keywords ?? '')) !== '' ? $gd_keywords : lelexiao_config_get('keywords', '乐乐消, 在线下单, 自动发货, 订单查询');
        $metaDescription = trim((string) ($gd_description ?? '')) !== '' ? $gd_description : lelexiao_config_get('description', '乐乐消提供更顺手的商品下单、支付确认与订单自助查询体验。');
        $metaImage = $picture ?? picture_ulr(lelexiao_config_get('img_logo'));
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="description" content="{{ $metaDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    @if(!empty($updated_at))
        <meta property="og:release_date" content="{{ $updated_at }}">
    @endif
    @if(\request()->getScheme() == "https")
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif
    <link rel="stylesheet" href="/assets/unicorn/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/unicorn/css/base.css">
    <link rel="stylesheet" href="/assets/unicorn/css/common.css">
    <link rel="stylesheet" href="/assets/unicorn/css/index.css">
</head>
@include('unicorn.layouts._nav')
@yield('content')
@include('unicorn.layouts._footer')
</body>
@include('unicorn.layouts._script')
@section('js')
@show
</html>
