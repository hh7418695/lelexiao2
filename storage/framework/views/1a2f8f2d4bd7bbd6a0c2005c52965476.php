<!-- header start -->
<header class="header sticky-top">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="header-left clearfix">
                    <div class="logo text-center d-none d-md-block">
                        <a href="/">
                            <img src="<?php echo e(picture_ulr(lelexiao_config_get('img_logo'))); ?>" alt="<?php echo e(lelexiao_config_get('text_logo', '乐消宝')); ?>">
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-9">
                <div class="header-right clearfix">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <div class="container-fluid">
                            <a class="navbar-brand brand-lockup" href="/">
                                <span class="brand-title"><?php echo e(lelexiao_config_get('text_logo', '乐消宝')); ?></span>
                                <span class="brand-subtitle">选购、支付、查单一条线完成</span>
                            </a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#navbarColor" aria-controls="navbarColor" aria-expanded="false"
                                    aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse" id="navbarColor">
                                <ul class="navbar-nav me-auto">
                                    <li class="nav-item">
                                        <a class="nav-link <?php if(\Illuminate\Support\Facades\Request::path() == '/'): ?> active <?php endif; ?>" href="/"><?php echo e(__('lelexiao.home_page')); ?></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link <?php if(\Illuminate\Support\Facades\Request::url() == url('order-search')): ?> active <?php endif; ?>" href="<?php echo e(url('order-search')); ?>"><?php echo e(__('lelexiao.order_search')); ?></a>
                                    </li>
                                </ul>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\Illuminate\Support\Facades\Request::path() == '/'): ?>
                                    <form class="catalog-search" id="catalogSearchForm">
                                        <span class="catalog-search-label">快速筛选</span>
                                        <input class="form-control form-control-sm me-sm-2" id="searchText" type="text" placeholder="<?php echo e(__('lelexiao.search_goods_name')); ?>">
                                        <button class="btn btn-secondary my-2 my-sm-0" type="button" id="searchBtn" aria-label="搜索商品">
                                            <i class="ali-icon">&#xe65c;</i>
                                        </button>
                                        <button class="btn btn-light my-2 my-sm-0" type="button" id="searchClear">清空</button>
                                    </form>
                                <?php else: ?>
                                    <div class="nav-shortcut">
                                        <span class="nav-shortcut-copy">下单完成后可随时回查进度和结果</span>
                                        <a href="<?php echo e(url('order-search')); ?>" class="btn btn-outline-primary btn-sm">查订单</a>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header end -->
<?php /**PATH /Users/vercetti/homelab/projects/Prj_own/lelexiao2/resources/views/unicorn/layouts/_nav.blade.php ENDPATH**/ ?>