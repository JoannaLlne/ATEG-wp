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
				?>
				<article <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<div>
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p>Aucun contenu à afficher.</p>
		<?php endif; ?>
	</main>

<?php get_footer(); ?>