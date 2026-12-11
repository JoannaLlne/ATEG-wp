<?php
/**
 * Modèle de secours du thème.
 *
 * Affiche les contenus WordPress avec la boucle principale.
 *
 * @package ATEGTheme
 * @since 1.0.0
 */

get_header(); ?>

	<main class="site-main">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
                $page_content = get_post_field( 'post_content', get_the_ID() );

                $is_custom_landing_page =
                        has_shortcode( $page_content, 'atg_services_page' )
                        || has_shortcode( $page_content, 'expat_packages' );
				?>
				<article <?php post_class(); ?>>
                    <?php if ( ! $is_custom_landing_page ) : ?>
                        <h1><?php the_title(); ?></h1>
                    <?php endif; ?>					<div>
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p>Aucun contenu à afficher.</p>
		<?php endif; ?>
	</main>

<?php get_footer(); ?>