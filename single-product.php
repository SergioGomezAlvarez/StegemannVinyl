<?php get_header(); ?>

<main class="single-product">
    <div class="container product-detail-grid">

        <?php if (have_posts()):
            while (have_posts()):
                the_post(); ?>

                <div class="product-desc">
                    <h1>Product Description</h1>
                    <p>Dit is een fenomenaal product.<br></br>Deze vinylplaat brengt muziek terug naar haar puurste vorm, met
                        een warme klank en rijke details die je alleen op vinyl ervaart. Elke persing is zorgvuldig geselecteerd
                        voor optimale geluidskwaliteit en duurzaamheid. Van het artwork tot de groeven vertelt deze plaat een
                        eigen verhaal. Perfect voor zowel doorgewinterde verzamelaars als nieuwe liefhebbers van vinyl. Zet de
                        naald neer en laat je meevoeren.</p>
                </div>

                <!-- Product info -->
                <div class="product-info">
                    <h1><?php the_title(); ?></h1>

                    <div class="product-description">
                        <?php the_content(); ?>
                    </div>

                    <a href="#" class="btn btn-primary">
                        Add to cart
                    </a>
                </div>

            <?php endwhile; endif; ?>

    </div>
</main>

<?php get_footer(); ?>