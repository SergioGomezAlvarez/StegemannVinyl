<?php get_header(); ?>

<main>

    <section class="products">
        <div class="container">
            <h2>New Arrivals</h2>

            <div class="product-grid">

                <?php
                $products = new WP_Query([
                    'post_type' => 'product',
                    'posts_per_page' => 3
                ]);

                if ($products->have_posts()):
                    while ($products->have_posts()):
                        $products->the_post();
                        ?>

                        <article class="product-card">
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php endif; ?>
                            </a>

                            <h3><?php the_title(); ?></h3>

                            <p><?php echo wp_trim_words(get_the_content(), 10); ?></p>

                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary">
                                View
                            </a>
                        </article>

                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

            </div>
        </div>
    </section>
    <!-- Our Vinyl Products -->
    <section class="vinyl-products">
        <div class="container">
            <h2>Our Vinyl Products</h2>

            <p class="section-intro">
                Discover our carefully curated collection of vinyl records, ranging from timeless classics to modern
                pressings.
            </p>

            <a href="<?php echo get_post_type_archive_link('product'); ?>" class="btn btn-primary">
                View all products
            </a>
        </div>
    </section>

    <!-- About Us -->
    <section class="about-us">
        <div class="container about-grid">
            <div class="about-text">
                <h2>About Us</h2>
                <p>
                    Stegemann Vinyl is driven by a passion for analog sound and authentic listening experiences.
                    We believe vinyl tells a story — not just through music, but through texture, artwork, and history.
                </p>
                <p>
                    Whether you're a collector or just starting out, we aim to bring you quality records you’ll love.
                </p>
            </div>

            <div class="about-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vinyl-with-hand.jpg"
                    alt="About Stegemann Vinyl">
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>