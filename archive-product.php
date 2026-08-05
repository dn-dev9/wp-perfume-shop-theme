<?php get_header(); ?>

<?php
$is_category  = is_product_category();
$queried_term = $is_category ? get_queried_object() : null;

if ( $is_category && $queried_term instanceof WP_Term ) {
    $hero_name       = $queried_term->name;
    $hero_letter     = mb_strtoupper( mb_substr( $hero_name, 0, 1 ) );
    $hero_breadcrumb = $hero_name;

    $term_desc = term_description( $queried_term->term_id, 'product_cat' );
    $hero_desc = $term_desc ? wp_trim_words( wp_strip_all_tags( $term_desc ), 26, '…' ) : '';
} else {
    $hero_name       = 'Shop';
    $hero_letter     = 'S';
    $hero_breadcrumb = '';

    $shop_page_id = wc_get_page_id( 'shop' );
    $shop_excerpt = $shop_page_id > 0 ? get_the_excerpt( $shop_page_id ) : '';
    $hero_desc    = $shop_excerpt
        ? wp_trim_words( wp_strip_all_tags( $shop_excerpt ), 26, '…' )
        : 'Luxury Italian perfumes, shower gels, and body lotions — the complete collection.';
}

global $wp_query;
$products_count = $wp_query->found_posts;
?>

<!-- ============================================================
     CATEGORY HERO
     ============================================================ -->
<div class="shop-hero">
    <div class="shop-hero-left">
        <div class="shop-hero-breadcrumb">
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop</a>
            <?php if ( $hero_breadcrumb ) : ?>
                <span>&mdash;</span>
                <?php echo esc_html( $hero_breadcrumb ); ?>
            <?php endif; ?>
        </div>
        <h1 class="shop-hero-title">
            <?php echo esc_html( $hero_name ); ?><br>
            <em><?php echo $is_category ? 'Collection' : 'The Collection'; ?></em>
        </h1>
        <?php if ( $hero_desc ) : ?>
            <p class="shop-hero-desc"><?php echo esc_html( $hero_desc ); ?></p>
        <?php endif; ?>
    </div>
    <div class="shop-hero-right">
        <span class="shop-hero-count"><?php echo (int) $products_count; ?></span>
        <span class="shop-hero-count-label"><?php echo $products_count === 1 ? 'Product' : 'Products'; ?></span>
    </div>
    <div class="shop-hero-letter" aria-hidden="true"><?php echo esc_html( $hero_letter ); ?></div>
</div>

<!-- ============================================================
     FILTER BAR
     ============================================================ -->
<div class="filter-bar">
    <div class="filter-tabs" data-target="#shop-products-grid" role="tablist">
        <button class="filter-tab active" data-filter="all" role="tab" aria-selected="true">All</button>
        <?php
        $gender_terms = get_terms( [ 'taxonomy' => 'pa_gender', 'hide_empty' => false ] );
        if ( ! is_wp_error( $gender_terms ) ) :
            foreach ( $gender_terms as $gender_term ) :
                ?>
        <button class="filter-tab" data-filter="<?php echo esc_attr( $gender_term->slug ); ?>" role="tab" aria-selected="false">
            <?php echo esc_html( $gender_term->name ); ?>
        </button>
                <?php
            endforeach;
        endif;
        ?>
    </div>
    <div class="filter-bar-right">
        <span class="filter-result-count">
            <?php echo (int) $products_count; ?> <?php echo $products_count === 1 ? 'product' : 'products'; ?>
        </span>
        <div class="filter-divider"></div>
        <?php woocommerce_catalog_ordering(); ?>
        <div class="filter-divider"></div>
        <div class="view-toggle">
            <button class="view-btn active" type="button" title="4 columns">
                <svg viewBox="0 0 14 14"><rect x="0" y="0" width="6" height="6"/><rect x="8" y="0" width="6" height="6"/><rect x="0" y="8" width="6" height="6"/><rect x="8" y="8" width="6" height="6"/></svg>
            </button>
            <button class="view-btn" type="button" title="3 columns">
                <svg viewBox="0 0 14 14"><rect x="0" y="0" width="4" height="14"/><rect x="5" y="0" width="4" height="14"/><rect x="10" y="0" width="4" height="14"/></svg>
            </button>
        </div>
    </div>
</div>

<!-- ============================================================
     SHOP BODY
     ============================================================ -->
