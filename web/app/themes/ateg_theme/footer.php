<?php
/**
 * Pied de page : coordonnées, navigation et inscription à la newsletter.
 *
 * @package ATEGTheme
 * @since 1.0.0
 */

$logo_id    = ateg_option( 'logo' );
$email      = ateg_option( 'contact_email' );
$telephone  = ateg_option( 'contact_telephone' );
$newsletter = ateg_option( 'footer_newsletter_titre' );
if ( ! $newsletter ) {
	$newsletter = 'Get the tips you need in your inbox';
}

$email_hint = ateg_option( 'footer_newsletter_placeholder' );
if ( ! $email_hint ) {
	$email_hint = 'Your email address';
}

$button_text = ateg_option( 'footer_newsletter_button' );
if ( ! $button_text ) {
	$button_text = 'Subscribe';
}
$footer_credit = ateg_option( 'footer_credit' );

$reseaux = [
	'instagram' => 'Instagram',
	'facebook'  => 'Facebook',
	'linkedin'  => 'LinkedIn',
];
?>

<footer class="site-footer">
	<div class="site-footer__inner">

		<div class="site-footer__contact">
			<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php
				if ( $logo_id ) {
					echo wp_get_attachment_image(
						(int) $logo_id,
						'medium',
						false,
						[ 'alt' => get_bloginfo( 'name' ) ]
					);
				} else {
					echo esc_html( get_bloginfo( 'name' ) );
				}
				?>
			</a>

			<?php if ( $email ) : ?>
				<p>
					Email :
					<a href="<?php echo esc_url( 'mailto:' . sanitize_email( $email ) ); ?>">
						<?php echo esc_html( $email ); ?>
					</a>
				</p>
			<?php endif; ?>

			<?php if ( $telephone ) : ?>
				<?php $telephone_link = preg_replace( '/[^0-9+]/', '', $telephone ); ?>
				<p>
					Call us :
					<a href="<?php echo esc_url( 'tel:' . $telephone_link ); ?>">
						<?php echo esc_html( $telephone ); ?>
					</a>
				</p>
			<?php endif; ?>

			<ul class="site-footer__social">
				<?php foreach ( $reseaux as $slug => $label ) : ?>
					<?php $url = ateg_option( 'reseau_' . $slug ); ?>

                    <?php if ( $url ) : ?>
                        <li>
                            <a
                                    href="<?php echo esc_url( $url ); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?php echo esc_attr( $label ); ?>"
                            >
                                <?php if ( 'instagram' === $slug ) : ?>
                                    <svg class="social-icon social-icon--instagram" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                                        <circle cx="12" cy="12" r="4"></circle>
                                        <circle class="icon-dot" cx="17.5" cy="6.5" r="1"></circle>
                                    </svg>
                                <?php elseif ( 'facebook' === $slug ) : ?>
                                    <svg class="social-icon social-icon--facebook" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M13.5 21v-8h2.8l.4-3h-3.2V8.1c0-.9.3-1.6 1.6-1.6h1.7V3.8c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.7V10H7v3h2.6v8h3.9z"></path>
                                    </svg>
                                <?php elseif ( 'linkedin' === $slug ) : ?>
                                    <svg class="social-icon social-icon--linkedin" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5.2 9H2v13h3.2V9zM3.6 2a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8zM22 14.5c0-3.5-.8-6.2-4.8-6.2-1.9 0-3.2 1-3.8 1.9V9h-3v13h3.1v-6.4c0-1.7.3-3.4 2.5-3.4s2.2 2 2.2 3.5V22h3.1v-7.5z"></path>
                                    </svg>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>

        <nav class="site-footer__navigation" aria-label="Footer">
            <h2>Menu</h2>
            <?php
            wp_nav_menu(
                    [
                            'theme_location' => 'footer',
                            'container'      => '',
                            'menu_class'     => 'site-footer__menu',
                            'fallback_cb'    => false,
                            'depth'          => 1,
                    ]
            );
            ?>
        </nav>

        <div class="site-footer__newsletter">
            <h2><?php echo esc_html( $newsletter ); ?></h2>

            <label class="screen-reader-text" for="footer-newsletter-email">
                <?php echo esc_html( $email_hint ); ?>
            </label>

            <div class="site-footer__form">
                <input
                        id="footer-newsletter-email"
                        type="email"
                        placeholder="<?php echo esc_attr( $email_hint ); ?>"
                >

                <button type="button">
                    <?php echo esc_html( $button_text ); ?>
                </button>
            </div>
        </div>
    </div>

    <p class="site-footer__copyright">
        Copyright © <?php echo esc_html( wp_date( 'Y' ) ?: '' ); ?>
        <?php if ( $footer_credit ) : ?>
            · <?php echo esc_html( $footer_credit ); ?>
        <?php endif; ?>
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>