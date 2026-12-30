<?php
get_header();

while ( have_posts() ) :
    the_post();

    $subtitle    = get_field( 'about_subtitle' );
    $intro       = get_field( 'about_intro' );
    $story       = get_field( 'about_story' );
    $portrait_id = (int) get_field( 'about_portrait' );
    $closing     = get_field( 'about_closing' );

    $contact_page = get_page_by_path( 'contact' );
    ?>

    <main id="primary" class="about-page">
        <section class="about-page__presentation">
            <div class="about-page__row">
                <div class="about-page__text">
                    <h1><?php the_title(); ?></h1>

                    <?php if ( $subtitle ) : ?>
                        <h2><?php echo esc_html( $subtitle ); ?></h2>
                    <?php endif; ?>

                    <?php if ( $intro ) : ?>
                        <div class="about-page__prose">
                            <?php echo wp_kses_post( $intro ); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="about-page__media">
                    <?php if ( $portrait_id ) : ?>
                        <?php
                        echo wp_get_attachment_image(
                            $portrait_id,
                            'large',
                            false,
                            array(
                                'class'   => 'about-page__image',
                                'loading' => 'lazy',
                            )
                        );
                        ?>
                    <?php else : ?>
                        <img
                            class="about-page__image"
                            src="<?php echo esc_url( get_theme_file_uri( 'assets/images/ZoeVicky.jpg' ) ); ?>"
                            alt="Vicky and Zoe from Ask the Expat Girls"
                            loading="lazy"
                        >
                    <?php endif; ?>
                </div>
            </div>

            <div class="about-page__row about-page__row--second">
                <div class="about-page__media">
                    <?php if ( $portrait_id ) : ?>
                        <?php
                        echo wp_get_attachment_image(
                            $portrait_id,
                            'large',
                            false,
                            array(
                                'class'   => 'about-page__image',
                                'loading' => 'lazy',
                            )
                        );
                        ?>
                    <?php else : ?>
                        <img
                            class="about-page__image"
                            src="<?php echo esc_url( get_theme_file_uri( 'assets/images/ZoeVicky.jpg' ) ); ?>"
                            alt="Vicky and Zoe from Ask the Expat Girls"
                            loading="lazy"
                        >
                    <?php endif; ?>
                </div>

                <div class="about-page__text">
                    <?php if ( $story ) : ?>
                        <div class="about-page__prose">
                            <?php echo wp_kses_post( $story ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $contact_page ) : ?>
                        <p class="about-page__contact">
                            Got a question?
                            <a href="<?php echo esc_url( get_permalink( $contact_page ) ); ?>">
                                Ask the Expat Girls!
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <?php if ( $closing ) : ?>
            <section class="about-page__closing">
                <div class="about-page__heart" aria-hidden="true">
                    <span></span><span>♡</span><span></span>
                </div>
                <h2><?php echo esc_html( $closing ); ?></h2>
            </section>
        <?php endif; ?>
    </main>

<?php
endwhile;

get_footer();