<?php
/**
 * Plugin Name: Ask The Expat Girls — Packages
 * Description: Gestion des services et packages expat, avec affichage par shortcode.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: expat-packages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Enregistre les types de contenu utilisés par la page Packages. */
function ateg_register_content_types(): void {
    $common_labels = array(
        'add_new_item'       => __( 'Ajouter', 'expat-packages' ),
        'edit_item'          => __( 'Modifier', 'expat-packages' ),
        'new_item'           => __( 'Nouveau', 'expat-packages' ),
        'view_item'          => __( 'Voir', 'expat-packages' ),
        'search_items'       => __( 'Rechercher', 'expat-packages' ),
        'not_found'          => __( 'Aucun résultat.', 'expat-packages' ),
        'not_found_in_trash' => __( 'Aucun élément dans la corbeille.', 'expat-packages' ),
    );


    register_post_type(
        'ateg_package',
        array(
            'labels'        => array_merge(
                $common_labels,
                array(
                    'name'          => __( 'Packages', 'expat-packages' ),
                    'singular_name' => __( 'Package', 'expat-packages' ),
                    'menu_name'     => __( 'Packages expat', 'expat-packages' ),
                )
            ),
            'public'        => true,
            'show_in_rest'  => true,
            'has_archive'   => false,
            'menu_icon'     => 'dashicons-screenoptions',
            'rewrite'       => array( 'slug' => 'expat-package' ),
            'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
            'map_meta_cap'  => true,
        )
    );

}
add_action( 'init', 'ateg_register_content_types' );

/** Ajoute les champs propres à un service ou un package. */
function ateg_add_meta_boxes(): void {
    add_meta_box(
        'ateg_package_details',
        __( 'Détails du package', 'expat-packages' ),
        'ateg_render_package_box',
        'ateg_package',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'ateg_add_meta_boxes' );


function ateg_render_package_box($post): void {
    wp_nonce_field( 'ateg_save_package', 'ateg_package_nonce' );
    $price = get_post_meta( $post->ID, '_ateg_price', true );
    $service_ids = array_map( 'absint', (array) get_post_meta( $post->ID, '_ateg_service_ids', true ) );
    $services = get_posts(
        array(
            'post_type'      => 'atg_service',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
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
    ?>
    <p>
        <label for="ateg_price"><strong><?php esc_html_e( 'Prix affiché', 'expat-packages' ); ?></strong></label><br>
        <input type="text" class="widefat" id="ateg_price" name="ateg_price" value="<?php echo esc_attr( $price ); ?>" placeholder="<?php esc_attr_e( 'À partir de 550 €', 'expat-packages' ); ?>">
    </p>
    <p><strong><?php esc_html_e( 'Services inclus', 'expat-packages' ); ?></strong></p>
    <p class="description"><?php esc_html_e( 'Cochez les services à afficher dans ce package. Le titre, la description et la photo se modifient dans la rubrique Services expat.', 'expat-packages' ); ?></p>
    <div class="ateg-service-picker">
        <?php if ( empty( $services ) ) : ?>
            <p><?php esc_html_e( 'Créez et publiez des services avant de les associer à un package.', 'expat-packages' ); ?></p>
        <?php else : ?>
            <?php foreach ( $services as $service ) : ?>
                <label>
                    <input type="checkbox" name="ateg_service_ids[]" value="<?php echo esc_attr( $service->ID ); ?>" <?php checked( in_array( $service->ID, $service_ids, true ) ); ?>>
                    <?php echo esc_html( get_the_title( $service ) ); ?>
                </label>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php
}

/** Enregistre uniquement les champs du type de contenu concerné. */
function ateg_save_meta($post_id): void {
    $post_type = get_post_type( $post_id );


    if ( 'ateg_package' === $post_type ) {
        if ( ! isset( $_POST['ateg_package_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ateg_package_nonce'] ) ), 'ateg_save_package' ) ) {
            return;
        }
        if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $price = isset( $_POST['ateg_price'] ) ? sanitize_text_field( wp_unslash( $_POST['ateg_price'] ) ) : '';
        update_post_meta( $post_id, '_ateg_price', $price );

        $service_ids = isset( $_POST['ateg_service_ids'] ) ? array_filter( array_map( 'absint', (array) wp_unslash( $_POST['ateg_service_ids'] ) ) ) : array();
        update_post_meta( $post_id, '_ateg_service_ids', $service_ids );
    }
}
add_action( 'save_post', 'ateg_save_meta' );

/** Rend la liste des packages publiés. À insérer dans une page avec [expat_packages]. */
function ateg_render_packages_shortcode(): string {
    $packages = get_posts(
        array(
            'post_type'      => 'ateg_package',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
        )
    );

    $contact_page = get_page_by_path( 'contact' );
    $ateg_packages_view_data = array(
        'packages'    => $packages,
        'contact_url' => $contact_page ? get_permalink( $contact_page ) : home_url( '/contact/' ),
    );

    $template = locate_template( 'template-parts/packages/packages-page.php' );
    if ( ! $template ) {
        return current_user_can( 'edit_themes' )
            ? '<p>Le fichier packages-page.php est introuvable dans le theme actif.</p>'
            : '';
    }

    ob_start();
    require $template;

    return (string) ob_get_clean();
}
add_shortcode( 'expat_packages', 'ateg_render_packages_shortcode' );

