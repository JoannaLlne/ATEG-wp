<?php
/**
 * Shortcode and data preparation for the Services page.
 *
 * @package ATGServices
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Transforme un champ image ACF en image HTML WordPress.
 * Le champ ACF doit retourner un tableau d’image ou un ID.
 */
function atg_service_image_html( $image, $size = 'large' ) {
    if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
        return wp_get_attachment_image( (int) $image['ID'], $size, false, array( 'loading' => 'lazy' ) );
    }

    if ( is_numeric( $image ) ) {
        return wp_get_attachment_image( (int) $image, $size, false, array( 'loading' => 'lazy' ) );
    }

    return '';
}

/**
 * Prépare les données et délègue le rendu au thème actif.
 * Utilisation sur la page Services : [atg_services_page]
 */
function atg_services_page_shortcode() {
    if ( ! function_exists( 'get_field' ) ) {
        return current_user_can( 'manage_options' )
            ? '<p>Active ACF pour afficher les champs de la page Services.</p>'
            : '';
    }

    $categories = get_terms(
        array(
            'taxonomy'   => 'service_category',
            'hide_empty' => false,
        )
    );

    $periods = get_terms(
        array(
            'taxonomy'   => 'service_timing',
            'hide_empty' => false,
        )
    );

    if ( is_wp_error( $categories ) || is_wp_error( $periods ) ) {
        return '';
    }

    $services = get_posts(
        array(
            'post_type'      => 'atg_service',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => array(
                'menu_order' => 'ASC',
                'title'      => 'ASC',
            ),
            'meta_query'     => array(
                'relation' => 'OR',
                array(
                    'key'     => 'service_archived',
                    'compare' => 'NOT EXISTS',
                ),
                array(
                    'key'     => 'service_archived',
                    'value'   => '1',
                    'compare' => '!=',
                ),
            ),
        )
    );

    $atg_services_view_data = array(
        'page_id'    => get_queried_object_id(),
        'categories' => $categories,
        'periods'    => $periods,
        'services'   => $services,
    );

    $template = locate_template( 'template-parts/services/services-page.php' );

    if ( ! $template ) {
        return current_user_can( 'manage_options' )
            ? '<p>Le modèle de la page Services est introuvable dans le thème actif.</p>'
            : '';
    }

    ob_start();
    require $template;

    return ob_get_clean();
}
add_shortcode( 'atg_services_page', 'atg_services_page_shortcode' );
