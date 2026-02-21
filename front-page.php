<?php 
/**
 * Front Page Template
 * Custom homepage for the SHOP.CO mobile layout
 */
get_header(); ?>

<div class="mobile-container">

    <div class="announcement">
        <p><?php echo get_field('announcement_text'); ?></p>
        <a href="<?php echo get_field('annoucement_button_url'); ?>" class="announcement_button">
            <?php echo get_field('annoucement_button_text'); ?>
        </a>
    </div>

    <div class="navbar">
        <div class="left">
            <i class="fa-solid fa-bars"></i>
            <div class="logo">SHOP.CO</div>
        </div>
        <div class="right">
            <i class="fa-solid fa-magnifying-glass"></i>
            <i class="fa-solid fa-cart-shopping"></i>
            <i class="fa-regular fa-user"></i>
        </div>
    </div>

    <div class="hero">
        <h1><?php echo get_field('hero_heading'); ?></h1>
        <p><?php echo get_field('hero_subheading'); ?></p>
        
        <a href="<?php echo get_field('hero_button_link'); ?>" class="hero_button">
            <?php echo get_field('hero_button_text'); ?>
        </a>

        <div class="features">
            <div class="feature-item">
                <p class="value"><?php echo get_field('value_1'); ?></p>
                <p><?php echo get_field('feature_1'); ?></p>
            </div>
            <div class="feature-item">
                <p class="value"><?php echo get_field('value_2'); ?></p>
                <p><?php echo get_field('feature_2'); ?></p>
            </div>
            <div class="feature-item">
                <p class="value"><?php echo get_field('value_3'); ?></p>
                <p><?php echo get_field('feature_3'); ?></p>
            </div>
        </div>
    </div>

    <?php 
    $hero_img = get_field('hero_image');
    if( !empty($hero_img) ): ?>
        <img class="hero_img" src="<?php echo esc_url($hero_img['url']); ?>" alt="<?php echo esc_attr($hero_img['alt']); ?>">
    <?php endif; ?>

    <div class="brands">
        <?php 
        for($i = 1; $i <= 5; $i++) {
            $logo = get_field('brand_logo_' . $i); 
            if($logo) {
                ?>
                <img src="<?php echo esc_url($logo['url']); ?>" alt="Brand <?php echo $i; ?>">
                <?php
            }
        }
        ?>
    </div>

    <div class="new_arrivals">
        <h2>NEW ARRIVALS</h2>
        
        <?php
        $category_id = get_field('select_new_arrival_category');

        if ( $category_id ) :
            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => 2,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'term_id',
                        'terms'    => $category_id,
                    ),
                ),
            );

            $products_query = new WP_Query( $args );

            if ( $products_query->have_posts() ) : ?>
                <div class="products">
                    <?php while ( $products_query->have_posts() ) : $products_query->the_post(); 
                        global $product; ?>
                        
                        <article <?php post_class('product_card'); ?>>
                            <a href="<?php the_permalink(); ?>">
                                <div class="product_image">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <?php the_post_thumbnail('medium'); ?>
                                    <?php endif; ?>
                                </div>
                                <h3><?php the_title(); ?></h3>
                                <div class="price">
                                    <?php echo $product->get_price_html(); ?>
                                </div>
                            </a>
                        </article>

                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php else: ?>
                <p>No products found in this category.</p>
            <?php endif;
        endif; ?>
    </div>

</div> <?php get_footer(); ?>