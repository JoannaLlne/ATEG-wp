<?php
/** Service post type and taxonomies. */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Enregistre le type de contenu Service et les taxonomies des filtres.
 */
function atg_register_services() {
    register_post_type(
            'atg_service',
            array(
                    'labels' => array(
                            'name'          => 'Services',
                            'singular_name' => 'Service',
                            'add_new_item'  => 'Ajouter un service',
                            'edit_item'     => 'Modifier le service',
                            'all_items'     => 'Tous les services',
                    ),
                    'public'       => true,
                    'show_in_rest' => true,
                    'menu_icon'    => 'dashicons-screenoptions',
                    'has_archive'  => false,
                    'rewrite'      => array( 'slug' => 'expat-service' ),

                // Le titre est saisi dans ACF. La description reste l’éditeur WordPress.
                    'supports' => array( 'title', 'editor', 'excerpt' ),
            )
    );


    register_taxonomy(
            'service_category',
            'atg_service',
            array(
                    'labels' => array(
                            'name'          => 'Catégories de services',
                            'singular_name' => 'Catégorie de service',
                    ),
                    'public'            => true,
                    'hierarchical'      => true,
                    'show_admin_column' => true,
                    'show_in_rest'      => true,

                // La sélection se fait dans le champ Taxonomy d’ACF.
                    'meta_box_cb' => false,
            )
    );

    register_taxonomy(
            'service_timing',
            'atg_service',
            array(
                    'labels' => array(
                            'name'          => 'Périodes des services',
                            'singular_name' => 'Période du service',
                    ),
                    'public'            => true,
                    'hierarchical'      => false,
                    'show_admin_column' => true,
                    'show_in_rest'      => true,

                // La sélection se fait dans le champ Taxonomy d’ACF.
                    'meta_box_cb' => false,
            )
    );

    $default_periods = array(
            'Before moving to France',
            'After arriving in France',
    );

    foreach ( $default_periods as $period ) {
        if ( ! term_exists( $period, 'service_timing' ) ) {
            wp_insert_term( $period, 'service_timing' );
        }
    }
}
add_action( 'init', 'atg_register_services' );
