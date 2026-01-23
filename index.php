<?php get_header(); ?>

<main>

    <section class="products">
        <div class="container">
            <h2>Nieuw Binnen</h2>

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
                                Bekijk product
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
            <h2>Onze Vinyl Producten</h2>

            <p class="section-intro">
                Ontdek onze uitgebreide collectie vinyl platen, zorgvuldig geselecteerd
                voor de echte muziekliefhebber.
            </p>

            <a href="<?php echo get_post_type_archive_link('product'); ?>" class="btn btn-primary">
                Bekijk alle producten
            </a>
        </div>
    </section>

    <!-- About Us -->
    <section class="about-us">
        <div class="container about-grid">
            <div class="about-text">
                <h2>Over Ons</h2>
                <p>
                    Stegemann Vinyl is opgericht uit passie voor muziek en de unieke ervaring
                    die vinyl biedt.
                </p>
                <p>
                    Wij geloven in de kracht van analoge geluiden en streven ernaar om
                    vinyl toegankelijk te maken voor iedereen.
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