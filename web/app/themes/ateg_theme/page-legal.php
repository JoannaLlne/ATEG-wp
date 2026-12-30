<?php
/**
 * Template Name: Legal Page
 * Template Post Type: page
 *
 * Modèle commun aux pages de contenu légal.
 *
 * @package ATEGTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

    <main id="primary" class="site-main legal-page">
        <div class="legal-page__container">
            <?php while ( have_posts() ) : ?>
                <?php the_post(); ?>

                <article <?php post_class( 'legal-page__article' ); ?>>
                    <header class="legal-page__header">
                        <h1><?php the_title(); ?></h1>
                    </header>

                    <div class="legal-page__content">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </main>

<?php get_footer(); ?>