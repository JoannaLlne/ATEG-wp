<?php
/**
 * Page affichée lorsqu'une adresse n'existe pas.
 *
 * @package ATEGTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

    <main id="primary" class="ateg-error-page">
        <div class="ateg-error-page__content">
            <p class="ateg-error-page__code" aria-hidden="true">404</p>
            <p class="ateg-error-page__eyebrow">Page not found</p>

            <h1>We couldn't find that page.</h1>

            <p class="ateg-error-page__text">
                The page may have moved, or the address may contain a typo.
                Let's get you back on track.
            </p>

            <a class="ateg-error-page__button" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                Back to home <span aria-hidden="true">→</span>
            </a>
        </div>
    </main>

<?php get_footer(); ?>