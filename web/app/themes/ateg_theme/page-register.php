<?php
/**
 * Template Name: Registration Preview
 * Template Post Type: page
 *
 * Présentation de la future page d'inscription.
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

        <section class="ateg-auth-card" aria-labelledby="ateg-register-title">
            <p class="ateg-auth-card__eyebrow">Join us</p>
            <h1 id="ateg-register-title">Create your account</h1>
            <p class="ateg-auth-card__intro">
                Create an account to follow your application.
            </p>

            <div class="ateg-auth-card__fields">
                <label for="ateg-register-first-name">First name</label>
                <input id="ateg-register-first-name" type="text" disabled>

                <label for="ateg-register-last-name">Last name</label>
                <input id="ateg-register-last-name" type="text" disabled>

                <label for="ateg-register-email">Email</label>
                <input id="ateg-register-email" type="email" disabled>

                <label for="ateg-register-phone">Phone</label>
                <input id="ateg-register-phone" type="tel" disabled>

                <label for="ateg-register-password">Password</label>
                <input id="ateg-register-password" type="password" disabled>
            </div>

            <button class="ateg-auth-card__button" type="button" disabled>
                Create my account
            </button>

            <p class="ateg-auth-card__notice">
                Registration is coming soon.
            </p>
        </section>
    </main>

<?php get_footer(); ?>