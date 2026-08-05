<?php
defined('ABSPATH') || exit;

global $product;

if (empty($product) || ! $product->is_visible()) {
    return;
}

$gender_terms_product = get_the_terms(get_the_ID(), 'pa_gender');
$gender_slugs = [];
$gender_names = [];
if ($gender_terms_product && ! is_wp_error($gender_terms_product)) {
    foreach ($gender_terms_product as $gt) {
        $gender_slugs[] = $gt->slug;
        $gender_names[] = $gt->name;
    }
}
$data_gender = implode(' ', $gender_slugs);

$product_cats = get_the_terms(get_the_ID(), 'product_cat');
$cat_name = ($product_cats && ! is_wp_error($product_cats)) ? $product_cats[0]->name : '';

$is_new = (strtotime(get_the_date('Y-m-d')) > strtotime('-30 days'));
$is_sale = $product->is_on_sale();
?>
<li <?php wc_product_class('', $product); ?>>
    <div class="product-card" data-gender="<?php echo esc_attr($data_gender); ?>">
        <a href="<?php the_permalink(); ?>" class="product-card-image">
            <?php if ($is_new) : ?>
                <span class="product-badge">New</span>
            <?php elseif ($is_sale) : ?>
                <span class="product-badge sale">Sale</span>
            <?php endif; ?>

            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('product-card', ['alt' => get_the_title()]); ?>
            <?php else : ?>
                <?php echo wc_placeholder_img('product-card'); ?>
            <?php endif; ?>

            <?php if (function_exists('YITH_WCWL')) : ?>
                <?php echo do_shortcode('[yith_wcwl_add_to_wishlist]'); ?>
            <?php endif; ?>
        </a>

        <div class="product-card-info">
            <p class="product-card-category">
                <?php echo esc_html($cat_name); ?>
                <?php if ($gender_names) : ?> &middot; <?php echo esc_html(implode(', ', $gender_names)); ?><?php endif; ?>
            </p>
            <h3 class="product-card-name">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>
            <p class="product-card-notes"><?php echo wp_trim_words(get_the_excerpt(), 8, ''); ?></p>
            <div class="product-card-price"><?php echo $product->get_price_html(); ?></div>
            <form class="cart" action="<?php the_permalink(); ?>" method="post">
                <button type="submit" name="add-to-cart" value="<?php echo esc_attr($product->get_id()); ?>" class="product-card-add">
                    Add to Cart
                </button>
            </form>
        </div>
    </div>
</li>
