<?php
/**
 * Pied de page : coordonnées, menu, newsletter, copyright.
 * Équivalent Twig : le bas de base.html.twig.
 */

// Réglages globaux.
$logo_id   = ateg_option( 'logo' );
$email     = ateg_option( 'contact_email' );
$telephone = ateg_option( 'contact_telephone' );
$titre_nl  = ateg_option( 'footer_newsletter_titre' );
$email_hint = ateg_option( 'footer_newsletter_placeholder' ) ?: 'Your email address';
$button_text = ateg_option( 'footer_newsletter_button' ) ?: 'Subscribe';
$credit    = ateg_option( 'footer_credit' );

// Réseaux sociaux : slug du champ ACF => nom affiché pour les lecteurs d'écran.
$reseaux = array(
    'instagram' => 'Instagram',
    'facebook'  => 'Facebook',
    'linkedin'  => 'LinkedIn',
);
?>

<footer class="site-footer">
    <div class="site-footer__inner">

        <!-- Colonne 1 : logo + coordonnées + réseaux -->
        <div class="site-footer__col site-footer__col--contact">

            <?php if ( $logo_id ) : ?>
                <?php echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'site-footer__logo' ) ); ?>
            <?php endif; ?>

            <?php if ( $email ) : ?>
                <p>
                    <?php esc_html_e( 'Email :', 'ateg_theme' ); ?>
                    <a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
                </p>
            <?php endif; ?>

            <?php if ( $telephone ) : ?>
                <?php
                // On garde uniquement chiffres et "+" pour le lien tel: (sans espaces).
                $tel_lien = preg_replace( '/[^0-9+]/', '', $telephone );
                ?>
                <p>
                    <?php esc_html_e( 'Call us :', 'ateg_theme' ); ?>
                    <a href="<?php echo esc_url( 'tel:' . $tel_lien ); ?>"><?php echo esc_html( $telephone ); ?></a>
                </p>
            <?php endif; ?>

            <ul class="site-footer__social">
                <?php foreach ( $reseaux as $slug => $nom ) : ?>
                    <?php
                    $url = ateg_option( 'reseau_' . $slug );

                    if ( ! $url ) {
                        continue; // Champ vide : on passe au réseau suivant.
                    }
                    ?>
                    <li>
                        <a href="<?php echo esc_url( $url ); ?>"
                           aria-label="<?php echo esc_attr( $nom ); ?>"
                           target="_blank" rel="noopener noreferrer">
                            <?php if ( 'instagram' === $slug ) : ?>
                                <svg class="site-footer__social-icon site-footer__social-icon--instagram" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                                    <circle cx="12" cy="12" r="4"></circle>
                                    <circle cx="17.5" cy="6.5" r="1"></circle>
                                </svg>
                            <?php elseif ( 'facebook' === $slug ) : ?>
                                <svg class="site-footer__social-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M13.5 21v-8h2.8l.4-3h-3.2V8.1c0-.9.3-1.6 1.6-1.6h1.7V3.8c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.7V10H7v3h2.6v8h3.9z"></path>
                                </svg>
                            <?php elseif ( 'linkedin' === $slug ) : ?>
                                <svg class="site-footer__social-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M5.2 9H2v13h3.2V9zM3.6 2a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8zM22 14.5c0-3.5-.8-6.2-4.8-6.2-1.9 0-3.2 1-3.8 1.9V9h-3v13h3.1v-6.4c0-1.7.3-3.4 2.5-3.4s2.2 2 2.2 3.5V22h3.1v-7.5z"></path>
                                </svg>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Colonne 2 : menu du pied de page -->
        <div class="site-footer__col site-footer__col--menu">
            <h2 class="site-footer__titre"><?php esc_html_e( 'Menu', 'ateg_theme' ); ?></h2>
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'site-footer__menu',
                'fallback_cb'    => false,
                'depth'          => 1,
            ) );
            ?>
        </div>

        <!-- Colonne 3 : newsletter, inscription à raccorder ultérieurement -->
        <div class="site-footer__col site-footer__col--newsletter">
            <?php if ( $titre_nl ) : ?>
                <h2 class="site-footer__titre"><?php echo esc_html( $titre_nl ); ?></h2>
            <?php endif; ?>

            <div class="newsletter-form">
                <label class="screen-reader-text" for="footer-newsletter-email">
                    <?php echo esc_html( $email_hint ); ?>
                </label>
                <input type="email" id="footer-newsletter-email" autocomplete="email"
                       placeholder="<?php echo esc_attr( $email_hint ); ?>">
                <button type="button" class="btn btn--accent" disabled>
                    <?php echo esc_html( $button_text ); ?>
                </button>
            </div>
        </div>
    </div>

    <!-- Bas de page : copyright avec l'année automatique -->
    <p class="site-footer__copyright">
        <?php esc_html_e( 'Copyright ©', 'ateg_theme' ); ?>
        <?php echo esc_html( wp_date( 'Y' ) ); ?><?php if ( $credit ) : ?>, <?php echo esc_html( $credit ); ?><?php endif; ?>
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
