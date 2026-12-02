<?php
/**
 * En-tête du site : balises HTML, logo et navigation principale.
 *
 * @package ATEGTheme
 * @since 1.0.0
 */

// Réglages globaux saisis dans « Réglages du site ».
$logo_id       = ateg_option( 'logo' );
$bouton_header = ateg_option( 'header_bouton' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">

	<!-- Logo : lien vers l'accueil -->
	<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php if ( $logo_id ) : ?>
			<?php
			echo wp_get_attachment_image(
				$logo_id,
				'medium',
				false,
				array( 'alt' => get_bloginfo( 'name' ) )
			);
			?>
		<?php else : ?>
			<?php bloginfo( 'name' ); ?>
		<?php endif; ?>
	</a>

	<!-- Menu principal : géré dans Apparence → Menus -->
	<nav class="site-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'yogatheme' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-nav__list',
				'fallback_cb'    => false,
			)
		);
		?>
	</nav>

	<!-- Bouton de droite (« Login ») : affiché seulement s'il est rempli -->
	<?php
	$header_target = ! empty( $bouton_header['target'] )
			? $bouton_header['target'] : '_self';

	if ( ! empty( $bouton_header['url'] ) ) :
		?>
		<a class="btn btn--outline site-header__bouton" href="<?php echo esc_url( $bouton_header['url'] ); ?>"
			target="<?php echo esc_attr( $header_target ); ?>"
		<?php echo esc_html( $bouton_header['title'] ); ?>
		</a>
	<?php endif; ?>

</header>