<?php
/**
 * Plugin Name: Ask The Expat Girls – Services
 * Description: Gestion des services et des données de la page Services.
 * Version: 1.0.0
 * Text Domain: atg-services
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ATG_SERVICES_VERSION', '1.0.0' );

require_once __DIR__ . '/includes/services-content.php';
require_once __DIR__ . '/includes/services-admin.php';
require_once __DIR__ . '/includes/services-shortcode.php';

/**
 * Rafraîchit les permaliens à l’activation et à la désactivation.
 */
function atg_services_activate() {
    atg_register_services();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'atg_services_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
