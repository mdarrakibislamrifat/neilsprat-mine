<?php
defined('ABSPATH') || exit;
get_header('shop');
?>


<div id="my-custom-shop-main">
    <div class="custom-shop-wrapper">
        <div class="my-custom-shop">
            <?php get_template_part('template-parts/deal-of-day-shop'); ?>
        </div>
    </div>
</div>







<?php get_footer('shop'); ?>