<?php
/**
 * Package cards rendered by the ATEG Packages shortcode.
 *
 * @package ATEGTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$view_data   = isset( $ateg_packages_view_data ) && is_array( $ateg_packages_view_data )
    ? $ateg_packages_view_data
    : array();
$packages    = $view_data['packages'] ?? array();
$contact_url = $view_data['contact_url'] ?? home_url( '/contact/' );
$page_title  = 'Packages';

if ( function_exists( 'get_field' ) ) {
    $custom_title = get_field( 'packages_title', get_queried_object_id() );
    if ( is_string( $custom_title ) && '' !== trim( $custom_title ) ) {
        $page_title = $custom_title;
    }
}
?>
<section class="ateg-package-page" aria-label="<?php echo esc_attr( $page_title ); ?>">
    <header class="ateg-package-page__header">
        <h1 class="ateg-package-page__title"><?php echo esc_html( $page_title ); ?></h1>
    </header>

    <div class="ateg-packages">
        <?php foreach ( $packages as $package ) : ?>
            <?php
            $service_ids = array_map(
                'absint',
                (array) get_post_meta( $package->ID, '_ateg_service_ids', true )
            );
            $services = $service_ids
                ? get_posts(
                    array(
                        'post_type'      => 'atg_service',
                        'post_status'    => 'publish',
                        'post__in'       => $service_ids,
                        'posts_per_page' => -1,
                        'orderby'        => 'post__in',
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
                )
                : array();
            $description = get_the_excerpt( $package );
            $price       = get_post_meta( $package->ID, '_ateg_price', true );
            ?>
            <article class="ateg-package-card">
                <?php if ( has_post_thumbnail( $package ) ) : ?>
                    <div class="ateg-package-card__image">
                        <?php echo get_the_post_thumbnail( $package, 'large', array( 'loading' => 'lazy' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="ateg-package-card__body">
                    <p class="ateg-eyebrow">Package expat</p>
                    <h2><?php echo esc_html( get_the_title( $package ) ); ?></h2>

                    <?php if ( $description ) : ?>
                        <p class="ateg-package-card__description"><?php echo esc_html( $description ); ?></p>
                    <?php endif; ?>

                    <?php if ( $services ) : ?>
                        <h3 class="ateg-eyebrow">Inclus</h3>
                        <ul class="ateg-package-services">
                            <?php foreach ( $services as $service ) : ?>
                                <li><?php echo esc_html( get_the_title( $service ) ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <a class="ateg-package-card__cta" href="<?php echo esc_url( $contact_url ); ?>">
                        Nous contacter <span aria-hidden="true">→</span>
                    </a>

                    <?php if ( $price ) : ?>
                        <p class="ateg-package-card__price"><?php echo esc_html( $price ); ?></p>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
