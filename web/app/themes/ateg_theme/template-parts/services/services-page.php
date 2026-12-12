<?php
/**
 * Présentation de la page Services.
 * Les données sont préparées par le plugin ATEG Services.
 *
 * @package ATEGTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$page_id    = absint( $atg_services_view_data['page_id'] ?? 0 );
$categories = $atg_services_view_data['categories'] ?? array();
$periods    = $atg_services_view_data['periods'] ?? array();
$services   = $atg_services_view_data['services'] ?? array();
?>

    <section class="atg-service-page">
        <header class="atg-service-hero">
            <div class="atg-service-hero__text">

                <p class="atg-service-hero__eyebrow">
                    <?php
                    echo esc_html(
                            (string) get_field( 'services_eyebrow', $page_id )
                    );
                    ?>
                </p>

                <h1>
                    <?php
                    echo esc_html(
                            (string) get_field( 'services_title', $page_id )
                    );
                    ?>
                </h1>

                <p class="atg-service-hero__subtitle">
                    <?php
                    echo esc_html(
                            (string) get_field( 'services_subtitle', $page_id )
                    );
                    ?>
                </p>

                <div class="atg-service-hero__description">
                    <?php
                    $hero_description = get_field(
                            'services_description',
                            $page_id
                    );

                    if (
                            is_string( $hero_description )
                            && '' !== trim( $hero_description )
                    ) {
                        echo wp_kses_post( wpautop( $hero_description ) );
                    }
                    ?>
                </div>

                <div class="atg-service-benefits">
                    <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                        <?php
                        $icon = get_field(
                                'services_benefit_' . $i . '_icon',
                                $page_id
                        );
                        $text = get_field(
                                'services_benefit_' . $i . '_text',
                                $page_id
                        );

                        if ( ! is_string( $text ) || '' === trim( $text ) ) {
                            continue;
                        }
                        ?>

                        <div class="atg-service-benefit">
                            <?php if ( is_string( $icon ) && '' !== trim( $icon ) ) : ?>
                                <span
                                        class="atg-service-benefit__icon"
                                        aria-hidden="true"
                                ><?php echo esc_html( $icon ); ?></span>
                            <?php endif; ?>

                            <span><?php echo esc_html( $text ); ?></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="atg-service-hero__gallery">
                <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
                    <?php
                    $image = get_field(
                            'services_gallery_' . $i,
                            $page_id
                    );

                    if ( ! $image ) {
                        continue;
                    }
                    ?>

                    <div class="atg-service-hero__gallery-item">
                        <?php echo atg_service_image_html( $image, 'large' ); ?>
                    </div>
                <?php endfor; ?>
            </div>
        </header>

        <div class="atg-services">
            <div class="atg-services__heading">
                <h2>How can we help you?</h2>
                <p>Find the right service for your new life in France.</p>
            </div>

            <div class="atg-services__filters">
                <div class="atg-services__filter-group">
                    <h3>Categories</h3>

                    <div class="atg-services__options">
                        <?php foreach ( $categories as $category ) : ?>
                            <label class="atg-services__chip">
                                <input
                                        type="checkbox"
                                        data-filter-kind="category"
                                        value="<?php echo esc_attr( $category->term_id ); ?>"
                                >
                                <span><?php echo esc_html( $category->name ); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="atg-services__filter-group">
                    <h3>When do you need it?</h3>

                    <div class="atg-services__options">
                        <label class="atg-services__chip">
                            <input
                                    type="radio"
                                    name="service-timing"
                                    data-filter-kind="timing"
                                    value="all"
                                    checked
                            >
                            <span>All types</span>
                        </label>

                        <?php foreach ( $periods as $period ) : ?>
                            <label class="atg-services__chip">
                                <input
                                        type="radio"
                                        name="service-timing"
                                        data-filter-kind="timing"
                                        value="<?php echo esc_attr( $period->term_id ); ?>"
                                >
                                <span><?php echo esc_html( $period->name ); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="atg-services__actions">
                    <button class="atg-services__apply" type="button">
                        Apply filters
                    </button>
                    <button class="atg-services__clear" type="button">
                        Clear filters
                    </button>
                </div>
            </div>

            <p class="atg-services__count" aria-live="polite"></p>

            <div class="atg-services__grid">
                <?php foreach ( $services as $service ) : ?>
                    <?php
                    $category_ids = wp_get_post_terms(
                            $service->ID,
                            'service_category',
                            array( 'fields' => 'ids' )
                    );

                    $timing_ids = wp_get_post_terms(
                            $service->ID,
                            'service_timing',
                            array( 'fields' => 'ids' )
                    );

                    if ( is_wp_error( $category_ids ) ) {
                        $category_ids = array();
                    }

                    if ( is_wp_error( $timing_ids ) ) {
                        $timing_ids = array();
                    }

                    $service_title = get_field( 'service_title', $service->ID );
                    if ( ! is_string( $service_title ) || '' === trim( $service_title ) ) {
                        $service_title = get_the_title( $service );
                    }

                    $description = get_field( 'service_description', $service->ID );

                    if ( ! is_string( $description ) || '' === trim( wp_strip_all_tags( $description ) ) ) {
                        $description = $service->post_content;
                    }

                    $price    = get_field( 'service_price', $service->ID );
                    $image    = get_field( 'service_photo', $service->ID );
                    $included = get_field( 'service_includes', $service->ID );

                    $included_lines = is_string( $included )
                            ? preg_split( '/\r\n|\r|\n/', $included )
                            : array();

                    $included_lines = array_filter(
                            array_map( 'trim', $included_lines )
                    );
                    ?>

                    <article
                            class="atg-service-card"
                            data-categories="<?php echo esc_attr( implode( ',', array_map( 'absint', $category_ids ) ) ); ?>"
                            data-periods="<?php echo esc_attr( implode( ',', array_map( 'absint', $timing_ids ) ) ); ?>"
                    >
                        <?php if ( $image ) : ?>
                            <div class="atg-service-card__image">
                                <?php echo atg_service_image_html( $image, 'large' ); ?>
                            </div>
                        <?php endif; ?>

                        <div class="atg-service-card__body">
                            <h3>
                                <?php
                                echo esc_html(
                                        is_string( $service_title )
                                                ? $service_title
                                                : ''
                                );
                                ?>
                            </h3>

                            <?php if ( '' !== trim( wp_strip_all_tags( $description ) ) ) : ?>
                                <div class="atg-service-card__description">
                                    <?php echo wp_kses_post( $description ); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ( $included_lines ) : ?>
                                <p class="atg-service-card__includes-title">
                                    Includes:
                                </p>

                                <ul class="atg-service-card__includes">
                                    <?php foreach ( $included_lines as $item ) : ?>
                                        <li><?php echo esc_html( $item ); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <?php if ( is_numeric( $price ) ) : ?>
                                <p class="atg-service-card__price">
                                    From
                                    <?php
                                    echo esc_html(
                                            number_format_i18n(
                                                    (float) $price,
                                                    0
                                            )
                                    );
                                    ?>
                                    €
                                </p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <p class="atg-services__empty" hidden>
                No services match these filters.
            </p>
        </div>
    </section>

