<?php
declare(strict_types=1);

/**
 * Point d’entrée du thème Ask the Expat Girls.
 *
 * Charge les réglages du thème et les fonctions liées à ACF.
 *
 * @package ATEGTheme
 * @since 1.0.0
 */

// Sécurité : on bloque l'accès direct au fichier (hors WordPress).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Configuration de base : menus, styles, fonctionnalités du thème.
require_once get_theme_file_path( 'inc/theme-setup.php' );

// Page d'options ACF « Réglages du site » et fonction yoga_option().
require_once get_theme_file_path( 'inc/acf-options.php' );
