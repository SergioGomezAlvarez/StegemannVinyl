<?php get_header(); ?>

<main class="single-product">
    <div class="container product-detail-grid">

        <div class="product-image">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large'); ?>
            <?php endif; ?>
        </div>

        <div class="product-info">
            <h1><?php the_title(); ?></h1>

            <div class="product-description">
                <?php the_content(); ?>
            </div>

            <a href="#" class="btn btn-primary">Add to cart</a>
        </div>

    </div>
</main>

<?php get_footer(); ?>
