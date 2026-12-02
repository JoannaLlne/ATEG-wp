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
                    <?php esc_html_e( 'Email :', 'yogatheme' ); ?>
                    <a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
                </p>
            <?php endif; ?>

            <?php if ( $telephone ) : ?>
                <?php
                // On garde uniquement chiffres et "+" pour le lien tel: (sans espaces).
                $tel_lien = preg_replace( '/[^0-9+]/', '', $telephone );
                ?>
                <p>
                    <?php esc_html_e( 'Call us :', 'yogatheme' ); ?>
                    <a href="<?php echo esc_url( 'tel:' . $tel_lien ); ?>"><?php echo esc_html( $telephone ); ?></a>
                </p>
            <?php endif; ?>

            <ul class="site-footer__social">
                <?php foreach ( $reseaux as $slug => $nom ) : ?>
                    <?php
                    $url = yoga_option( 'reseau_' . $slug );
                    if ( ! $url ) {
                        continue; // Champ vide : on passe au réseau suivant.
                    }
                    ?>
                    <li>
                        <a href="<?php echo esc_url( $url ); ?>"
                           aria-label="<?php echo esc_attr( $nom ); ?>"
                           target="_blank" rel="noopener noreferrer">
                            <!-- Remplace ce commentaire par l'icône (même balisage que ton Twig) -->
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Colonne 2 : menu du pied de page -->
        <div class="site-footer__col site-footer__col--menu">
            <h2 class="site-footer__titre"><?php esc_html_e( 'Menu', 'yogatheme' ); ?></h2>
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

        <!-- Colonne 3 : newsletter (formulaire décoratif pour l'instant) -->
        <div class="site-footer__col site-footer__col--newsletter">
            <?php if ( $titre_nl ) : ?>
                <h2 class="site-footer__titre"><?php echo esc_html( $titre_nl ); ?></h2>
            <?php endif; ?>

            <!-- TODO étape 6 : brancher ce formulaire (plugin newsletter ou admin-post.php) -->
            <form class="newsletter-form" action="#" method="post">
                <label class="screen-reader-text" for="footer-newsletter-email">
                    <?php esc_html_e( 'Your email address', 'yogatheme' ); ?>
                </label>
                <input type="email" id="footer-newsletter-email" name="email" required
                       placeholder="<?php esc_attr_e( 'Your email address', 'yogatheme' ); ?>">
                <button type="submit" class="btn btn--accent">
                    <?php esc_html_e( 'Subscribe', 'yogatheme' ); ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Bas de page : copyright avec l'année automatique -->
    <p class="site-footer__copyright">
        <?php esc_html_e( 'Copyright ©', 'yogatheme' ); ?>
        <?php echo esc_html( wp_date( 'Y' ) ); ?><?php if ( $credit ) : ?>, <?php echo esc_html( $credit ); ?><?php endif; ?>
    </p>
</footer>

<?php wp_footer(); ?>
</body>
</html>