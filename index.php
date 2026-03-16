<?php
/**
 * The main template file – fallback for all content types.
 *
 * @package Rentel
 */

get_header();
?>

<main id="primary" class="flex-1 section">
	<div class="site-container">

		<?php if ( have_posts() ) : ?>

			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header class="mb-10">
					<h1 class="text-4xl font-bold text-gray-900"><?php single_post_title(); ?></h1>
				</header>
			<?php endif; ?>

			<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

				<!-- Posts loop -->
				<div class="lg:col-span-2 space-y-8">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>

					<!-- Pagination -->
					<div class="mt-10">
						<?php
						the_posts_pagination(
							array(
								'mid_size'  => 2,
								'prev_text' => esc_html__( '&larr; Previous', 'rentel' ),
								'next_text' => esc_html__( 'Next &rarr;', 'rentel' ),
								'class'     => 'flex flex-wrap gap-2',
							)
						);
						?>
					</div>
				</div><!-- /posts -->

				<!-- Sidebar -->
				<aside class="lg:col-span-1">
					<?php get_sidebar(); ?>
				</aside>

			</div>

		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>

	</div>
</main><!-- #primary -->

<?php get_footer(); ?>
