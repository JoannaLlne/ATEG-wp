<?php
get_header();

$hero_kicker           = get_field( 'hero_kicker' ) ?: 'Une chaîne d’entraide, tout simplement';
$hero_title_first      = get_field( 'hero_title_first' ) ?: 'Chaque animal mérite';
$hero_title_highlight  = get_field( 'hero_title_highlight' ) ?: 'une seconde chance.';
$hero_description      = get_field( 'hero_description' ) ?: 'Un animal en détresse ? Un compagnon à adopter ? Trouvons ensemble la bonne personne et la bonne structure pour l’aider.';
$hero_primary_label    = get_field( 'hero_primary_label' ) ?: 'Signaler un animal';
$hero_primary_url      = get_field( 'hero_primary_url' ) ?: '#agir';
$hero_secondary_label = get_field( 'hero_secondary_label' ) ?: 'Découvrir les adoptions';
$hero_secondary_url   = get_field( 'hero_secondary_url' ) ?: '#adopter';
$hero_proof            = get_field( 'hero_proof' ) ?: 'Particuliers, refuges et associations, réunis pour agir.';

$hero_image_id         = get_field( 'hero_image' );
$hero_caption_label    = get_field( 'hero_caption_label' ) ?: 'Une nouvelle histoire commence';
$hero_caption_title    = get_field( 'hero_caption_title' ) ?: 'Un foyer, ça change tout.';
$hero_badge_title      = get_field( 'hero_badge_title' ) ?: '♡ Chaque geste compte';
$hero_badge_text       = get_field( 'hero_badge_text' ) ?: 'Signaler · accueillir · adopter';
$hero_float_title      = get_field( 'hero_float_title' ) ?: 'Une communauté qui veille';
$hero_float_text       = get_field( 'hero_float_text' ) ?: 'À chaque animal, une chance d’être aidé.';
?>

    <main id="primary">
        <section class="wrap hero">
            <div class="hero-copy">
            <span class="pill">
                <i class="dot"></i>
                <?php echo esc_html( $hero_kicker ); ?>
            </span>

                <h1>
                    <?php echo esc_html( $hero_title_first ); ?>
                    <em><?php echo esc_html( $hero_title_highlight ); ?></em>
                </h1>

                <p class="lead"><?php echo esc_html( $hero_description ); ?></p>

                <div class="ctas">
                    <a class="btn coral" href="<?php echo esc_url( $hero_primary_url ); ?>">
                        <?php echo esc_html( $hero_primary_label ); ?>
                        <span class="arrow">→</span>
                    </a>

                    <a class="btn outline" href="<?php echo esc_url( $hero_secondary_url ); ?>">
                        <?php echo esc_html( $hero_secondary_label ); ?>
                    </a>
                </div>

                <div class="social-proof">
                    <div class="faces" aria-hidden="true">
                        <i>🐾</i><i>🐕</i><i>🐈</i>
                    </div>
                    <span><?php echo esc_html( $hero_proof ); ?></span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-photo">
                    <?php
                    if ( $hero_image_id ) {
                        echo wp_get_attachment_image(
                            (int) $hero_image_id,
                            'large',
                            false,
                            array( 'loading' => 'eager' )
                        );
                    }
                    ?>

                    <div class="caption">
                        <small><?php echo esc_html( $hero_caption_label ); ?></small>
                        <strong><?php echo esc_html( $hero_caption_title ); ?></strong>
                    </div>
                </div>

                <div class="badge">
                    <b><?php echo esc_html( $hero_badge_title ); ?></b>
                    <?php echo esc_html( $hero_badge_text ); ?>
                </div>

                <div class="float">
                    <strong>♡</strong>
                    <span>
                    <b><?php echo esc_html( $hero_float_title ); ?></b>
                    <?php echo esc_html( $hero_float_text ); ?>
                </span>
                </div>
            </div>
        </section>
    </main>

<?php get_footer(); ?>