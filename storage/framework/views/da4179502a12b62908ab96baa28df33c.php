<?php $__env->startSection('content'); ?>
    <?php
        $groupCount = count($data ?? []);
        $goodsCollection = collect($data ?? [])->flatMap(function ($group) {
            return $group['goods'] ?? [];
        });
        $goodsCount = $goodsCollection->count();
        $autoGoodsCount = $goodsCollection->where('type', \App\Models\Goods::AUTOMATIC_DELIVERY)->count();
    ?>

    <section class="hero-panel">
        <div class="container">
            <div class="hero-surface">
                <div class="row align-items-center g-4">
                    <div class="col-12 col-lg-7">
                        <div class="hero-copy">
                            <span class="hero-kicker">LELEXIAO</span>
                            <h1><?php echo e(lelexiao_config_get('title', lelexiao_config_get('text_logo', '乐消宝'))); ?></h1>
                            <p><?php echo e(lelexiao_config_get('description', '精选商品统一展示，支持快速下单、自动交付与订单自助查询。')); ?></p>
                            <div class="hero-actions">
                                <a href="#catalog" class="btn btn-primary btn-lg">立即选购</a>
                                <a href="<?php echo e(url('order-search')); ?>" class="btn btn-outline-secondary btn-lg">查询订单</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="hero-metrics">
                            <div class="metric-card">
                                <span class="metric-value"><?php echo e($goodsCount); ?></span>
                                <span class="metric-label">在售商品</span>
                            </div>
                            <div class="metric-card">
                                <span class="metric-value"><?php echo e($groupCount); ?></span>
                                <span class="metric-label">商品分组</span>
                            </div>
                            <div class="metric-card">
                                <span class="metric-value"><?php echo e($autoGoodsCount); ?></span>
                                <span class="metric-label">自动发货商品</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-trustbar">
                    <div class="hero-trust-item">
                        <strong>下单更快</strong>
                        <span>从选购到查单保持同一条清晰路径</span>
                    </div>
                    <div class="hero-trust-item">
                        <strong>状态透明</strong>
                        <span>支付、处理中、完成结果都能直接回看</span>
                    </div>
                    <div class="hero-trust-item">
                        <strong>移动端友好</strong>
                        <span>手机打开也能完成下单和订单找回</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim((string) lelexiao_config_get('notice', '')) !== ''): ?>
        <div class="notice">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="card notice-card mt-3">
                            <div class="card-body">
                                <div class="notice-title"><?php echo e(__('lelexiao.site_announcement')); ?></div>
                                <div class="notice-body"><?php echo lelexiao_config_get('notice'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="main-container" id="catalog">
        <div class="category">
            <div class="container">
                <div class="row align-items-end">
                    <div class="col-md-7">
                        <h3 class="catalog-title"><?php echo e(__('lelexiao.equipment.what_do_you_need_today')); ?></h3>
                        <p class="catalog-subtitle"><?php echo e(lelexiao_config_get('description', '按分类浏览，快速找到你需要的商品。')); ?></p>
                    </div>
                    <div class="col-md-5">
                        <div class="catalog-feedback text-md-end">
                            <span id="catalogStatus">共 <?php echo e($goodsCount); ?> 件商品</span>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($goodsCount > 0): ?>
                        <div class="col-md-12">
                            <div class="category-menus">
                                <ul class="nav nav-pills justify-content-center justify-content-md-start">
                                    <li class="nav-item">
                                        <a href="#group-all" data-bs-toggle="tab" class="btn btn-outline-secondary active"><?php echo e(__('lelexiao.group_all')); ?></a>
                                    </li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="nav-item">
                                            <a href="#group-<?php echo e($group['id']); ?>" data-bs-toggle="tab" class="btn btn-outline-secondary"><?php echo e($group['gp_name']); ?></a>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="goods">
            <div class="container">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($goodsCount === 0): ?>
                    <div class="empty-card">
                        <h4>商品目录正在整理中</h4>
                        <p>当前还没有可展示的商品。你可以先进入订单查询页，或稍后再回来查看。</p>
                        <a href="<?php echo e(url('order-search')); ?>" class="btn btn-outline-primary">前往查单</a>
                    </div>
                <?php else: ?>
                <div class="goods-list mb-5">
                    <div id="goodsTabContent" class="tab-content">
                        <div class="tab-pane fade active show" id="group-all">
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-4 goods-grid">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $group['goods']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $goods): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col goods-item" data-name="<?php echo e(strtolower($goods['gd_name'])); ?>" data-group="<?php echo e(strtolower($group['gp_name'])); ?>">
                                            <?php
                                                $isAuto = $goods['type'] == \App\Models\Goods::AUTOMATIC_DELIVERY;
                                                $stockValue = (int) $goods['in_stock'];
                                            ?>
                                            <div class="card goods-card h-100 position-relative">
                                                <div class="goods-card-top">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAuto): ?>
                                                        <span class="badge bg-success goods-badge">
                                                            <i class="ali-icon">&#xe7db;</i>
                                                            <?php echo e(__('goods.fields.automatic_delivery')); ?>

                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning goods-badge">
                                                            <i class="ali-icon">&#xe74b;</i>
                                                            <?php echo e(__('goods.fields.manual_processing')); ?>

                                                        </span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <span class="goods-group-tag"><?php echo e($group['gp_name']); ?></span>
                                                </div>
                                                <img src="<?php echo e(picture_ulr($goods['picture'])); ?>" class="card-img-top goods-cover" alt="<?php echo e($goods['gd_name']); ?>">
                                                <div class="card-body">
                                                    <h5 class="card-title goods-title"><?php echo e($goods['gd_name']); ?></h5>
                                                    <div class="goods-quickline">
                                                        <span><?php echo e($isAuto ? '支付后自动交付' : '支付后人工处理'); ?></span>
                                                        <span><?php echo e($stockValue > 0 ? '可直接下单' : '库存紧张'); ?></span>
                                                    </div>
                                                    <div class="goods-meta">
                                                        <span class="goods-price"><?php echo e(__('lelexiao.money_symbol')); ?><?php echo e($goods['actual_price']); ?></span>
                                                        <span class="goods-stock <?php if($stockValue <= 5): ?> is-low <?php endif; ?>"><?php echo e(__('goods.fields.in_stock')); ?>：<?php echo e($stockValue); ?></span>
                                                    </div>
                                                    <div class="goods-flags">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($goods['wholesale_price_cnf']): ?>
                                                            <span class="goods-flag goods-flag-discount"><?php echo e(__('lelexiao.home_discount')); ?></span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        <span class="goods-flag"><?php echo e($isAuto ? '快发' : '人工'); ?></span>
                                                    </div>
                                                    <a href="<?php echo e(url("/buy/{$goods['id']}")); ?>" class="btn btn-primary goods-cta">
                                                        <i class="ali-icon">&#xe7d8;</i>
                                                        立即查看并下单
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="tab-pane fade" id="group-<?php echo e($group['id']); ?>">
                                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-4 goods-grid">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $group['goods']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $goods): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col goods-item" data-name="<?php echo e(strtolower($goods['gd_name'])); ?>" data-group="<?php echo e(strtolower($group['gp_name'])); ?>">
                                            <?php
                                                $isAuto = $goods['type'] == \App\Models\Goods::AUTOMATIC_DELIVERY;
                                                $stockValue = (int) $goods['in_stock'];
                                            ?>
                                            <div class="card goods-card h-100 position-relative">
                                                <div class="goods-card-top">
                                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isAuto): ?>
                                                        <span class="badge bg-success goods-badge">
                                                            <i class="ali-icon">&#xe7db;</i>
                                                            <?php echo e(__('goods.fields.automatic_delivery')); ?>

                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning goods-badge">
                                                            <i class="ali-icon">&#xe74b;</i>
                                                            <?php echo e(__('goods.fields.manual_processing')); ?>

                                                        </span>
                                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                    <span class="goods-group-tag"><?php echo e($group['gp_name']); ?></span>
                                                </div>
                                                <img src="<?php echo e(picture_ulr($goods['picture'])); ?>" class="card-img-top goods-cover" alt="<?php echo e($goods['gd_name']); ?>">
                                                <div class="card-body">
                                                    <h5 class="card-title goods-title"><?php echo e($goods['gd_name']); ?></h5>
                                                    <div class="goods-quickline">
                                                        <span><?php echo e($isAuto ? '支付后自动交付' : '支付后人工处理'); ?></span>
                                                        <span><?php echo e($stockValue > 0 ? '可直接下单' : '库存紧张'); ?></span>
                                                    </div>
                                                    <div class="goods-meta">
                                                        <span class="goods-price"><?php echo e(__('lelexiao.money_symbol')); ?><?php echo e($goods['actual_price']); ?></span>
                                                        <span class="goods-stock <?php if($stockValue <= 5): ?> is-low <?php endif; ?>"><?php echo e(__('goods.fields.in_stock')); ?>：<?php echo e($stockValue); ?></span>
                                                    </div>
                                                    <div class="goods-flags">
                                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($goods['wholesale_price_cnf']): ?>
                                                            <span class="goods-flag goods-flag-discount"><?php echo e(__('lelexiao.home_discount')); ?></span>
                                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                        <span class="goods-flag"><?php echo e($isAuto ? '快发' : '人工'); ?></span>
                                                    </div>
                                                    <a href="<?php echo e(url("/buy/{$goods['id']}")); ?>" class="btn btn-primary goods-cta">
                                                        <i class="ali-icon">&#xe7d8;</i>
                                                        立即查看并下单
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div id="catalogEmptyState" class="catalog-empty d-none">
                    <div class="empty-card">
                        <h4>没有找到匹配商品</h4>
                        <p>试试更短的关键词，或者切换分类重新浏览。</p>
                    </div>
                </div>

                <section class="experience-strip">
                    <div class="row g-4">
                        <div class="col-12 col-lg-4">
                            <div class="experience-card">
                                <span class="experience-index">01</span>
                                <h4>先选商品</h4>
                                <p>按分类浏览，在售状态、库存和交付方式都直接可见。</p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="experience-card">
                                <span class="experience-index">02</span>
                                <h4>再确认订单</h4>
                                <p>提交前再次校验库存、限购和联系方式，减少误下单。</p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="experience-card">
                                <span class="experience-index">03</span>
                                <h4>最后查结果</h4>
                                <p>支付完成后直达订单详情，支持浏览器记录和邮箱回查。</p>
                            </div>
                        </div>
                    </div>
                </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
    <script>
        (function () {
            var input = document.getElementById('searchText');
            var searchBtn = document.getElementById('searchBtn');
            var clearBtn = document.getElementById('searchClear');
            var status = document.getElementById('catalogStatus');
            var emptyState = document.getElementById('catalogEmptyState');

            if (!input || !status || !emptyState) {
                return;
            }

            var tabs = document.querySelectorAll('#goodsTabContent .tab-pane');

            function activePane() {
                return document.querySelector('#goodsTabContent .tab-pane.active.show') || tabs[0];
            }

            function applyFilter() {
                var keyword = (input.value || '').trim().toLowerCase();
                var pane = activePane();
                var items = pane ? pane.querySelectorAll('.goods-item') : [];
                var visibleCount = 0;

                items.forEach(function (item) {
                    var name = item.getAttribute('data-name') || '';
                    var group = item.getAttribute('data-group') || '';
                    var matched = !keyword || name.indexOf(keyword) !== -1 || group.indexOf(keyword) !== -1;
                    item.classList.toggle('d-none', !matched);
                    if (matched) {
                        visibleCount += 1;
                    }
                });

                status.textContent = keyword ? ('关键词“' + input.value.trim() + '”匹配 ' + visibleCount + ' 件') : ('当前展示 ' + visibleCount + ' 件');
                emptyState.classList.toggle('d-none', visibleCount > 0);
            }

            input.addEventListener('input', applyFilter);
            searchBtn.addEventListener('click', applyFilter);
            input.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    applyFilter();
                }
            });
            clearBtn.addEventListener('click', function () {
                input.value = '';
                applyFilter();
                input.focus();
            });

            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (tab) {
                tab.addEventListener('shown.bs.tab', applyFilter);
            });

            applyFilter();
        })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('unicorn.layouts.default', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/vercetti/homelab/projects/Prj_own/lelexiao2/resources/views/unicorn/static_pages/home.blade.php ENDPATH**/ ?>