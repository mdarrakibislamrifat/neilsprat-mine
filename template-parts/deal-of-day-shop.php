<div id="my-custom-shop-main">
    <div class="custom-shop-wrapper">
        <div class="my-custom-shop">
            <div class="deal-section">
                <div class="deal-header">
                    <img src="<?php echo home_url(); ?>/wp-content/uploads/2025/09/Frame-2147226918.png" alt="">
                    <h1>Deal of the Day</h1>
                </div>
                <div>
                    <button class="prev-btn">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button class="next-btn">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Product Grid -->

            <div class="my-products-grid">
                <?php 
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => -1,
                        'orderby' => 'date', 
                        'order' => 'DESC'
                    );
                    $loop = new WP_Query($args);
                ?>

                <?php if ( $loop->have_posts() ) : ?>
                <?php woocommerce_product_loop_start(); ?>

                <?php while ( $loop->have_posts() ) : $loop->the_post(); ?>
                <?php
                    global $product;
                    $rating_count = $product->get_rating_count();
                    $average_rating = $product->get_average_rating();
                ?>
                <div class="my-product-card">
                    <a href="<?php the_permalink(); ?>">
                        <div class="product-image-container">
                            <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                            <?php else : ?>
                            <div
                                style="width:100%; height:100%; background:#f0f0f0; display:flex; align-items:center; justify-content:center; color:#999;">
                                No Image
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><?php the_title(); ?></h3>
                            <?php if ($average_rating > 0) : ?>
                            <div class="rating-container">
                                <span class="rating-score">(<?php echo number_format($average_rating, 1); ?>)</span>
                                <div class="stars">
                                    <?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <div class="star <?php echo $i <= $average_rating ? 'filled' : ''; ?>"></div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="product-footer">
                                <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                                <span class="buy-button">Buy Now</span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>

                <?php woocommerce_product_loop_end(); ?>
                <?php wp_reset_postdata(); ?>
                <?php else : ?>
                <p class="no-products">No products found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<style>
#my-custom-shop-main {
    width: 100%;
    height: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    background: transparent;
    padding: 0;
    margin: 0;
    box-sizing: border-box;

}

#my-custom-shop-main .wrapper {
    width: 100%;
    max-width: 1600px;
    height: auto;
    padding: 0;
    margin: 0;
}
</style>