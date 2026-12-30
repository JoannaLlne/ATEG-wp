<?php
/**
 * Template Name: Login Preview
 * Template Post Type: page
 *
 * Présentation de la future page de connexion.
 *
 * @package ATEGTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

    <main id="primary" class="ateg-auth-page">
        <div class="ateg-auth-page__heading">
            <span aria-hidden="true">✦</span>
        </div>

        <section class="ateg-auth-card" aria-labelledby="ateg-login-title">
            <p class="ateg-auth-card__eyebrow">Your account</p>
            <h1 id="ateg-login-title">Please enter your login details</h1>
            <p class="ateg-auth-card__intro">
                Access your account to follow your application.
            </p>

            <div class="ateg-auth-card__fields">
                <label for="ateg-login-email">Email</label>
                <input id="ateg-login-email" type="email" autocomplete="off" disabled>

                <label for="ateg-login-password">Password</label>
                <input id="ateg-login-password" type="password" autocomplete="off" disabled>
            </div>

            <button class="ateg-auth-card__button" type="button" disabled>
                Log in
            </button>

            <p class="ateg-auth-card__notice">
                Account access is coming soon.
            </p>
        </section>
    </main>

<?php get_footer(); ?>