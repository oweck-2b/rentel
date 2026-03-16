<?php
/**
 * The template for displaying all single posts.
 *
 * @package Rentel
 */

get_header();
?>

<main id="primary" class="flex-1 section">
	<div class="site-container">
		<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

			<!-- Post content -->
			<div class="lg:col-span-2">
				<?php
				while ( have_posts() ) :
					the_post();
				?>

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'card overflow-visible' ); ?>>

					<!-- Featured image -->
					<?php if ( has_post_thumbnail() ) : ?>
					<div class="mb-8">
						<?php the_post_thumbnail( 'rentel-property-hero', array( 'class' => 'w-full rounded-2xl object-cover max-h-96' ) ); ?>
					</div>
					<?php endif; ?>

					<div class="px-2">
						<!-- Meta -->
						<div class="flex flex-wrap items-center gap-3 mb-4 text-sm text-gray-500">
							<?php rentel_posted_on(); ?>
							<?php
							$price = rentel_get_property_price( get_the_ID() );
							if ( $price ) :
							?>
								<span class="badge-primary text-base font-semibold"><?php echo esc_html( $price ); ?></span>
							<?php endif; ?>
						</div>

						<!-- Title -->
						<h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6"><?php the_title(); ?></h1>

						<!-- Content -->
						<div class="prose prose-primary max-w-none text-gray-700 leading-relaxed">
							<?php
							the_content(
								sprintf(
									wp_kses(
										/* translators: %s: Post title. */
										__( 'Continue reading<span class="sr-only"> "%s"</span>', 'rentel' ),
										array( 'span' => array( 'class' => array() ) )
									),
									wp_kses_post( get_the_title() )
								)
							);
							?>
						</div>

						<!-- Page links -->
						<?php
						wp_link_pages(
							array(
								'before' => '<div class="page-links mt-6 text-sm text-gray-500">' . esc_html__( 'Pages:', 'rentel' ),
								'after'  => '</div>',
							)
						);
						?>

						<!-- Footer meta -->
						<footer class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap gap-3 text-sm">
							<?php rentel_entry_footer(); ?>
						</footer>
					</div>
				</article><!-- #post-<?php the_ID(); ?> -->

				<!-- Post navigation -->
				<nav class="mt-8 flex flex-col sm:flex-row justify-between gap-4">
					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="text-xs text-gray-400 uppercase tracking-wide">' . esc_html__( '&larr; Previous', 'rentel' ) . '</span><span class="text-gray-900 font-medium">%title</span>',
							'next_text' => '<span class="text-xs text-gray-400 uppercase tracking-wide text-right block">' . esc_html__( 'Next &rarr;', 'rentel' ) . '</span><span class="text-gray-900 font-medium text-right block">%title</span>',
							'class'     => 'w-full',
						)
					);
					?>
				</nav>

				<!-- Comments -->
				<?php if ( comments_open() || get_comments_number() ) : ?>
				<div class="mt-12">
					<?php comments_template(); ?>
				</div>
				<?php endif; ?>

				<?php endwhile; ?>
			</div><!-- /content -->

			<!-- Sidebar -->
			<aside class="lg:col-span-1">
				<?php get_sidebar(); ?>
			</aside>

		</div>
	</div>
</main><!-- #primary -->

<?php get_footer(); ?>
