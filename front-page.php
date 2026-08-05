<?php get_header(); ?>

<!-- ============================================================
     HERO
     ============================================================ -->
<section class="hero">

    <!-- LEFT: 3D bottle panel -->
    <div class="hero-3d-panel">
        <canvas id="hero-canvas"></canvas>

        <!-- Mobile fallback image — set a real product image in Media -->
        <?php
        $hero_img_id = get_theme_mod('hero_mobile_image');
        if ($hero_img_id) {
            echo wp_get_attachment_image($hero_img_id, 'hero-image', false, ['class' => 'hero-mobile-image', 'alt' => 'Featured perfume']);
        } else {
            // Fallback: use first product image
            $first_product = wc_get_products(['limit' => 1, 'status' => 'publish']);
            if ($first_product) {
                $img_id = $first_product[0]->get_image_id();
                if ($img_id) {
                    echo wp_get_attachment_image($img_id, 'hero-image', false, ['class' => 'hero-mobile-image', 'alt' => 'Featured perfume']);
                }
            }
        }
        ?>

        <div class="hero-flare"></div>
        <span class="hero-3d-label">Drag to rotate</span>
        <div class="hero-3d-hint"><span class="hint-dot"></span> Live 3D</div>
    </div>

    <!-- RIGHT: Content -->
    <div class="hero-content">
        <div class="hero-deco-line"></div>
        <p class="hero-eyebrow">Italian Fragrance House</p>
        <div class="hero-title-wrap">
            <h1 class="hero-title">Scent is memory<br><em>made visible</em></h1>

            <!-- Circular rotating text -->
            <div class="circular-text-wrap" aria-hidden="true">
                <svg viewBox="0 0 360 360" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <path id="circle-path" d="M 180,180 m -138,0 a 138,138 0 1,1 276,0 a 138,138 0 1,1 -276,0"/>
                    </defs>
                    <text>
                        <textPath href="#circle-path">
                            Italian Luxury Fragrance · Crafted with Passion · Born in Italy · Italian Luxury Fragrance · Crafted with Passion · Born in Italy · &nbsp;
                        </textPath>
                    </text>
                </svg>
            </div>
        </div>
        <p class="hero-desc">
            Luxury Italian perfumes, shower gels, and body lotions crafted with the finest ingredients —
            for those who understand that refinement is never accidental.
        </p>
        <div class="hero-actions">
            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn-primary">
                Explore the Collection
            </a>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>" class="btn-outline">
                Our Story
            </a>
        </div>
    </div>

</section>

<!-- ============================================================
     TRUST STRIP
     ============================================================ -->
<div class="trust-strip" role="list">
    <div class="trust-item" role="listitem">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14M5 8a2 2 0 010-4h14a2 2 0 010 4M5 8l1 12h12L19 8"/></svg>
        Free delivery over €50
    </div>
    <div class="trust-item" role="listitem">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Authentic Italian brands
    </div>
    <div class="trust-item" role="listitem">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4v5h5M20 20v-5h-5M4 9a8 8 0 0114.93-2.93M19.07 17.93A8 8 0 014 14"/></svg>
        30-day returns
    </div>
    <div class="trust-item" role="listitem">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Free sample included
    </div>
</div>

<!-- ============================================================
     CATEGORIES
     ============================================================ -->
<section class="categories-section" aria-label="Product categories">
    <div class="section-header">
        <p class="section-eyebrow">Browse by Category</p>
        <h2 class="section-title">The Collection</h2>
        <div class="section-rule"></div>
    </div>

    <?php
    $cats = get_terms([
        'taxonomy' => 'product_cat',
        'hide_empty' => false,
        'parent' => 0,
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ]);

    // Subtitles per category slug
    $cat_subtitles = [
        'perfumes' => 'Extrait de Parfum',
        'shower-gels' => 'Scented',
        'body-lotions' => 'Nourishing',
    ];
    ?>

    <div class="categories-grid">
        <?php
        foreach ($cats as $cat):
            if ($cat->slug === 'uncategorized')
                continue;
            $thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
            $cat_url = get_term_link($cat);
            $subtitle = $cat_subtitles[$cat->slug] ?? '';
            ?>
        <a href="<?php echo esc_url($cat_url); ?>" class="category-card">
            <?php if ($thumbnail_id): ?>
                <?php echo wp_get_attachment_image($thumbnail_id, 'category-card', false, ['alt' => esc_attr($cat->name)]); ?>
            <?php else: ?>
                <div style="width:100%;height:100%;background:var(--light-sand);display:flex;align-items:center;justify-content:center;">
                    <span style="font-family:var(--font-serif);font-size:13px;letter-spacing:0.2em;text-transform:uppercase;color:var(--taupe);"><?php echo esc_html($cat->name); ?></span>
                </div>
            <?php endif; ?>
            <div class="category-card-overlay">
                <?php if ($subtitle): ?>
                    <p class="category-card-label"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
                <h3 class="category-card-name"><?php echo esc_html($cat->name); ?></h3>
                <span class="category-card-link">Discover &rarr;</span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============================================================
     FEATURED PRODUCTS
     ============================================================ -->
