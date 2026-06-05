<!-- footer start-->
<footer class="footer p-3">
    <div class="container">
        <div class="footer-shell">
            <div class="footer-lead">
                <strong><?php echo e(lelexiao_config_get('text_logo', '乐消宝')); ?></strong>
                <span>把商品浏览、支付确认和订单回查收拢到一条更顺手的前台路径里。</span>
            </div>
            <div class="footer-actions">
                <a href="/">回到首页</a>
                <a href="<?php echo e(url('order-search')); ?>">订单查询</a>
            </div>
            <div class="custom">
                <?php echo lelexiao_config_get('footer', '<div class="footer-meta"><strong>' . e(lelexiao_config_get('text_logo', '乐消宝')) . '</strong><span>精选商品展示、稳定交付流程、清晰订单状态，尽量减少用户反复跳转。</span></div>'); ?>

            </div>
        </div>
    </div>
</footer>
<!-- footer end-->
<?php /**PATH /Users/vercetti/homelab/projects/Prj_own/lelexiao2/resources/views/unicorn/layouts/_footer.blade.php ENDPATH**/ ?>