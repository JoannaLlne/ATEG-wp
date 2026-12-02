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
function yoga_setup_theme() {
    // WordPress gère lui-même la balise <title> de chaque page.
    add_theme_support( 'title-tag' );

    // Active les images mises en avant.
    add_theme_support( 'post-thumbnails' );

    // Génère du HTML5 moderne pour certains éléments natifs.
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

    // Emplacements de menus : les clientes y affecteront leurs menus dans l'admin.
    register_nav_menus( array(
        'primary' => __( 'Menu principal (en-tête)', 'yogatheme' ),
        'footer'  => __( 'Menu du pied de page', 'yogatheme' ),
    ) );
}
add_action( 'after_setup_theme', 'yoga_setup_theme' );

/**
 * Charge les feuilles de style sur le site public.
 * Branché sur "wp_enqueue_scripts" (équivalent d'Encore / asset() dans Twig).
 */
function yoga_enqueue_assets() {
    // style.css : celui qui contient l'en-tête d'identification du thème.
    wp_enqueue_style(
        'yoga-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );

    // CSS repris de Symfony : ADAPTE le chemin au vrai nom de ton fichier dans assets/.
    $chemin_css = 'assets/css/style.css';
    wp_enqueue_style(
        'yoga-main',
        get_theme_file_uri( $chemin_css ),
        array( 'yoga-style' ),
        filemtime( get_theme_file_path( $chemin_css ) )
    );
}
add_action( 'wp_enqueue_scripts', 'yoga_enqueue_assets' );