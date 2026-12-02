<?php

/**
 * functions.php : point d'entrée du thème yogatheme.
 *
 * Ce fichier ne contient presque pas de code : il charge les fichiers du
 * dossier inc/, chacun ayant un rôle précis (réglages du thème, ACF...).
 */

// Sécurité : on bloque l'accès direct au fichier (hors WordPress).
if (!defined('ABSPATH')) {
    exit;
}

// Configuration de base : menus, styles, fonctionnalités du thème.
require_once get_theme_file_path('inc/theme-setup.php');

// Page d'options ACF « Réglages du site » et fonction yoga_option().
require_once get_theme_file_path('inc/acf-options.php');