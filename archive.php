<?php
/**
 * The template for displaying archive pages.
 *
 * @package Rentel
 */

get_header();
?>

<main id="primary" class="flex-1 section">
	<div class="site-container">

		<!-- Archive header -->
		<header class="mb-10">
			<?php the_archive_title( '<h1 class="text-4xl font-bold text-gray-900 mb-2">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="text-gray-500 text-lg">', '</div>' ); ?>
		</header>

		<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

			<!-- Posts grid -->
			<div class="lg:col-span-2">
				<?php if ( have_posts() ) : ?>

				<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>

				<!-- Pagination -->
				<div class="mt-10">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( '&larr; Previous', 'rentel' ),
							'next_text' => esc_html__( 'Next &rarr;', 'rentel' ),
						)
					);
					?>
				</div>

				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>
			</div><!-- /posts -->

			<!-- Sidebar -->
			<aside class="lg:col-span-1">
				<?php get_sidebar(); ?>
			</aside>

		</div>
	</div>
</main><!-- #primary -->

<?php get_footer(); ?>
