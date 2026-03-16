<?php
/**
 * Template part: generic post content (list view).
 *
 * @package Rentel
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'card flex flex-col sm:flex-row overflow-hidden' ); ?>>

	<!-- Thumbnail -->
	<?php if ( has_post_thumbnail() ) : ?>
	<a href="<?php the_permalink(); ?>" class="shrink-0 block sm:w-56" tabindex="-1" aria-hidden="true">
		<?php the_post_thumbnail( 'rentel-property-thumb', array( 'class' => 'w-full h-48 sm:h-full object-cover', 'loading' => 'lazy' ) ); ?>
	</a>
	<?php endif; ?>

	<!-- Content -->
	<div class="card-body flex flex-col flex-1">
		<header class="mb-3">
			<div class="flex flex-wrap items-center gap-2 mb-2 text-xs text-gray-400">
				<?php rentel_posted_on(); ?>
			</div>
			<h2 class="text-xl font-semibold text-gray-900">
				<a href="<?php the_permalink(); ?>" class="hover:text-primary-600 transition-colors no-underline text-gray-900">
					<?php the_title(); ?>
				</a>
			</h2>
		</header>

		<p class="text-gray-500 text-sm mb-4 flex-1">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?>
		</p>

		<footer class="mt-auto">
			<a href="<?php the_permalink(); ?>" class="btn-primary text-sm">
				<?php esc_html_e( 'Read more', 'rentel' ); ?>
			</a>
		</footer>
	</div>

</article>
