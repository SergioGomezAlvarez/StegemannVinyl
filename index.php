<?php get_header(); ?>

<main>

    <!-- HERO -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-text">
                <h1>Ontdek de magie<br>van vinyl</h1>
                <p>
                    Duik in de wereld van klassieke en nieuwe albums op vinyl
                    bij onze platenzaak van vader en zoon Stegemann.
                </p>
                <a href="#" class="btn btn-primary">Bekijk collectie</a>
            </div>

            <div class="hero-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vinyl-with-hand.jpg"
                    alt="Vinyl Speler">
            </div>
        </div>
    </section>

    <!-- NIEUW BINNEN -->
    <section class="products">
        <div class="container">
            <h2>Nieuw Binnen</h2>

            <div class="product-grid">

                <article class="product-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/finally-rich-album.jpg"
                        alt="Finally Rich">
                    <h3>Finally Rich</h3>
                    <p>Chief Keef · Rap · 2012</p>
                    <span class="price">€ 29,99</span>
                    <a href="#" class="btn btn-secondary">Bekijk</a>
                </article>

                <article class="product-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/we-dont-trust-you-album.jpg"
                        alt="We Don't Trust You">
                    <h3>We Don't Trust You</h3>
                    <p>Future, Metro Boomin · Rap · 2024</p>
                    <span class="price">€ 34,99</span>
                    <a href="#" class="btn btn-secondary">Bekijk</a>
                </article>

                <article class="product-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/astroworld-album.jpg"
                        alt="We Don't Trust You">
                    <h3>Astroworld</h3>
                    <p>Travis Scott · Rap · 2018</p>
                    <span class="price">€ 24,99</span>
                    <a href="#" class="btn btn-secondary">Bekijk</a>
                </article>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>