<section class="featured-section" aria-label="Featured products">
    <div class="section-header">
        <p class="section-eyebrow">Selection</p>
        <h2 class="section-title">Featured Products</h2>
        <div class="section-rule"></div>
    </div>

    <!-- Gender filter tabs -->
    <div class="filter-tabs" data-target="#featured-products-grid" role="tablist">
        <button class="filter-tab active" data-filter="all" role="tab" aria-selected="true">All</button>
        <?php
        $gender_terms = get_terms(['taxonomy' => 'pa_gender', 'hide_empty' => false]);
        foreach ($gender_terms as $term):
            ?>
        <button class="filter-tab" data-filter="<?php echo esc_attr($term->slug); ?>" role="tab" aria-selected="false">
            <?php echo esc_html($term->name); ?>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Products grid -->
    <div class="products-grid" id="featured-products-grid">
        <?php
        $featured_args = [
            'post_type' => 'product',
            'posts_per_page' => 8,
            'post_status' => 'publish',
            'orderby' => 'date',
            'order' => 'DESC',
        ];
        $featured_query = new WP_Query($featured_args);

        if ($featured_query->have_posts()):
            while ($featured_query->have_posts()):
                $featured_query->the_post();
                global $product;

                // Get gender terms for this product
                $gender_terms_product = get_the_terms(get_the_ID(), 'pa_gender');
                $gender_slugs = [];
                $gender_names = [];
                if ($gender_terms_product && !is_wp_error($gender_terms_product)) {
                    foreach ($gender_terms_product as $gt) {
                        $gender_slugs[] = $gt->slug;
                        $gender_names[] = $gt->name;
                    }
                }
                $data_gender = implode(' ', $gender_slugs);

                // Category
                $product_cats = get_the_terms(get_the_ID(), 'product_cat');
                $cat_name = ($product_cats && !is_wp_error($product_cats)) ? $product_cats[0]->name : '';

                // Badge
                $is_new = (strtotime(get_the_date('Y-m-d')) > strtotime('-30 days'));
                $is_sale = $product->is_on_sale();
                ?>
        <div class="product-card" data-gender="<?php echo esc_attr($data_gender); ?>">
            <a href="<?php the_permalink(); ?>" class="product-card-image">
                <?php if ($is_new): ?>
                    <span class="product-badge">New</span>
                <?php elseif ($is_sale): ?>
                    <span class="product-badge sale">Sale</span>
                <?php endif; ?>

                <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('product-card', ['alt' => get_the_title()]); ?>
                <?php else: ?>
                    <?php echo wc_placeholder_img('product-card'); ?>
                <?php endif; ?>

                <!-- Wishlist button -->
                <?php if (function_exists('YITH_WCWL')): ?>
                    <?php echo do_shortcode('[yith_wcwl_add_to_wishlist]'); ?>
                <?php endif; ?>
            </a>

            <div class="product-card-info">
                <p class="product-card-category">
                    <?php echo esc_html($cat_name); ?>
                    <?php if ($gender_names): ?> &middot; <?php echo esc_html(implode(', ', $gender_names)); ?><?php endif; ?>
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
        <?php
            endwhile;
            wp_reset_postdata();
        else:
            echo '<p>No products found.</p>';
        endif;
        ?>
    </div>

    <div style="text-align:center; margin-top:56px;">
        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="btn-outline">
            View All Products
        </a>
    </div>
