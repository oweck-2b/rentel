<?php
/**
 * The template for displaying search results pages.
 *
 * @package Rentel
 */

get_header();
?>

<main id="primary" class="flex-1 section">
	<div class="site-container">

		<header class="mb-10">
			<h1 class="text-4xl font-bold text-gray-900 mb-2">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search Results for: %s', 'rentel' ),
					'<span class="text-primary-600">' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>

		<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

			<!-- Results -->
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
				<div class="card card-body py-16 text-center">
					<p class="text-2xl text-gray-400 mb-4"><?php esc_html_e( 'Nothing found', 'rentel' ); ?></p>
					<p class="text-gray-500 mb-8"><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'rentel' ); ?></p>
					<?php get_search_form(); ?>
				</div>
				<?php endif; ?>
			</div>

			<!-- Sidebar -->
			<aside class="lg:col-span-1">
				<?php get_sidebar(); ?>
			</aside>
		</div>
	</div>
</main><!-- #primary -->

<?php get_footer(); ?>
