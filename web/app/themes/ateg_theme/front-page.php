<?php
get_header();

$get_field_or_default = static function ( $field, $fallback ) {
	$value = get_field( $field );

	return $value ?: $fallback;
};

$hero_kicker = $get_field_or_default( 'hero_kicker', 'YOUR EXPAT PARTNER IN FRANCE' );
$hero_title = $get_field_or_default( 'hero_title', 'Moving to France doesn’t need to be so difficult.' );
$hero_description = $get_field_or_default( 'hero_description', 'The French bureaucratic system can be overwhelming, especially if you don’t have a high level of French. We’re here to take the hassle of the French administration process away from you!' );
$hero_primary_label = $get_field_or_default( 'hero_primary_label', 'Learn more' );
$hero_primary_url = $get_field_or_default( 'hero_primary_url', '#services' );
$hero_secondary_label = $get_field_or_default( 'hero_secondary_label', 'Contact' );
$hero_secondary_url = $get_field_or_default( 'hero_secondary_url', '#contact' );
$hero_image_id = get_field( 'hero_image', get_queried_object_id() );

// Background image section
$contact_background_id = get_field( 'contact_background_image' );
$contact_background_url = $contact_background_id
        ? wp_get_attachment_image_url( (int) $contact_background_id, 'full' )
        : '';

$newsletter_title = $get_field_or_default( 'home_newsletter_title', 'NEWSLETTER' );
$newsletter_text = $get_field_or_default( 'home_newsletter_text', 'Get practical visa updates, moving to France tips, French admin guidance and exclusive resources — straight to your inbox! Sign up to our Newsletter for FREE today.' );
$newsletter_placeholder = $get_field_or_default( 'home_newsletter_placeholder', 'Your email address' );
$newsletter_button = $get_field_or_default( 'home_newsletter_button', 'Subscribe' );

$services_eyebrow = $get_field_or_default( 'services_eyebrow', 'OUR SERVICES' );
$services_title = $get_field_or_default( 'services_title', 'Expat services to help you settle into France easier' );
$services_intro = $get_field_or_default( 'services_intro', 'We’re here to help with whatever your query is, from visa applications to general living advice. We’re here to answer your questions.' );

$services_button_label = $get_field_or_default( 'services_button_label', 'DISCOVER OUR SERVICES' );
$services_button_url = $get_field_or_default( 'services_button_url', '#services' );

$services = [
	[
		'icon'  => '▣',
		'title' => $get_field_or_default( 'service_visa_title', 'VISA & RESIDENCE' ),
		'text'  => $get_field_or_default( 'service_visa_text', 'We help you with your visa application and residence permit process.' ),
	],
	[
		'icon'  => '⌂',
		'title' => $get_field_or_default( 'service_daily_title', 'DAILY LIFE' ),
		'text'  => $get_field_or_default( 'service_daily_text', 'From bank accounts to utilities, we guide you through the practicalities.' ),
	],
	[
		'icon'  => '♟',
		'title' => $get_field_or_default( 'service_family_title', 'FAMILY' ),
		'text'  => $get_field_or_default( 'service_family_text', 'Support for your family, from schools to healthcare and beyond.' ),
	],
	[
		'icon'  => '◎',
		'title' => $get_field_or_default( 'service_translation_title', 'TRANSLATIONS' ),
		'text'  => $get_field_or_default( 'service_translation_text', 'We offer guided translations of documents and other requests.' ),
	],
];

$about_eyebrow = $get_field_or_default( 'about_eyebrow', 'ABOUT US' );
$about_title = $get_field_or_default( 'about_title', 'Hi, we’re Zoe & Vicky!' );
$about_text  = $get_field_or_default( 'about_text', 'Vicky and Zoe, the owners of Ask the Expat Girls, have lived in France for over ten years and know first-hand how tricky and overwhelming settling into a new country can be. We’ve set up this business to help other expats like us adapt to French life more easily!' );
$about_image_id  = get_field( 'about_image' );
$about_button_label = $get_field_or_default( 'about_button_label', 'LEARN MORE' );
$about_button_url = $get_field_or_default( 'about_button_url', '#contact' );

