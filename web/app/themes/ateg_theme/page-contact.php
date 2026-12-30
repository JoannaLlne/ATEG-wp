<?php
get_header();

while ( have_posts() ) :
    the_post();

    $email = sanitize_email( (string) ateg_option( 'contact_email' ) );
    $phone = trim( (string) ateg_option( 'contact_telephone' ) );
    $phone_link = preg_replace( '/[^0-9+]/', '', $phone );

    $social_links = array(
        'instagram' => array(
            'label' => 'Instagram',
            'icon'  => 'fa-square-instagram',
        ),
        'facebook' => array(
            'label' => 'Facebook',
            'icon'  => 'fa-square-facebook',
        ),
        'linkedin' => array(
            'label' => 'LinkedIn',
            'icon'  => 'fa-linkedin',
        ),
    );

    $opening_days  = get_field( 'contact_opening_days' ) ?: 'Monday – Friday';
    $opening_hours = get_field( 'contact_opening_hours' ) ?: '9am – 7pm';
    $help_text     = get_field( 'contact_help_text' )
        ?: "Tell us about your situation and what you need help with. We'll be happy to guide you.";
    ?>

    <main id="primary" class="contact-page">
        <div class="contact-page__inner">

            <section class="contact-page__details">
                <p class="contact-page__eyebrow">Get in touch</p>
                <h1><?php the_title(); ?></h1>

                <div class="contact-page__intro">
                    <?php the_content(); ?>
                </div>

                <div class="contact-page__information">
                    <?php if ( $phone ) : ?>
                        <div class="contact-page__item">
                            <span class="contact-page__icon" aria-hidden="true">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <div>
                                <h2>Phone / WhatsApp</h2>
                                <a href="<?php echo esc_url( 'tel:' . $phone_link ); ?>">
                                    <?php echo esc_html( $phone ); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $email ) : ?>
                        <div class="contact-page__item">
                            <span class="contact-page__icon" aria-hidden="true">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <div>
                                <h2>Email</h2>
                                <a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
                                    <?php echo esc_html( $email ); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="contact-page__item">
                        <span class="contact-page__icon" aria-hidden="true">
                            <i class="fa-regular fa-calendar"></i>
                        </span>
                        <div>
                            <h2>Opening hours</h2>
                            <p>
                                <?php echo esc_html( $opening_days ); ?><br>
                                <?php echo esc_html( $opening_hours ); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="contact-page__social">
                    <h2>Follow us on social media for some tips</h2>

                    <div class="contact-page__social-links">
                        <?php foreach ( $social_links as $slug => $network ) : ?>
                            <?php $url = ateg_option( 'reseau_' . $slug ); ?>

                            <?php if ( $url ) : ?>
                                <a
                                    href="<?php echo esc_url( $url ); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?php echo esc_attr( $network['label'] ); ?>"
                                >
                                    <i class="fa-brands <?php echo esc_attr( $network['icon'] ); ?>" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <p class="contact-page__note"><?php echo esc_html( $help_text ); ?></p>
            </section>

            <section class="contact-page__form-preview" aria-labelledby="contact-form-title">
                <p class="contact-page__eyebrow">Send us a message</p>
                <h2 id="contact-form-title">How can we help?</h2>

                <!-- Aperçu visuel uniquement : aucun formulaire n'est envoyé. -->
                <fieldset disabled>
                    <div class="contact-page__fields">
                        <label for="contact-first-name">
                            First name
                            <input id="contact-first-name" type="text">
                        </label>

                        <label for="contact-last-name">
                            Last name
                            <input id="contact-last-name" type="text">
                        </label>

                        <label class="contact-page__field-wide" for="contact-email">
                            Email
                            <input id="contact-email" type="email">
                        </label>

                        <label for="contact-nationality">
                            Nationality
                            <input id="contact-nationality" type="text">
                        </label>

                        <label for="contact-situation">
                            Your situation
                            <input id="contact-situation" type="text">
                        </label>

                        <label class="contact-page__field-wide" for="contact-reason">
                            What do you need help with?
                            <input id="contact-reason" type="text">
                        </label>

                        <label class="contact-page__field-wide" for="contact-message">
                            Additional information
                            <textarea id="contact-message" rows="5"></textarea>
                        </label>
                    </div>

                    <button type="button" disabled>Submit</button>
                </fieldset>

                <?php if ( $email ) : ?>
                    <p class="contact-page__alternative">
                        You can contact us now at
                        <a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
                            <?php echo esc_html( $email ); ?>
                        </a>.
                    </p>
                <?php endif; ?>
            </section>

        </div>
    </main>

<?php
endwhile;

get_footer();