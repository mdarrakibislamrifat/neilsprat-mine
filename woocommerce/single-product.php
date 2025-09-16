<?php
/**
 * The Template for displaying all single products
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header( 'shop' );

global $product;
?>

<div class="single-product-container">
    <?php while ( have_posts() ) : the_post(); ?>

    <div class="product-main-section">
        <!-- Product Images Section -->
        <div class="product-images">
            <div class="main-product-image">
                <?php
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large', array( 'class' => 'main-image' ) );
                    } else {
                        echo '<img src="' . wc_placeholder_img_src() . '" alt="' . esc_attr( get_the_title() ) . '" class="main-image" />';
                    }
                    ?>
            </div>

            <div class="product-thumbnails">
                <?php
                    $attachment_ids = $product->get_gallery_image_ids();
                    if ( $attachment_ids ) {
                        foreach ( $attachment_ids as $attachment_id ) {
                            echo '<div class="thumbnail-item">';
                            echo wp_get_attachment_image( $attachment_id, 'thumbnail', false, array( 'class' => 'thumbnail-image' ) );
                            echo '</div>';
                        }
                    }
                    ?>
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="product-details">
            <h1 class="product-title"><?php the_title(); ?></h1>

            <div class="product-description">
                <?php the_content(); ?>
            </div>

            <!-- Product Features List -->
            <div class="product-features">
                <ul class="features-list">
                    <li><strong>Smart Thermostat Control</strong> - Adjust temperature remotely via mobile app or voice
                        commands.</li>
                    <li><strong>Energy Efficiency</strong> - Optimize heating and cooling to reduce power consumption.
                    </li>
                    <li><strong>Zoned Heating & Cooling</strong> - Control temperatures in different rooms
                        independently.</li>
                    <li><strong>Air Quality Monitoring</strong> - Track and improve humidity, CO₂ levels, and allergens.
                    </li>
                    <li><strong>Programmable Schedules</strong> - Automate climate settings for daily routines.</li>
                </ul>
            </div>

            <!-- Price and Add to Cart -->
            <div class="product-purchase">
                <div class="price-section">
                    <?php echo $product->get_price_html(); ?>
                </div>

                <form class="cart"
                    action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>"
                    method="post" enctype='multipart/form-data'>
                    <div class="quantity-section">
                        <button type="button" class="qty-btn minus">-</button>
                        <input type="number" class="qty-input" step="1" min="1"
                            max="<?php echo $product->get_max_purchase_quantity(); ?>" name="quantity" value="1"
                            title="Qty" />
                        <button type="button" class="qty-btn plus">+</button>
                    </div>

                    <div class="cart-buttons">
                        <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>"
                            class="btn-buy-now">
                            Buy Now
                        </button>
                        <button type="button" class="btn-add-cart">
                            Add To Cart
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Product Tabs Section -->
    <div class="product-tabs-section">
        <div class="tab-navigation">
            <button class="tab-btn active" data-tab="description">Description</button>
            <button class="tab-btn" data-tab="reviews">Reviews</button>
        </div>

        <div class="tab-content">
            <div id="description" class="tab-pane active">
                <h3>Climate Control & HVAC</h3>
                <p>From smart thermostats and air conditioners to heating units and ventilation systems, these solutions
                    let you regulate temperature, humidity, and air quality with precision. Many modern HVAC setups
                    integrate with mobile apps, allowing remote control, scheduling, and energy monitoring for optimal
                    comfort and cost savings.</p>

                <ul class="detailed-features">
                    <li><strong>Smart Thermostat Control</strong> - Adjust temperature remotely via mobile app or voice
                        commands.</li>
                    <li><strong>Energy Efficiency</strong> - Optimize heating and cooling to reduce power consumption.
                    </li>
                    <li><strong>Zoned Heating & Cooling</strong> - Control temperatures in different rooms
                        independently.</li>
                    <li><strong>Air Quality Monitoring</strong> - Track and improve humidity, CO₂ levels, and allergens.
                    </li>
                    <li><strong>Programmable Schedules</strong> - Automate climate settings for daily routines.</li>
                </ul>
            </div>

            <div id="reviews" class="tab-pane">
                <?php comments_template(); ?>
            </div>
        </div>
    </div>

    <?php endwhile; ?>
</div>




<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity buttons
    const minusBtn = document.querySelector('.qty-btn.minus');
    const plusBtn = document.querySelector('.qty-btn.plus');
    const qtyInput = document.querySelector('.qty-input');

    minusBtn.addEventListener('click', function() {
        let currentVal = parseInt(qtyInput.value);
        if (currentVal > 1) {
            qtyInput.value = currentVal - 1;
        }
    });

    plusBtn.addEventListener('click', function() {
        let currentVal = parseInt(qtyInput.value);
        qtyInput.value = currentVal + 1;
    });

    // Tab functionality
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabTarget = this.dataset.tab;

            // Remove active class from all tabs and panes
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            // Add active class to clicked tab and corresponding pane
            this.classList.add('active');
            document.getElementById(tabTarget).classList.add('active');
        });
    });

    // Thumbnail image switching
    const thumbnails = document.querySelectorAll('.thumbnail-image');
    const mainImage = document.querySelector('.main-image');

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            mainImage.src = this.src.replace('-150x150', '');
        });
    });
});
</script>

<?php
get_footer( 'shop' );
?>