<div class="shop-body">

    <!-- Products grid — standard WooCommerce product loop -->
    <div class="products-grid" id="shop-products-grid">
        <?php if ( have_posts() ) : ?>
            <?php
            while ( have_posts() ) :
                the_post();
                global $product;
                if ( ! $product ) {
                    continue;
                }

                $gender_terms_product = get_the_terms( get_the_ID(), 'pa_gender' );
                $gender_slugs         = [];
                $gender_names         = [];
                if ( $gender_terms_product && ! is_wp_error( $gender_terms_product ) ) {
                    foreach ( $gender_terms_product as $gt ) {
                        $gender_slugs[] = $gt->slug;
                        $gender_names[] = $gt->name;
                    }
                }
                $data_gender = implode( ' ', $gender_slugs );

                $product_cats = get_the_terms( get_the_ID(), 'product_cat' );
                $cat_name     = ( $product_cats && ! is_wp_error( $product_cats ) ) ? $product_cats[0]->name : '';

                $is_new  = ( strtotime( get_the_date( 'Y-m-d' ) ) > strtotime( '-30 days' ) );
                $is_sale = $product->is_on_sale();
                ?>
        <div class="product-card" data-gender="<?php echo esc_attr( $data_gender ); ?>">
            <a href="<?php the_permalink(); ?>" class="product-card-image">
                <?php if ( $is_new ) : ?>
                    <span class="product-badge">New</span>
                <?php elseif ( $is_sale ) : ?>
                    <span class="product-badge sale">Sale</span>
                <?php endif; ?>

                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'product-card', [ 'alt' => get_the_title() ] ); ?>
                <?php else : ?>
                    <?php echo wc_placeholder_img( 'product-card' ); ?>
                <?php endif; ?>

                <?php if ( function_exists( 'YITH_WCWL' ) ) : ?>
                    <?php echo do_shortcode( '[yith_wcwl_add_to_wishlist]' ); ?>
                <?php endif; ?>
            </a>

            <div class="product-card-info">
                <p class="product-card-category">
                    <?php echo esc_html( $cat_name ); ?>
                    <?php if ( $gender_names ) : ?> &middot; <?php echo esc_html( implode( ', ', $gender_names ) ); ?><?php endif; ?>
                </p>
                <h3 class="product-card-name">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>
                <p class="product-card-notes"><?php echo wp_trim_words( get_the_excerpt(), 8, '' ); ?></p>
                <div class="product-card-price"><?php echo $product->get_price_html(); ?></div>
                <form class="cart" action="<?php the_permalink(); ?>" method="post">
                    <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="product-card-add">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
                <?php
            endwhile;
            ?>
        <?php else : ?>
        <div class="shop-empty">
            <h2 class="shop-empty-title">No products found</h2>
            <p class="shop-empty-desc">There are currently no products <?php echo $is_category ? 'in this category' : 'available'; ?>.</p>
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn-dark">View All Products</a>
        </div>
        <?php endif; ?>
    </div>

    <?php if ( $wp_query->max_num_pages > 1 ) : ?>
        <?php woocommerce_pagination(); ?>
    <?php endif; ?>

</div>

<?php
$other_cats = get_terms( [
    'taxonomy' => 'product_cat',
    'hide_empty' => false,
    'parent' => 0,
    'orderby' => 'menu_order',
    'order' => 'ASC',
    'exclude' => $is_category ? [ $queried_term->term_id ] : [],
] );
$other_cats = is_wp_error( $other_cats )
    ? []
    : array_values( array_filter( $other_cats, function ( $cat ) {
        return $cat->slug !== 'uncategorized';
    } ) );
?>
<?php if ( ! empty( $other_cats ) ) : ?>
<!-- ============================================================
     ALSO EXPLORE — other categories
     ============================================================ -->
<div class="other-cats">
    <p class="other-cats-label">Also Explore</p>
    <div class="other-cats-grid">
        <?php foreach ( $other_cats as $cat ) :
            $thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
            ?>
        <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="other-cat-card">
            <div class="other-cat-card-placeholder">
                <?php if ( $thumbnail_id ) : ?>
                    <?php echo wp_get_attachment_image( $thumbnail_id, 'category-card', false, [ 'alt' => esc_attr( $cat->name ) ] ); ?>
                <?php endif; ?>
            </div>
            <div class="other-cat-card-overlay">
                <h3 class="other-cat-name"><?php echo esc_html( $cat->name ); ?></h3>
                <span class="other-cat-link">Discover &rarr;</span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php get_footer(); ?>
