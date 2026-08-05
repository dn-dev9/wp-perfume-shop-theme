<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ─── ANNOUNCEMENT BAR ─── -->
<div class="announce-bar">
    Free delivery on orders over €50 &nbsp;·&nbsp; Italian craftsmanship &nbsp;·&nbsp; Free sample with every order
</div>

<!-- ─── NAVIGATION ─── -->
<nav class="site-nav" role="navigation" aria-label="Primary navigation">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
        <?php bloginfo( 'name' ); ?>
    </a>

    <!-- Primary links -->
    <ul class="nav-links">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new Perfume_Nav_Walker(),
            'fallback_cb'    => function() {
                // Fallback if no menu is set — show WooCommerce category links
                $cats = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false, 'parent' => 0 ] );
                foreach ( $cats as $cat ) {
                    if ( $cat->slug === 'uncategorized' ) continue;
                    echo '<li><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
                }
                echo '<li><a href="' . esc_url( get_permalink( get_page_by_path( 'about' ) ) ) . '">About</a></li>';
                echo '<li><a href="' . esc_url( get_permalink( get_page_by_path( 'contact' ) ) ) . '">Contact</a></li>';
            },
        ] );
        ?>
    </ul>

    <!-- Right icons -->
    <div class="nav-right">

        <!-- Search -->
        <button class="nav-icon" id="nav-search-toggle" aria-label="Search">
            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="22" y2="22"/></svg>
            Search
        </button>

        <!-- Wishlist -->
        <?php if ( function_exists( 'YITH_WCWL' ) ) : ?>
        <a href="<?php echo esc_url( get_permalink( get_option( 'yith_wcwl_wishlist_page_id' ) ) ); ?>" class="nav-icon nav-wishlist" aria-label="Wishlist">
            <svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <?php $wl_count = perfume_wishlist_count(); ?>
            <?php if ( $wl_count > 0 ) : ?>
                <span class="wishlist-count"><?php echo $wl_count; ?></span>
            <?php endif; ?>
        </a>
        <?php endif; ?>

        <!-- Cart -->
        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="nav-icon" id="cart-toggle" aria-label="Cart" aria-controls="cart-drawer" aria-expanded="false">
            <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            Cart
            <?php if ( function_exists( 'WC' ) && WC()->cart ) : ?>
                <span class="cart-count">(<?php echo WC()->cart->get_cart_contents_count(); ?>)</span>
            <?php endif; ?>
        </a>

    </div>

    <!-- Mobile toggle -->
    <button class="nav-toggle" id="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>

</nav>

<!-- Mobile nav drawer -->
<div class="mobile-nav" id="mobile-nav" aria-hidden="true">
    <ul class="mobile-nav-links">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new Perfume_Nav_Walker(),
        ] );
        ?>
    </ul>
</div>

<!-- Cart drawer -->
<div class="cart-drawer" id="cart-drawer" aria-hidden="true">
    <div class="cart-drawer-overlay" id="cart-drawer-overlay"></div>
    <div class="cart-drawer-panel" role="dialog" aria-label="Shopping cart">
        <div class="cart-drawer-head">
            <span class="cart-drawer-title">Your Cart</span>
            <button class="cart-drawer-close" id="cart-drawer-close" aria-label="Close cart">&times;</button>
        </div>
        <div class="cart-drawer-body">
            <?php woocommerce_mini_cart(); ?>
        </div>
    </div>
</div>
