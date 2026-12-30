<?php
/**
 * Configure les fonctionnalités, les menus et les styles du thème.
 *
 * @package ATEGTheme
 * @since 1.0.0
 */

// Sécurité : on bloque l'accès direct au fichier (hors WordPress).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Déclare ce que sait faire le thème.
 * Branché sur le hook "after_setup_theme" (après le chargement du thème).
 */
function ateg_setup_theme() : void {
	// WordPress gère lui-même la balise <title> de chaque page.
	add_theme_support( 'title-tag' );

	// Active les images mises en avant.
	add_theme_support( 'post-thumbnails' );

	// Génère du HTML5 moderne pour certains éléments natifs.
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script' ] );

	// Emplacements de menus : les clientes y affecteront leurs menus dans l'admin.
	register_nav_menus(
		[
			'primary' => __( 'Menu principal (en-tête)', 'ateg_theme' ),
			'footer'  => __( 'Menu du pied de page', 'ateg_theme' ),
		]
	);
}
add_action( 'after_setup_theme', 'ateg_setup_theme' );

/**
 * Charge les feuilles de style sur le site public.
 * Branché sur "wp_enqueue_scripts" (équivalent d'Encore / asset() dans Twig).
 */
function yoga_enqueue_assets() : void {
	// style.css : celui qui contient l'en-tête d'identification du thème.
	wp_enqueue_style(
		'yoga-style',
		get_stylesheet_uri(),
		[],
		wp_get_theme()->get( 'Version' )
	);

	// CSS repris de Symfony : ADAPTE le chemin au vrai nom de ton fichier dans assets/.
	$chemin_css = 'assets/css/style.css';
    $css_mtime    = filemtime( get_theme_file_path( $chemin_css ) );
    $css_version = false !== $css_mtime ? (string) $css_mtime : null;

	wp_enqueue_style(
		'yoga-main',
		get_theme_file_uri( $chemin_css ),
		[ 'yoga-style' ],
        $css_version
	);
}
add_action( 'wp_enqueue_scripts', 'yoga_enqueue_assets' );

/**
 * Charge les ressources visuelles de la page Services uniquement si nécessaire.
 */
function ateg_enqueue_services_assets() : void {
    if ( ! is_singular() ) {
        return;
    }

    $page = get_post();

    if ( ! $page || ! has_shortcode( $page->post_content, 'atg_services_page' ) ) {
        return;
    }

    $css_path = 'assets/css/services.css';
    $css_file = get_theme_file_path( $css_path );
    $css_version = file_exists( $css_file ) ? (string) filemtime( $css_file ) : wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'ateg-services-page',
        get_theme_file_uri( $css_path ),
        array( 'yoga-main' ),
        $css_version
    );

    $js_path = 'assets/js/services.js';
    $js_file = get_theme_file_path( $js_path );
    $js_version = file_exists( $js_file ) ? (string) filemtime( $js_file ) : wp_get_theme()->get( 'Version' );

    wp_enqueue_script(
        'ateg-services-page',
        get_theme_file_uri( $js_path ),
        array(),
        $js_version,
        true
    );

    wp_localize_script(
        'ateg-services-page',
        'atgServicesText',
        array(
            'oneService'   => 'service available',
            'manyServices' => 'services available',
        )
    );
}
add_action( 'wp_enqueue_scripts', 'ateg_enqueue_services_assets' );

/**
 * Charge le CSS de la page Expat Packages si son shortcode est présent.
 */
function ateg_enqueue_packages_assets(): void {
    if ( ! is_singular() ) {
        return;
    }

    $page = get_post();

    if ( ! $page || ! has_shortcode( $page->post_content, 'expat_packages' ) ) {
        return;
    }

    $css_path = 'assets/css/packages.css';
    $css_file = get_theme_file_path( $css_path );
    $version = file_exists( $css_file )
        ? (string) filemtime( $css_file )
        : wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'ateg-packages-page',
        get_theme_file_uri( $css_path ),
        array( 'yoga-main' ),
        $version
    );
}
add_action( 'wp_enqueue_scripts', 'ateg_enqueue_packages_assets' );
