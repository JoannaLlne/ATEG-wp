<?php
/** Service editor and admin behavior. */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function atg_service_title_editor_bridge( $hook_suffix ) {
    if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
        return;
    }

    $screen = get_current_screen();

    if ( ! $screen || 'atg_service' !== $screen->post_type ) {
        return;
    }

    wp_enqueue_script( 'wp-data' );
    wp_enqueue_script( 'wp-dom-ready' );

    $script = <<<'JS'
wp.domReady(function () {
	const titleField = document.querySelector(
		'.acf-field[data-name="service_title"] input[type="text"]'
	);

	if (!titleField || !window.wp || !wp.data) {
		return;
	}

	const syncTitle = function () {
		wp.data.dispatch('core/editor').editPost({
			title: titleField.value
		});
	};

	titleField.addEventListener('input', syncTitle);
	titleField.addEventListener('change', syncTitle);
	syncTitle();
});
JS;

    wp_add_inline_script( 'wp-dom-ready', $script, 'after' );
}
add_action( 'admin_enqueue_scripts', 'atg_service_title_editor_bridge' );

/**
 * Copie le titre ACF dans le titre WordPress interne.
 *
 * Le titre visible dans le formulaire reste le champ ACF "Service title".
 * WordPress conserve une copie interne pour l’administration et les tris.
 */
function atg_sync_service_title_from_acf( $post_id ) {
    static $is_syncing = false;

    if ( $is_syncing || ! is_numeric( $post_id ) ) {
        return;
    }

    $post_id = absint( $post_id );

    if (
            'atg_service' !== get_post_type( $post_id )
            || wp_is_post_revision( $post_id )
    ) {
        return;
    }

    $title = get_field( 'service_title', $post_id, false );

    if ( ! is_string( $title ) ) {
        return;
    }

    $title = sanitize_text_field( $title );

    if (
            '' === $title
            || $title === get_post_field( 'post_title', $post_id, 'raw' )
    ) {
        return;
    }

    $is_syncing = true;

    wp_update_post(
            array(
                    'ID'         => $post_id,
                    'post_title' => wp_slash( $title ),
            )
    );

    $is_syncing = false;
}
add_action( 'acf/save_post', 'atg_sync_service_title_from_acf', 20 );

/**
 * Ajoute une colonne indiquant si le service est archivé.
 */
function atg_service_admin_columns( $columns ) {
    $columns['atg_archived'] = 'Archived';

    return $columns;
}
add_filter( 'manage_atg_service_posts_columns', 'atg_service_admin_columns' );

function atg_service_admin_column_content( $column, $post_id ) {
    if ( 'atg_archived' !== $column ) {
        return;
    }

    if ( ! function_exists( 'get_field' ) ) {
        return;
    }

    echo get_field( 'service_archived', $post_id ) ? 'Yes' : 'No';
}
add_action( 'manage_atg_service_posts_custom_column', 'atg_service_admin_column_content', 10, 2 );


add_filter(
        'use_block_editor_for_post_type',
        static function ( $use_block_editor, $post_type ) {
            if ( 'atg_service' === $post_type ) {
                return false;
            }

            return $use_block_editor;
        },
        10,
        2
);
