<footer class="site-footer" role="contentinfo">
    <div class="footer-top">

        <!-- Brand column -->
        <div>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-brand">
                <?php bloginfo( 'name' ); ?>
            </a>
            <p class="footer-tagline">
                Italian luxury fragrances, shower gels, and body lotions — curated for the discerning few.
            </p>
        </div>

        <!-- Collections -->
        <div>
            <p class="footer-heading">Collections</p>
            <ul class="footer-links">
                <?php
                $cats = get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false, 'parent' => 0 ] );
                foreach ( $cats as $cat ) {
                    if ( $cat->slug === 'uncategorized' ) continue;
                    echo '<li><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
                }
                ?>
            </ul>
        </div>

        <!-- Shop by -->
        <div>
            <p class="footer-heading">Shop By</p>
            <ul class="footer-links">
                <?php
                $attrs = wc_get_attribute_taxonomies();
                foreach ( $attrs as $attr ) {
                    if ( $attr->attribute_name !== 'gender' ) continue;
                    $terms = get_terms( [ 'taxonomy' => 'pa_' . $attr->attribute_name, 'hide_empty' => false ] );
                    foreach ( $terms as $term ) {
                        echo '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
                    }
                }
                ?>
            </ul>
        </div>

        <!-- Company -->
        <div>
            <p class="footer-heading">Company</p>
            <ul class="footer-links">
                <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'about' ) ) ); ?>">Our Story</a></li>
                <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>">Contact</a></li>
                <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'faq' ) ) ); ?>">FAQ</a></li>
                <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'privacy-policy' ) ) ); ?>">Privacy Policy</a></li>
            </ul>
        </div>

    </div>

    <div class="footer-bottom">
        <span class="footer-copy">
            &copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.
        </span>
        <div class="footer-legal">
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'terms' ) ) ); ?>">Terms</a>
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'privacy-policy' ) ) ); ?>">Privacy</a>
            <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'returns' ) ) ); ?>">Returns</a>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
