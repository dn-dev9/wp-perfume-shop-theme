<?php
defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();
    global $product;

    if (! $product instanceof WC_Product) {
        continue;
    }

    $product_cats = get_the_terms(get_the_ID(), 'product_cat');
    $cat_name = ($product_cats && ! is_wp_error($product_cats)) ? $product_cats[0]->name : '';

    $gender_terms_product = get_the_terms(get_the_ID(), 'pa_gender');
    $gender_names = [];
    if ($gender_terms_product && ! is_wp_error($gender_terms_product)) {
        foreach ($gender_terms_product as $gt) {
            $gender_names[] = $gt->name;
        }
    }

    $concentration = $product->get_attribute('concentration');
    $scent_notes = perfume_get_scent_notes($product);
    $scent_tier_count = count(array_filter($scent_notes));
    $has_details_tab = $product->get_attributes() || $product->has_weight() || $product->has_dimensions();

    // Use the larger, pre-cropped single-product image size for the gallery.
    add_filter('woocommerce_gallery_image_size', function () {
        return 'product-large';
    });
    add_filter('woocommerce_gallery_thumbnail_size', function () {
        return 'product-card';
    });

    add_filter('woocommerce_product_related_products_heading', function () {
        return 'From the Same Collection';
    });
    ?>

    <?php
    woocommerce_breadcrumb([
        'delimiter'   => '<span class="breadcrumb-sep">&mdash;</span>',
        'wrap_before' => '<nav class="breadcrumb" aria-label="Breadcrumb">',
        'wrap_after'  => '</nav>',
        'before'      => '<span>',
        'after'       => '</span>',
        'home'        => '',
    ]);
    ?>

    <div class="product-wrap">

        <!-- ── LEFT: GALLERY ── -->
        <div class="product-gallery">
            <?php woocommerce_show_product_images(); ?>
        </div>

        <!-- ── RIGHT: INFO ── -->
        <div class="product-info">

            <div class="product-meta-top">
                <?php if ($cat_name) : ?>
                    <span class="product-category-tag"><?php echo esc_html($cat_name); ?></span>
                <?php endif; ?>
                <?php if ($cat_name && $gender_names) : ?>
                    <span class="meta-dot"></span>
                <?php endif; ?>
                <?php foreach ($gender_names as $gender_name) : ?>
                    <span class="product-gender-tag"><?php echo esc_html($gender_name); ?></span>
                <?php endforeach; ?>
            </div>

            <h1 class="product-name"><?php the_title(); ?></h1>
            <?php if ($concentration) : ?>
                <p class="product-name-sub"><?php echo esc_html($concentration); ?></p>
            <?php endif; ?>

            <?php woocommerce_template_single_rating(); ?>

            <div class="product-divider"></div>

            <div class="product-price-wrap">
                <div class="product-price"><?php echo $product->get_price_html(); ?></div>
                <p class="product-price-note">Incl. VAT &nbsp;&middot;&nbsp; Free delivery over &euro;50</p>
            </div>

            <?php woocommerce_template_single_excerpt(); ?>

            <div class="product-divider"></div>

            <?php if ($scent_tier_count > 0) : ?>
                <div class="scent-notes">
                    <p class="scent-notes-label">Scent Composition</p>
                    <div class="scent-pyramid scent-pyramid-cols-<?php echo (int) $scent_tier_count; ?>">
                        <?php if (! empty($scent_notes['top'])) : ?>
                            <div class="scent-tier">
                                <span class="scent-tier-label">Top</span>
                                <span class="scent-tier-notes"><?php echo esc_html($scent_notes['top']); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($scent_notes['heart'])) : ?>
                            <div class="scent-tier">
                                <span class="scent-tier-label">Heart</span>
                                <span class="scent-tier-notes"><?php echo esc_html($scent_notes['heart']); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($scent_notes['base'])) : ?>
                            <div class="scent-tier">
                                <span class="scent-tier-label">Base</span>
                                <span class="scent-tier-notes"><?php echo esc_html($scent_notes['base']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Add to cart -->
            <div class="product-actions">
                <?php woocommerce_template_single_add_to_cart(); ?>

                <?php if (function_exists('YITH_WCWL')) : ?>
                    <div class="single-wishlist-wrap">
                        <?php echo do_shortcode('[yith_wcwl_add_to_wishlist]'); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Delivery info -->
            <div class="delivery-info">
                <div class="delivery-row">
                    <svg class="delivery-icon" viewBox="0 0 24 24"><path d="M5 8h14M5 8a2 2 0 010-4h14a2 2 0 010 4M5 8l1 12h12L19 8"/></svg>
                    <div class="delivery-text">
                        <strong>Free delivery</strong>
                        On orders over &euro;50. Delivered in 2&ndash;4 business days.
                    </div>
                </div>
                <div class="delivery-row">
                    <svg class="delivery-icon" viewBox="0 0 24 24"><path d="M4 4v5h5M20 20v-5h-5M4 9a8 8 0 0114.93-2.93M19.07 17.93A8 8 0 014 14"/></svg>
                    <div class="delivery-text">
                        <strong>30-day returns</strong>
                        Not satisfied? Return within 30 days for a full refund.
                    </div>
                </div>
                <div class="delivery-row">
                    <svg class="delivery-icon" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <div class="delivery-text">
                        <strong>Free sample</strong>
                        A complimentary fragrance sample is included with every order.
                    </div>
                </div>
            </div>

            <!-- Accordion -->
            <div class="product-accordion">

                <div class="accordion-item open">
                    <button class="accordion-trigger" type="button">
                        <span class="accordion-trigger-label">Full Description</span>
                        <svg class="accordion-icon" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </button>
                    <div class="accordion-body">
                        <?php the_content(); ?>
                    </div>
                </div>

                <?php if ($has_details_tab) : ?>
                    <div class="accordion-item">
                        <button class="accordion-trigger" type="button">
                            <span class="accordion-trigger-label">Details &amp; Ingredients</span>
                            <svg class="accordion-icon" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        </button>
                        <div class="accordion-body">
                            <?php wc_display_product_attributes($product); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="accordion-item">
                    <button class="accordion-trigger" type="button">
                        <span class="accordion-trigger-label">Shipping &amp; Returns</span>
                        <svg class="accordion-icon" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </button>
                    <div class="accordion-body">
                        <p>
                            Orders are dispatched within 1 business day. Standard delivery takes 2&ndash;4 business days.
                            Free shipping on orders over &euro;50. Returns accepted within 30 days of receipt &mdash;
                            product must be unused and in original packaging.
                        </p>
                    </div>
                </div>

            </div><!-- /.product-accordion -->

        </div><!-- /.product-info -->

    </div><!-- /.product-wrap -->

    <!-- RELATED PRODUCTS -->
    <?php woocommerce_output_related_products(); ?>

<?php endwhile; ?>

<?php get_footer(); ?>