<?php
get_header();

$hero_kicker           = get_field( 'hero_kicker' ) ?: 'YOUR EXPAT PARTNER IN FRANCE';
$hero_title            = get_field( 'hero_title' ) ?: 'Moving to France doesn’t need to be so difficult.';
$hero_description      = get_field( 'hero_description' ) ?: 'The French bureaucratic system can be overwhelming, especially if you don’t have a high level of French. We’re here to take the hassle of the French administration process away from you!';
$hero_primary_label    = get_field( 'hero_primary_label' ) ?: 'Learn more';
$hero_primary_url      = get_field( 'hero_primary_url' ) ?: '#services';
$hero_secondary_label  = get_field( 'hero_secondary_label' ) ?: 'Contact';
$hero_secondary_url    = get_field( 'hero_secondary_url' ) ?: '#contact';
$hero_image_id         = get_field( 'hero_image' );
?>

    <main id="primary" class="site-main">
        <section class="home-hero">
            <div class="home-hero__inner">
                <div class="home-hero__content">
                    <p class="home-hero__eyebrow">
                        <?php echo esc_html( $hero_kicker ); ?>
                    </p>

                    <h1 class="home-hero__title">
                        <?php echo esc_html( $hero_title ); ?>
                    </h1>

                    <p class="home-hero__description">
                        <?php echo esc_html( $hero_description ); ?>
                    </p>

                    <div class="home-hero__actions">
                        <a class="home-hero__button" href="<?php echo esc_url( $hero_primary_url ); ?>">
                            <?php echo esc_html( $hero_primary_label ); ?>
                        </a>

                        <a class="home-hero__button" href="<?php echo esc_url( $hero_secondary_url ); ?>">
                            <?php echo esc_html( $hero_secondary_label ); ?>
                        </a>
                    </div>
                </div>

                <div class="home-hero__media">
                    <?php
                    if ( $hero_image_id ) {
                        echo wp_get_attachment_image(
                            (int) $hero_image_id,
                            'large',
                            false,
                            array(
                                'class'   => 'home-hero__image',
                                'loading' => 'eager',
                            )
                        );
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

<?php get_footer(); ?>