</section>

<!-- ============================================================
     INSTAGRAM HIGHLIGHTS CAROUSEL
     ============================================================ -->
<section class="ig-section" aria-label="Client highlights">
    <div class="section-header">
        <p class="section-eyebrow">Highlights</p>
        <h2 class="section-title">As seen by our clients</h2>
        <p style="font-size:13px;color:var(--text-faint);margin-top:6px;">Real moments, real people, real fragrance</p>
        <a href="https://instagram.com/tsvetalin.dyakov" target="_blank" rel="noopener" style="font-size:12px;color:var(--taupe);letter-spacing:0.08em;margin-top:6px;display:inline-block;">
            @tsvetalin.dyakov
        </a>
    </div>

    <div class="swiper ig-swiper">
        <div class="swiper-wrapper">
            <?php
            // ── ADD YOUR HIGHLIGHT SCREENSHOTS HERE ──────────────────
            // Upload images to Media, get their IDs, and list them below.
            // Format: [ 'image_id' => 123, 'name' => 'Client name', 'product' => 'Product name' ]
            $highlights = [
                ['image_id' => 44, 'name' => 'Sofia B.', 'product' => 'Rosa di Firenze'],
                ['image_id' => 45, 'name' => 'Laurent M.', 'product' => 'Cedro Nobile'],
                ['image_id' => 46, 'name' => 'Isabelle R.', 'product' => 'Agrumi di Sicilia'],
                ['image_id' => 47, 'name' => 'Marco V.', 'product' => 'Velluto Bianco'],
                ['image_id' => 48, 'name' => 'Chiara L.', 'product' => "Fiore d'Oriente"],
                ['image_id' => 49, 'name' => 'Anna K.', 'product' => 'Bosco di Notte'],
                ['image_id' => 50, 'name' => 'Pierre D.', 'product' => 'Amber Noir'],
                ['image_id' => 51, 'name' => 'Elena F.', 'product' => 'Muschio Puro'],
                ['image_id' => 52, 'name' => 'Marco V.', 'product' => 'Velluto Bianco'],
                ['image_id' => 53, 'name' => 'Chiara L.', 'product' => "Fiore d'Oriente"],
            ];

            foreach ($highlights as $slide):
                ?>
            <div class="swiper-slide">
                <div class="story-border">
                    <div class="story-inner">
                        <?php if ($slide['image_id']): ?>
                            <?php echo wp_get_attachment_image($slide['image_id'], 'full', false, ['alt' => esc_attr($slide['name'])]); ?>
                        <?php else: ?>
                            <!-- Placeholder — replace image_id above with real Media ID -->
                            <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;background:var(--light-sand);">
                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#8B7355" stroke-width="1.2" style="opacity:0.25">
                                    <rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>
                                </svg>
                                <span style="font-size:9px;letter-spacing:0.14em;text-transform:uppercase;color:var(--taupe);opacity:0.55;text-align:center;padding:0 20px;">
                                    Story screenshot<br>1080 × 1920 px
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="story-label">
                    <span class="story-label-name"><?php echo esc_html($slide['name']); ?></span>
                    <span class="story-label-product"><?php echo esc_html($slide['product']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <div class="ig-cta">
        <span class="ig-cta-line"></span>
        <a href="https://instagram.com/tsvetalin.dyakov" target="_blank" rel="noopener">Follow us on Instagram</a>
        <span class="ig-cta-line"></span>
    </div>
</section>

<!-- ============================================================
     SPLIT BANNER — For Him / For Her
     ============================================================ -->
<?php
$him_url = get_term_link(get_term_by('slug', 'men', 'pa_gender'));
$her_url = get_term_link(get_term_by('slug', 'women', 'pa_gender'));
?>
<div class="split-banner" aria-label="Shop by gender">
    <div class="split-panel dark">
        <div class="split-content">
            <p class="split-eyebrow">For Him</p>
            <h2 class="split-title">The strength of Italian craftsmanship</h2>
            <p class="split-desc">Woody, spicy, and enduring. Fragrances built for the man who knows exactly who he is.</p>
            <a href="<?php echo esc_url($him_url); ?>" class="btn-white">Shop For Him</a>
        </div>
    </div>
    <div class="split-panel light">
        <div class="split-content">
            <p class="split-eyebrow">For Her</p>
            <h2 class="split-title">Elegance that speaks before you enter</h2>
            <p class="split-desc">Floral, luminous, unforgettable. Every bottle tells a story of Italian femininity.</p>
            <a href="<?php echo esc_url($her_url); ?>" class="btn-dark">Shop For Her</a>
        </div>
    </div>
</div>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="testimonials-section" aria-label="Customer reviews">
    <div class="section-header">
        <p class="section-eyebrow">Reviews</p>
        <h2 class="section-title">What our clients say</h2>
        <div class="section-rule"></div>
    </div>
    <div class="testimonials-grid">
        <?php
        $testimonials = [
            [
                'text' => 'The longevity is extraordinary — I still get compliments eight hours later. This is the quality I expect from Italian perfumery.',
                'author' => 'Sofia B.',
                'type' => 'Verified Buyer',
                'product' => 'Rosa di Firenze',
            ],
            [
                'text' => 'I have tried many fragrance houses. The depth of these compositions is genuinely comparable to prestige brands at a fraction of the price.',
                'author' => 'Laurent M.',
                'type' => 'Verified Buyer',
                'product' => 'Cedro Nobile',
            ],
            [
                'text' => 'Beautifully packaged, fast delivery, and the scent is everything the description promised. I will be ordering again.',
                'author' => 'Isabelle R.',
                'type' => 'Verified Buyer',
                'product' => 'Velluto Bianco',
            ],
        ];
        foreach ($testimonials as $t):
            ?>
        <div class="testimonial-card">
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-text"><?php echo esc_html($t['text']); ?></p>
            <div class="testimonial-divider"></div>
            <p class="testimonial-author"><?php echo esc_html($t['author']); ?> &mdash; <?php echo esc_html($t['type']); ?></p>
            <p class="testimonial-product"><?php echo esc_html($t['product']); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============================================================
     ABOUT STRIP
     ============================================================ -->
<div class="about-strip">
    <div>
        <p class="about-eyebrow">Our Philosophy</p>
        <h2 class="about-title">Born in Italy,<br>refined for <em>every sense</em></h2>
        <p class="about-desc">
            We believe that luxury should not be a privilege. Our fragrances are crafted from the same
            raw materials used by the great Italian houses — without the unnecessary markup.
            Every bottle is an act of curation.
        </p>
        <a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>" class="btn-white">
            Read Our Story
        </a>
        <div class="about-stats">
            <div>
                <span class="stat-number"><?php echo wp_count_posts('product')->publish; ?>+</span>
                <span class="stat-label">Fragrances</span>
            </div>
            <div>
                <span class="stat-number">3</span>
                <span class="stat-label">Collections</span>
            </div>
            <div>
                <span class="stat-number">100%</span>
                <span class="stat-label">Italian Made</span>
            </div>
        </div>
    </div>
    <div class="about-image">
        <?php
        // Set a brand/lifestyle image in Media and paste its ID here
        $about_img_id = 54;
        if ($about_img_id) {
            echo wp_get_attachment_image($about_img_id, 'large', false, ['alt' => 'About the brand']);
        } else {
            echo '<div style="width:100%;height:100%;min-height:480px;background:#3A2F28;display:flex;align-items:center;justify-content:center;">
                    <span style="font-family:var(--font-serif);font-size:11px;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.15);">Brand image here</span>
                  </div>';
        }
        ?>
    </div>
</div>

<!-- ============================================================
     NEWSLETTER
     ============================================================ -->
<section class="newsletter-section" aria-label="Newsletter signup">
    <p class="section-eyebrow" style="justify-content:center;">Stay close</p>
    <h2 class="newsletter-title">Join the inner circle</h2>
    <p class="newsletter-desc">New arrivals, exclusive offers, and the occasional note on Italian perfumery. No noise.</p>
    <?php if (function_exists('wpforms')): ?>
        <?php echo do_shortcode('[wpforms id="55" title="false"]'); ?>
    <?php else: ?>
    <div class="newsletter-form">
        <input class="newsletter-input" type="email" placeholder="Your email address" aria-label="Email address">
        <button class="newsletter-btn" type="button">Subscribe</button>
    </div>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
