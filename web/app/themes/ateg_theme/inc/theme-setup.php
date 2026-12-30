<?php
/**
 * Configuration de base du thème : fonctionnalités, menus, styles.
 */

// Sécurité : on bloque l'accès direct au fichier (hors WordPress).
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Déclare ce que sait faire le thème.
 * Branché sur le hook "after_setup_theme" (après le chargement du thème).
 */
function ateg_setup_theme() {
    // WordPress gère lui-même la balise <title> de chaque page.
    add_theme_support( 'title-tag' );

    // Active les images mises en avant.
    add_theme_support( 'post-thumbnails' );

    // Génère du HTML5 moderne pour certains éléments natifs.
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

    // Emplacements de menus : les clientes y affecteront leurs menus dans l'admin.
    register_nav_menus( array(
        'primary' => __( 'Menu principal (en-tête)', 'ateg_theme' ),
        'footer'  => __( 'Menu du pied de page', 'ateg_theme' ),
    ) );
}
add_action( 'after_setup_theme', 'ateg_setup_theme' );

/**
 * Point de chargement des feuilles CSS
 * Branché sur "wp_enqueue_scripts" (équivalent d'Encore / asset() dans Twig).
 */
function ateg_enqueue_assets() {
    wp_enqueue_style(
        'ateg-fonts',
        'https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600;700&family=Roboto:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    $base_path = 'assets/css/base.css';

    wp_enqueue_style(
        'ateg-base',
        get_theme_file_uri( $base_path ),
        array( 'ateg-fonts' ),
        (string) filemtime( get_theme_file_path( $base_path ) )
    );

    $menu_path = 'assets/js/menu.js';

    wp_enqueue_script(
        'ateg-menu',
        get_theme_file_uri( $menu_path ),
        array(),
        (string) filemtime( get_theme_file_path( $menu_path ) ),
        true
    );

    if ( is_front_page() ) {
        wp_enqueue_style(
            'ateg-icons',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css',
            array(),
            '7.3.1'
        );

        $home_path = 'assets/css/home.css';

        wp_enqueue_style(
            'ateg-home',
            get_theme_file_uri( $home_path ),
            array( 'ateg-base', 'ateg-icons' ),
            (string) filemtime( get_theme_file_path( $home_path ) )
        );
    }

    if ( is_page( 'about' ) ) {
        $about_path = 'assets/css/about.css';

        wp_enqueue_style(
            'ateg-about',
            get_theme_file_uri( $about_path ),
            array( 'ateg-base' ),
            (string) filemtime( get_theme_file_path( $about_path ) )
        );
    }

    if ( is_page( 'contact' ) ) {
        wp_enqueue_style(
            'ateg-icons',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css',
            array(),
            '7.3.1'
        );

        $contact_path = 'assets/css/contact.css';

        wp_enqueue_style(
            'ateg-contact',
            get_theme_file_uri( $contact_path ),
            array( 'ateg-base', 'ateg-icons' ),
            (string) filemtime( get_theme_file_path( $contact_path ) )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'ateg_enqueue_assets' );

/**
 * Charge les styles et le script de filtrage uniquement sur la page Services.
 */
function ateg_enqueue_services_assets(): void {
    if ( ! is_singular() ) {
        return;
    }

    $page = get_post();
    if ( ! $page || ! has_shortcode( $page->post_content, 'atg_services_page' ) ) {
        return;
    }

    $css_path = 'assets/css/services.css';
    $js_path  = 'assets/js/services.js';

    wp_enqueue_style(
        'ateg-services-page',
        get_theme_file_uri( $css_path ),
        array( 'ateg-base' ),
        (string) filemtime( get_theme_file_path( $css_path ) )
    );

    wp_enqueue_script(
        'ateg-services-page',
        get_theme_file_uri( $js_path ),
        array(),
        (string) filemtime( get_theme_file_path( $js_path ) ),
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
        array( 'ateg-base' ),
        $version
    );
}
add_action( 'wp_enqueue_scripts', 'ateg_enqueue_packages_assets' );

/**
 * Charge le style commun aux pages légales.
 */
function ateg_enqueue_legal_assets(): void {
    if ( ! is_page_template( 'page-legal.php' ) ) {
        return;
    }

    $css_path = 'assets/css/legal.css';
    $css_file = get_theme_file_path( $css_path );

    $version = file_exists( $css_file )
        ? (string) filemtime( $css_file )
        : wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'ateg-legal-page',
        get_theme_file_uri( $css_path ),
        array( 'ateg-base' ),
        $version
    );
}
add_action( 'wp_enqueue_scripts', 'ateg_enqueue_legal_assets' );

/**
 * Charge les styles des pages 404 et des aperçus de compte.
 */
function ateg_enqueue_utility_pages_assets(): void {
    if ( is_404() ) {
        $css_path = 'assets/css/404.css';

        wp_enqueue_style(
            'ateg-404',
            get_theme_file_uri( $css_path ),
            array( 'ateg-base' ),
            (string) filemtime( get_theme_file_path( $css_path ) )
        );

        return;
    }

    if (
        is_page_template( 'page-login.php' )
        || is_page_template( 'page-register.php' )
    ) {
        $css_path = 'assets/css/account.css';

        wp_enqueue_style(
            'ateg-account',
            get_theme_file_uri( $css_path ),
            array( 'ateg-base' ),
            (string) filemtime( get_theme_file_path( $css_path ) )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'ateg_enqueue_utility_pages_assets' );