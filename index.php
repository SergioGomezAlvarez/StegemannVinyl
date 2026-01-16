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

</main>

<?php get_footer(); ?>