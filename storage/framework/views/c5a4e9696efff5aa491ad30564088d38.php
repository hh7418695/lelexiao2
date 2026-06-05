<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $siteName = lelexiao_config_get('title', lelexiao_config_get('text_logo', '乐消宝'));
        $metaTitle = isset($page_title) && trim((string) $page_title) !== '' ? trim($page_title) . ' | ' . $siteName : $siteName;
        $metaKeywords = lelexiao_config_get('keywords', '乐消宝, 在线下单, 自动发货, 订单查询');
        $metaDescription = lelexiao_config_get('description', '乐消宝提供更顺手的商品下单、支付确认与订单自助查询体验。');
    ?>
    <title><?php echo e($metaTitle); ?></title>
    <meta name="Keywords" content="<?php echo e($metaKeywords); ?>">
    <meta name="Description" content="<?php echo e($metaDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($metaTitle); ?>">
    <meta property="og:description" content="<?php echo e($metaDescription); ?>">
    <meta property="og:image" content="<?php echo e(picture_ulr(lelexiao_config_get('img_logo'))); ?>">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\request()->getScheme() == "https"): ?>
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="stylesheet" href="/assets/unicorn/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/unicorn/css/base.css">
    <link rel="stylesheet" href="/assets/unicorn/css/common.css">
    <link rel="stylesheet" href="/assets/unicorn/css/index.css">
</head>
<?php /**PATH /Users/vercetti/homelab/projects/Prj_own/lelexiao2/resources/views/unicorn/layouts/_header.blade.php ENDPATH**/ ?>