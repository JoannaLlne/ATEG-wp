<?php
/**
 * Présentation de la page Expat Packages.
 * Les packages et l'URL de contact sont fournis par le plugin.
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
$page_id     = get_queried_object_id();

// Valeurs de secours pour que la page reste lisible tant que les champs ACF sont vides.
$get_page_text = static function ( string $name, string $fallback ) use ( $page_id ): string {
    if ( ! function_exists( 'get_field' ) ) {
        return $fallback;
    }

    $value = get_field( $name, $page_id );

    return is_string( $value ) && '' !== trim( $value )
            ? $value
            : $fallback;
};

$eyebrow = $get_page_text( 'packages_eyebrow', 'Personalized expat support' );
$title = $get_page_text( 'packages_title', 'Expat Packages' );
$subtitle = $get_page_text(
        'packages_subtitle',
        'A simpler way to settle into your new life in France.'
);
$intro = $get_page_text(
        'packages_intro',
        'Below is an overview of our packages. We are happy to adapt our support to your individual needs.'
);
$note_eyebrow = $get_page_text( 'packages_note_eyebrow', 'Tailored to you' );
$note_title = $get_page_text( 'packages_note_title', 'Every move is different.' );
$note_text = $get_page_text(
        'packages_note_text',
        'We can adapt the support to your individual needs and provide additional assistance where needed.'
);

$hero_image_id = function_exists( 'get_field' )
        ? absint( get_field( 'packages_hero_image', $page_id ) )
        : 0;
?>

<section class="ateg-package-page" aria-labelledby="ateg-package-page-title">
    <div class="ateg-package-page__container">
        <header class="ateg-package-hero">
            <div class="ateg-package-hero__content">
                <p class="ateg-package-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>

                <h1 id="ateg-package-page-title"><?php echo esc_html( $title ); ?></h1>

                <h2 class="ateg-package-hero__subtitle">
                    <?php echo esc_html( $subtitle ); ?>
                </h2>

                <div class="ateg-package-hero__intro">
                    <?php echo wp_kses_post( wpautop( $intro ) ); ?>
                </div>
            </div>

            <?php if ( $hero_image_id ) : ?>
                <div class="ateg-package-hero__image-wrap">
                    <div class="ateg-package-hero__image">
                        <?php
                        echo wp_get_attachment_image(
                                $hero_image_id,
                                'large',
                                false,
                                array( 'loading' => 'eager' )
                        );
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </header>
    </div>

    <section class="ateg-package-note" aria-labelledby="ateg-package-note-title">
        <div class="ateg-package-note__inner">
            <div class="ateg-package-note__heading">
                <p><?php echo esc_html( $note_eyebrow ); ?></p>
                <h2 id="ateg-package-note-title"><?php echo esc_html( $note_title ); ?></h2>
            </div>

            <div class="ateg-package-note__text">
                <?php echo wp_kses_post( wpautop( $note_text ) ); ?>
            </div>
        </div>
    </section>

    <div class="ateg-package-page__container">
        <section class="ateg-package-results" aria-label="Available packages">
            <?php if ( empty( $packages ) ) : ?>
                <p>Our packages are coming soon.</p>
            <?php else : ?>
                <div class="ateg-package-list">
                    <?php foreach ( $packages as $package ) : ?>
                        <?php
                        $service_ids = array_filter(
                                array_map(
                                        'absint',
                                        (array) get_post_meta( $package->ID, '_ateg_service_ids', true )
                                )
                        );

                        $services = $service_ids
                                ? get_posts(
                                        array(
                                                'post_type'      => 'atg_service',
                                                'post_status'    => 'publish',
                                                'post__in'       => $service_ids,
                                                'posts_per_page' => -1,
                                                'orderby'        => 'post__in',
                                        )
                                )
                                : array();

                        $description = get_post_field( 'post_content', $package->ID );
                        $price = get_post_meta( $package->ID, '_ateg_price', true );
                        ?>

                        <article class="ateg-package-card">
                            <div class="ateg-package-card__image">
                                <?php if ( has_post_thumbnail( $package ) ) : ?>
                                    <?php
                                    echo get_the_post_thumbnail(
                                            $package,
                                            'large',
                                            array( 'loading' => 'lazy' )
                                    );
                                    ?>
                                <?php endif; ?>
                            </div>

                            <div class="ateg-package-card__body">
                                <p class="ateg-package-card__eyebrow">Expat package</p>
                                <h3><?php echo esc_html( get_the_title( $package ) ); ?></h3>

                                <?php if ( is_string( $description ) && '' !== trim( $description ) ) : ?>
                                    <div class="ateg-package-card__description">
                                        <?php
                                        echo wp_kses_post(
                                                apply_filters( 'the_content', $description )
                                        );
                                        ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ( $services ) : ?>
                                    <ul class="ateg-package-card__services">
                                        <?php foreach ( $services as $service ) : ?>
                                            <li><?php echo esc_html( get_the_title( $service ) ); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <p class="ateg-package-card__price">
                                    <?php
                                    echo '' !== trim( (string) $price )
                                            ? esc_html( (string) $price )
                                            : 'On request';
                                    ?>
                                </p>

                                <a class="ateg-package-card__button" href="<?php echo esc_url( $contact_url ); ?>">
                                    Get in touch <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</section>