$contact_eyebrow = $get_field_or_default( 'contact_eyebrow', 'READY TO MOVE TO FRANCE?' );
$contact_title = $get_field_or_default( 'contact_title', 'We are here to help!' );
$contact_text = $get_field_or_default( 'contact_text', 'We will hold your hand every step of the way, and help you to get settled into France. Fill out a form to give us your information, and we’ll reach out to you.' );
$contact_label = $get_field_or_default( 'contact_button_label', 'Contact us' );
$contact_url = $get_field_or_default( 'contact_button_url', home_url( '/contact/' ) );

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
                    <?php if ( $hero_image_id ) : ?>
                        <?php echo wp_get_attachment_image( (int) $hero_image_id, 'large', false, array( 'class' => 'home-hero__image', 'loading' => 'eager' ) ); ?>
                    <?php else : ?>
                        <img class="home-hero__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/bg.jpg' ) ); ?>" alt="Basque country coast" fetchpriority="high">
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="home-newsletter" aria-labelledby="home-newsletter-title">
            <div class="home-newsletter__inner">
                <div class="home-newsletter__copy">
                    <h2 id="home-newsletter-title">
                        <?php echo esc_html( $newsletter_title ); ?>
                    </h2>
                    <p><?php echo esc_html( $newsletter_text ); ?></p>
                </div>

                <div class="home-newsletter__form">
                    <label class="screen-reader-text" for="home-newsletter-email">
                        <?php echo esc_html( $newsletter_placeholder ); ?>
                    </label>
                    <input id="home-newsletter-email" type="email" autocomplete="email" placeholder="<?php echo esc_attr( $newsletter_placeholder ); ?>">
                    <button type="button" disabled><?php echo esc_html( $newsletter_button ); ?></button>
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
                    <?php foreach ( $service_cards as $card ) : ?>
                        <article class="home-services__card">
                            <span class="home-services__icon" aria-hidden="true">
                                <i class="fa-solid <?php echo esc_attr( $card['icon'] ); ?>"></i>
                            </span>
                            <h3><?php echo esc_html( $card['title'] ); ?></h3>
                            <p><?php echo esc_html( $card['text'] ); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if ( $services_url ) : ?>
                    <a class="home-services__button" href="<?php echo esc_url( $services_url ); ?>">
                        Discover our services <span aria-hidden="true">→</span>
                    </a>
                <?php endif; ?>
            </div>
        </section>

        <section class="home-about" aria-labelledby="home-about-title">
            <div class="home-about__inner">
                <div class="home-about__media">
                    <?php if ( $about_image_id ) : ?>
                        <?php echo wp_get_attachment_image( (int) $about_image_id, 'large', false, array( 'class' => 'home-about__image', 'loading' => 'lazy' ) ); ?>
                    <?php else : ?>
                        <img class="home-about__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/ZoeVicky.jpg' ) ); ?>" alt="Vicky and Zoe from Ask the Expat Girls" loading="lazy">
                    <?php endif; ?>
                </div>

                <div class="home-about__content">
                    <p class="home-about__eyebrow"><?php echo esc_html( $about_eyebrow ); ?></p>
                    <h2 id="home-about-title"><?php echo esc_html( $about_title ); ?></h2>
                    <p class="home-about__text"><?php echo esc_html( $about_text ); ?></p>
                    <?php if ( $about_button_url ) : ?>
                        <a class="home-about__button" href="<?php echo esc_url( $about_button_url ); ?>">
                            <?php echo esc_html( $about_button_label ); ?> <span aria-hidden="true">→</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="home-contact" id="contact" aria-labelledby="home-contact-title" style="--home-contact-image: url('<?php echo esc_url( $contact_image_url ); ?>');">
            <div class="home-contact__inner">
                <p class="home-contact__eyebrow"><?php echo esc_html( $contact_eyebrow ); ?></p>
                <h2 id="home-contact-title"><?php echo esc_html( $contact_title ); ?></h2>
                <p class="home-contact__text"><?php echo esc_html( $contact_text ); ?></p>
                <?php if ( $contact_button_url ) : ?>
                    <a class="home-contact__button" href="<?php echo esc_url( $contact_button_url ); ?>">
                        <?php echo esc_html( $contact_button ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </section>
    </main>

<?php get_footer(); ?>
