<?php
$logo_id       = ateg_option( 'logo' );
$email         = ateg_option( 'contact_email' );
$telephone     = ateg_option( 'contact_telephone' );
$newsletter    = ateg_option( 'footer_newsletter_titre' ) ?: 'Get the tips you need in your inbox';
$email_hint    = ateg_option( 'footer_newsletter_placeholder' ) ?: 'Your email address';
$button_text   = ateg_option( 'footer_newsletter_button' ) ?: 'Subscribe';
$footer_credit = ateg_option( 'footer_credit' );

$reseaux = array(
        'instagram' => 'Instagram',
        'facebook'  => 'Facebook',
        'linkedin'  => 'LinkedIn',
);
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
                            array( 'alt' => get_bloginfo( 'name' ) )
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
                                <?php echo esc_html( $label ); ?>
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
                    array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'site-footer__menu',
                            'fallback_cb'    => false,
                            'depth'          => 1,
                    )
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
        Copyright © <?php echo esc_html( wp_date( 'Y' ) ); ?>
        <?php if ( $footer_credit ) : ?>
            · <?php echo esc_html( $footer_credit ); ?>
        <?php endif; ?>
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>