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

$newsletter_title       = get_field( 'home_newsletter_title' ) ?: 'NEWSLETTER';
$newsletter_text        = get_field( 'home_newsletter_text' ) ?: 'Get practical visa updates, moving to France tips, French admin guidance and exclusive resources — straight to your inbox! Sign up to our Newsletter for FREE today.';
$newsletter_placeholder = get_field( 'home_newsletter_placeholder' ) ?: 'Your email address';
$newsletter_button      = get_field( 'home_newsletter_button' ) ?: 'Subscribe';

$services_eyebrow = get_field( 'services_eyebrow' ) ?: 'OUR SERVICES';
$services_title  = get_field( 'services_title' ) ?: 'Expat services to help you settle into France easier';
$services_intro  = get_field( 'services_intro' ) ?: 'We’re here to help with whatever your query is, from visa applications to general living advice. We’re here to answer your questions.';

$services_button_label = get_field( 'services_button_label' ) ?: 'DISCOVER OUR SERVICES';
$services_button_url   = get_field( 'services_button_url' ) ?: '#services';

$services = array(
        array(
                'icon'  => '▣',
                'title' => get_field( 'service_visa_title' ) ?: 'VISA & RESIDENCE',
                'text'  => get_field( 'service_visa_text' ) ?: 'We help you with your visa application and residence permit process.',
        ),
        array(
                'icon'  => '⌂',
                'title' => get_field( 'service_daily_title' ) ?: 'DAILY LIFE',
                'text'  => get_field( 'service_daily_text' ) ?: 'From bank accounts to utilities, we guide you through the practicalities.',
        ),
        array(
                'icon'  => '♟',
                'title' => get_field( 'service_family_title' ) ?: 'FAMILY',
                'text'  => get_field( 'service_family_text' ) ?: 'Support for your family, from schools to healthcare and beyond.',
        ),
        array(
                'icon'  => '◎',
                'title' => get_field( 'service_translation_title' ) ?: 'TRANSLATIONS',
                'text'  => get_field( 'service_translation_text' ) ?: 'We offer guided translations of documents and other requests.',
        ),
);

$about_eyebrow     = get_field( 'about_eyebrow' ) ?: 'ABOUT US';
$about_title       = get_field( 'about_title' ) ?: 'Hi, we’re Zoe & Vicky!';
$about_text        = get_field( 'about_text' ) ?: 'Vicky and Zoe, the owners of Ask the Expat Girls, have lived in France for over ten years and know first-hand how tricky and overwhelming settling into a new country can be. We’ve set up this business to help other expats like us adapt to French life more easily!';
$about_image_id    = get_field( 'about_image' );
$about_button_label = get_field( 'about_button_label' ) ?: 'LEARN MORE';
$about_button_url   = get_field( 'about_button_url' ) ?: '#contact';

$contact_eyebrow = get_field( 'contact_eyebrow' ) ?: 'READY TO MOVE TO FRANCE?';
$contact_title   = get_field( 'contact_title' ) ?: 'We are here to help!';
$contact_text    = get_field( 'contact_text' ) ?: 'We will hold your hand every step of the way, and help you to get settled into France. Fill out a form to give us your information, and we’ll reach out to you.';
$contact_label   = get_field( 'contact_button_label' ) ?: 'Contact us';
$contact_url     = get_field( 'contact_button_url' ) ?: home_url( '/contact/' );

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

        <section class="home-newsletter">
            <div class="home-newsletter__inner">
                <div class="home-newsletter__copy">
                    <h2><?php echo esc_html( $newsletter_title ); ?></h2>
                    <p><?php echo esc_html( $newsletter_text ); ?></p>
                </div>

                <div class="home-newsletter__form">
                    <label class="screen-reader-text" for="home-newsletter-email">
                        <?php echo esc_html( $newsletter_placeholder ); ?>
                    </label>

                    <input
                            id="home-newsletter-email"
                            type="email"
                            placeholder="<?php echo esc_attr( $newsletter_placeholder ); ?>"
                    >

                    <button type="button">
                        <?php echo esc_html( $newsletter_button ); ?>
                    </button>
                </div>
            </div>
        </section>


        <section class="home-services" id="services">
            <div class="home-services__inner">
                <header class="home-services__heading">
                    <p class="home-services__eyebrow">
                        <?php echo esc_html( $services_eyebrow ); ?>
                    </p>

                    <h2><?php echo esc_html( $services_title ); ?></h2>

                    <p class="home-services__intro">
                        <?php echo esc_html( $services_intro ); ?>
                    </p>
                </header>

                <div class="home-services__grid">
                    <?php foreach ( $services as $service ) : ?>
                        <article class="home-services__card">
                    <span class="home-services__icon" aria-hidden="true">
                        <?php echo esc_html( $service['icon'] ); ?>
                    </span>

                            <h3><?php echo esc_html( $service['title'] ); ?></h3>

                            <p><?php echo esc_html( $service['text'] ); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <a class="home-services__button" href="<?php echo esc_url( $services_button_url ); ?>">
                    <?php echo esc_html( $services_button_label ); ?>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>

        <section class="home-about">
            <div class="home-about__inner">
                <div class="home-about__media">
                    <?php
                    if ( $about_image_id ) {
                        echo wp_get_attachment_image(
                                (int) $about_image_id,
                                'large',
                                false,
                                array( 'class' => 'home-about__image' )
                        );
                    }
                    ?>
                </div>

                <div class="home-about__content">
                    <p class="home-about__eyebrow">
                        <?php echo esc_html( $about_eyebrow ); ?>
                    </p>

                    <h2><?php echo esc_html( $about_title ); ?></h2>

                    <p class="home-about__text">
                        <?php echo esc_html( $about_text ); ?>
                    </p>

                    <a class="home-about__button" href="<?php echo esc_url( $about_button_url ); ?>">
                        <?php echo esc_html( $about_button_label ); ?>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="home-contact">
            <div class="home-contact__inner">
                <p class="home-contact__eyebrow">
                    <?php echo esc_html( $contact_eyebrow ); ?>
                </p>

                <h2><?php echo esc_html( $contact_title ); ?></h2>

                <p class="home-contact__text">
                    <?php echo esc_html( $contact_text ); ?>
                </p>

                <a class="home-contact__button" href="<?php echo esc_url( $contact_url ); ?>">
                    <?php echo esc_html( $contact_label ); ?>
                </a>
            </div>
        </section>

    </main>

<?php get_footer(); ?>