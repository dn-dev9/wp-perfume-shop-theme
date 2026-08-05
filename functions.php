<?php

/**
 * Perfume Shop — functions.php
 */

require_once get_template_directory() . '/inc/acf-fields.php';

// ─── THEME SETUP ────────────────────────────────────────────
function perfume_theme_setup()
{
    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Featured images on posts/pages
    add_theme_support('post-thumbnails');

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    // HTML5 markup
    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style'
    ]);

    // Register nav menus
    register_nav_menus([
        'primary' => __('Primary Navigation', 'perfume-shop'),
        'footer' => __('Footer Navigation', 'perfume-shop'),
    ]);
}

add_action('after_setup_theme', 'perfume_theme_setup');

// ─── ENQUEUE STYLES & SCRIPTS ────────────────────────────────
function perfume_enqueue_assets()
{
    $ver = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri();
    $dir = get_template_directory();

    // filemtime-based versions for our own assets so edits always bust the
    // browser cache, instead of the static theme version string.
    $css_ver = file_exists($dir . '/assets/css/main.css') ? filemtime($dir . '/assets/css/main.css') : $ver;
    $js_ver = file_exists($dir . '/assets/js/main.js') ? filemtime($dir . '/assets/js/main.js') : $ver;

    // Google Fonts
    wp_enqueue_style(
        'perfume-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Inter:wght@300;400;500&display=swap',
        [], null
    );

    // Swiper CSS
    wp_enqueue_style(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [], '11'
    );

    // Main theme CSS
    wp_enqueue_style(
        'perfume-main',
        $uri . '/assets/css/main.css',
        ['perfume-fonts', 'swiper'], $css_ver
    );

    // Three.js (only on front page)
    if (is_front_page()) {
        wp_enqueue_script(
            'threejs',
            'https://cdn.jsdelivr.net/npm/three@0.128.0/build/three.min.js',
            [], 'r128', true
        );

        wp_enqueue_script(
            'threejs-gltf-loader',
            'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js',
            ['threejs'], 'r128', true
        );

        wp_enqueue_script(
            'threejs-room-environment',
            'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/environments/RoomEnvironment.js',
            ['threejs'], 'r128', true
        );
    }

    // Swiper JS
    wp_enqueue_script(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [], '11', true
    );

    // WooCommerce cart fragments — powers AJAX add-to-cart + the live-updating
    // cart drawer. Normally only enqueued by the Cart widget, which this theme
    // doesn't use, so it needs to be pulled in explicitly.
    wp_enqueue_script('wc-cart-fragments');

    // Main theme JS
    wp_enqueue_script(
        'perfume-main',
        $uri . '/assets/js/main.js',
        ['swiper', 'wc-cart-fragments'], $js_ver, true
    );

    // Instagram carousel JS (front page only)
    if (is_front_page()) {
        wp_enqueue_script(
            'perfume-carousel',
            $uri . '/assets/js/ig-carousel.js',
            ['swiper'], $ver, true
        );
    }

    // Pass theme URL to JS for asset paths (e.g. .glb model)
    wp_localize_script('perfume-main', 'perfumeTheme', [
        'assetsUrl' => $uri . '/assets/',
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('perfume_nonce'),
    ]);
}

// Priority 20: runs after WooCommerce registers its own frontend scripts
// (incl. wc-cart-fragments), so that dependency reliably resolves.
add_action('wp_enqueue_scripts', 'perfume_enqueue_assets', 20);

// ─── REMOVE WOOCOMMERCE DEFAULT STYLES ───────────────────────
// Comment these out if WooCommerce checkout breaks visually
add_filter('woocommerce_enqueue_styles', function ($styles) {
    // Keep block styles for checkout compatibility
    unset($styles['woocommerce-general']);
    unset($styles['woocommerce-layout']);
    unset($styles['woocommerce-smallscreen']);
    return $styles;
});

// ─── IMAGE SIZES ─────────────────────────────────────────────
function perfume_image_sizes()
{
    add_image_size('product-card', 400, 600, true);  // Shop grid cards
    add_image_size('product-large', 900, 1350, true);  // Single product
    add_image_size('category-card', 600, 800, true);  // Category cards
    add_image_size('hero-image', 1200, 900, true);  // Hero fallback mobile
}

add_action('after_setup_theme', 'perfume_image_sizes');

// ─── WOOCOMMERCE — PRODUCT COLUMNS ───────────────────────────
add_filter('loop_shop_columns', function () {
    return 4;
});
add_filter('loop_shop_per_page', function () {
    return 16;
}, 20);

// ─── WOOCOMMERCE — CART DRAWER FRAGMENTS ──────────────────────
// Keeps the nav cart count and the cart drawer body in sync after
// every AJAX add/remove, via WooCommerce's own fragments system.
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
    if (! function_exists('WC') || ! WC()->cart) {
        return $fragments;
    }

    ob_start();
    woocommerce_mini_cart();
    $mini_cart = ob_get_clean();

    $fragments['.cart-drawer-body'] = '<div class="cart-drawer-body">' . $mini_cart . '</div>';
    $fragments['.cart-count'] = '<span class="cart-count">(' . WC()->cart->get_cart_contents_count() . ')</span>';

    return $fragments;
});

