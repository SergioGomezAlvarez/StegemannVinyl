<?php
/*
Template Name: Contact
*/

get_header();
?>

<main>
    <section class="contact-page">
        <div class="container">
            <h1>Contact</h1>

            <p>
                Heb je vragen, opmerkingen of wil je iets bestellen? Stuur ons gerust een berichtje.
            </p>

            <form class="contact-form" action="#" method="post">
                <label for="name">Naam</label>
                <input type="text" id="name" name="name" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>

                <label for="message">Bericht</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit" class="btn btn-primary">Verstuur</button>
            </form>

            <div class="contact-info">
                <p><strong>Email:</strong> info@stegemannvinyl.nl</p>
                <p><strong>Adres:</strong> Jouw Straat 12, 1234 AB, Nederland</p>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>