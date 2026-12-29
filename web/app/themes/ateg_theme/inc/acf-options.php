<?php
/**
 * Fournit l’accès aux réglages partagés du site enregistrés avec ACF.
 *
 * @package ATEGTheme
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renvoie l'ID de la page « Réglages du site » (0 si elle est introuvable).
 *
 * "static" garde le résultat en mémoire : la recherche en base ne se fait
 * qu'une fois par chargement de page, même si on appelle la fonction 20 fois.
 */
function ateg_reglages_id(): int {
	static $id = null;

	if ( null === $id ) {
		$page = get_page_by_path( 'reglages-du-site' );
		$id   = $page ? (int) $page->ID : 0;
	}

	return $id;
}

/**
 * Lit un champ des réglages globaux.
 * Renvoie null si ACF est inactif ou si la page est introuvable :
 * le site ne plante pas, il affiche simplement moins de choses.
 *
 * @param string $nom Nom (slug) du champ ACF.
 */
function ateg_option( string $nom ): mixed {
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}

	$id = ateg_reglages_id();
	if ( ! $id ) {
		return null;
	}

	// Pour une page « classique », get_field() attend l'ID de la page en 2e argument.
	return get_field( $nom, $id );
}
