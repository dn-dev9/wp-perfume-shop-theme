<?php
defined('ABSPATH') || exit;

do_action('woocommerce_before_mini_cart');
?>

<?php if (WC()->cart && ! WC()->cart->is_empty()) : ?>

    <ul class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr($args['list_class']); ?>">
        <?php
        do_action('woocommerce_before_mini_cart_contents');

        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

            if (! ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key))) {
                continue;
            }

            $product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);
            $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
            $product_price = apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key);
            $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);

            $cat_terms = get_the_terms($product_id, 'product_cat');
            $cat_name = ($cat_terms && ! is_wp_error($cat_terms)) ? $cat_terms[0]->name : '';
            $gender_terms = get_the_terms($product_id, 'pa_gender');
            $gender_names = [];
            if ($gender_terms && ! is_wp_error($gender_terms)) {
                foreach ($gender_terms as $gt) {
                    $gender_names[] = $gt->name;
                }
            }

            $scent_notes = perfume_get_scent_notes($_product);
            $notes_line = implode(' &middot; ', array_filter($scent_notes));
            ?>
            <li class="woocommerce-mini-cart-item <?php echo esc_attr(apply_filters('woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key)); ?>">
                <?php
                echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    'woocommerce_cart_item_remove_link',
                    sprintf(
                        '<a role="button" href="%s" class="remove remove_from_cart_button" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s">&times;</a>',
                        esc_url(wc_get_cart_remove_url($cart_item_key)),
                        esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), wp_strip_all_tags($product_name))),
                        esc_attr($product_id),
                        esc_attr($cart_item_key),
                        esc_attr($_product->get_sku())
                    ),
                    $cart_item_key
                );
                ?>

                <div class="mini-cart-item-media">
                    <?php if (empty($product_permalink)) : ?>
                        <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php else : ?>
                        <a href="<?php echo esc_url($product_permalink); ?>"><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
                    <?php endif; ?>
                </div>

                <div class="mini-cart-item-details">
                    <?php if (empty($product_permalink)) : ?>
                        <span class="mini-cart-item-name"><?php echo wp_kses_post($product_name); ?></span>
                    <?php else : ?>
                        <a class="mini-cart-item-name" href="<?php echo esc_url($product_permalink); ?>"><?php echo wp_kses_post($product_name); ?></a>
                    <?php endif; ?>

                    <?php if ($cat_name || $gender_names) : ?>
                        <p class="mini-cart-item-meta">
                            <?php echo esc_html($cat_name); ?><?php if ($cat_name && $gender_names) : ?> &middot; <?php endif; ?><?php echo esc_html(implode(', ', $gender_names)); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($notes_line) : ?>
                        <p class="mini-cart-item-notes"><?php echo esc_html($notes_line); ?></p>
                    <?php endif; ?>

                    <?php echo wc_get_formatted_cart_item_data($cart_item); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                    <div class="mini-cart-item-footer">
                        <div class="mini-cart-qty" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                            <button type="button" class="mini-cart-qty-btn" data-step="-1" aria-label="Decrease quantity">&minus;</button>
                            <span class="mini-cart-qty-value"><?php echo esc_html($cart_item['quantity']); ?></span>
                            <button type="button" class="mini-cart-qty-btn" data-step="1" aria-label="Increase quantity">&plus;</button>
                        </div>
                        <span class="mini-cart-item-price"><?php echo $product_price; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    </div>
                </div>
            </li>
            <?php
        }

        do_action('woocommerce_mini_cart_contents');
        ?>
    </ul>

    <p class="woocommerce-mini-cart__total total">
        <?php do_action('woocommerce_widget_shopping_cart_total'); ?>
    </p>

    <?php do_action('woocommerce_widget_shopping_cart_before_buttons'); ?>

    <p class="woocommerce-mini-cart__buttons buttons"><?php do_action('woocommerce_widget_shopping_cart_buttons'); ?></p>

    <?php do_action('woocommerce_widget_shopping_cart_after_buttons'); ?>

<?php else : ?>

    <p class="woocommerce-mini-cart__empty-message"><?php esc_html_e('No products in the cart.', 'woocommerce'); ?></p>

<?php endif; ?>

<?php do_action('woocommerce_after_mini_cart'); ?>