// ─── QUANTITY INPUT — STEP BUTTONS ────────────────────────────
// The native number spinner is hidden via CSS, so add +/- buttons
// using WooCommerce's own before/after quantity-input hooks.
add_action('woocommerce_before_quantity_input_field', function () {
    echo '<button type="button" class="qty-step qty-step-minus" aria-label="Decrease quantity">&minus;</button>';
});
add_action('woocommerce_after_quantity_input_field', function () {
    echo '<button type="button" class="qty-step qty-step-plus" aria-label="Increase quantity">&plus;</button>';
});

// ─── CART DRAWER — AJAX QUANTITY STEPPER ─────────────────────
add_action('wp_ajax_perfume_update_cart_qty', 'perfume_update_cart_qty');
add_action('wp_ajax_nopriv_perfume_update_cart_qty', 'perfume_update_cart_qty');
function perfume_update_cart_qty()
{
    check_ajax_referer('perfume_nonce', 'nonce');

    if (empty($_POST['cart_item_key']) || ! function_exists('WC') || ! WC()->cart) {
        wp_send_json_error();
    }

    $cart_item_key = sanitize_text_field(wp_unslash($_POST['cart_item_key']));
    $quantity = isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : 1;

    if (! WC()->cart->get_cart_item($cart_item_key)) {
        wp_send_json_error();
    }

    WC()->cart->set_quantity($cart_item_key, max(1, $quantity));
    WC()->cart->calculate_totals();

    ob_start();
    woocommerce_mini_cart();
    $mini_cart = ob_get_clean();

    $fragments = apply_filters('woocommerce_add_to_cart_fragments', [
        'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . $mini_cart . '</div>',
    ]);

    wp_send_json_success([
        'fragments' => $fragments,
        'cart_hash' => WC()->cart->get_cart_hash(),
    ]);
}

// ─── WOOCOMMERCE — REMOVE DEFAULT WRAPPERS ───────────────────
// We use our own layout, so remove WooCommerce's default wrappers
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

add_action('woocommerce_before_main_content', function () {
    echo '<div class="woo-content-wrap container">';
});
add_action('woocommerce_after_main_content', function () {
    echo '</div>';
});

// ─── WOOCOMMERCE — BREADCRUMBS STYLE ─────────────────────────
add_filter('woocommerce_breadcrumb_defaults', function ($defaults) {
    $defaults['delimiter'] = ' &mdash; ';
    $defaults['wrap_before'] = '<nav class="woo-breadcrumb">';
    $defaults['wrap_after'] = '</nav>';
    return $defaults;
});

// ─── EXCERPT LENGTH ───────────────────────────────────────────
add_filter('excerpt_length', function () {
    return 20;
});
add_filter('excerpt_more', function () {
    return '&hellip;';
});

// ─── WISHLIST NAV COUNT ───────────────────────────────────────
// Adds wishlist count to nav if TI Wishlist is active
function perfume_wishlist_count()
{
    if (function_exists('YITH_WCWL')) {
        return absint(yith_wcwl_count_products());
    }
    return 0;
}

// ─── SCENT PYRAMID (single product) ────────────────────────────
// Top/heart/base notes come from the "Scent Composition" ACF fields
// (see inc/acf-fields.php). Not every product has this info (e.g.
// shower gels/body lotions) — any tier left empty in the admin is
// simply returned empty, and the template hides that column (or the
// whole section, if all three are empty).
function perfume_get_scent_notes($product)
{
    $notes = ['top' => '', 'heart' => '', 'base' => ''];

    if (! function_exists('get_field')) {
        return $notes;
    }

    $product_id = $product->get_id();
    $field_names = ['top' => 'scent_top_notes', 'heart' => 'scent_heart_notes', 'base' => 'scent_base_notes'];

    foreach ($field_names as $key => $field_name) {
        $value = trim((string) get_field($field_name, $product_id));
        if ($value === '') {
            continue;
        }
        // Normalize multi-line admin input into a single teaser line.
        $lines = preg_split('/\r\n|\r|\n/', $value);
        $lines = array_filter(array_map('trim', $lines));
        $notes[$key] = implode(', ', $lines);
    }

    return $notes;
}

// ─── CUSTOM WALKER FOR NAV MENU ───────────────────────────────
class Perfume_Nav_Walker extends Walker_Nav_Menu
{
    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $url = $item->url;
        $title = $item->title;
        $classes = is_array($item->classes) ? implode(' ', $item->classes) : '';
        $output .= '<li class="' . esc_attr($classes) . '">';
        $output .= '<a href="' . esc_url($url) . '">' . esc_html($title) . '</a>';
    }

    public function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $output .= '</li>';
    }
}
