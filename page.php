<?php
/**
 * The template for displaying all pages.
 *
 * @package Rentel
 */

get_header();
?>

<main id="primary" class="flex-1 section">
	<div class="site-container">

		<?php while ( have_posts() ) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-w-4xl mx-auto' ); ?>>

			<!-- Page header -->
			<header class="mb-10 text-center">
				<h1 class="text-4xl font-bold text-gray-900"><?php the_title(); ?></h1>
			</header>

			<!-- Featured image -->
			<?php if ( has_post_thumbnail() ) : ?>
			<div class="mb-10">
				<?php the_post_thumbnail( 'full', array( 'class' => 'w-full rounded-2xl max-h-80 object-cover' ) ); ?>
			</div>
			<?php endif; ?>

			<!-- Content -->
			<div class="prose prose-primary max-w-none text-gray-700 leading-relaxed">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="page-links mt-6">' . esc_html__( 'Pages:', 'rentel' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<footer class="mt-8">
				<?php rentel_edit_link(); ?>
			</footer>

		</article>

		<!-- Comments -->
		<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="max-w-4xl mx-auto mt-12">
			<?php comments_template(); ?>
		</div>
		<?php endif; ?>

		<?php endwhile; ?>
	</div>
</main><!-- #primary -->

<?php get_footer(); ?>
