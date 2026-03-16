<?php
/**
 * Template part: no posts found.
 *
 * @package Rentel
 */
?>

<section class="card card-body py-16 text-center">
	<h2 class="text-2xl font-bold text-gray-700 mb-3"><?php esc_html_e( 'Nothing Found', 'rentel' ); ?></h2>

	<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
		<p class="text-gray-500 mb-6">
			<?php
			printf(
				wp_kses(
					/* translators: 1: link to WP admin new post page. */
					__( 'Ready to publish your first post? <a href="%1$s" class="text-primary-600 hover:underline">Get started here</a>.', 'rentel' ),
					array( 'a' => array( 'href' => array(), 'class' => array() ) )
				),
				esc_url( admin_url( 'post-new.php' ) )
			);
			?>
		</p>
	<?php elseif ( is_search() ) : ?>
		<p class="text-gray-500 mb-6">
			<?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'rentel' ); ?>
		</p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<p class="text-gray-500 mb-6">
			<?php esc_html_e( 'It seems we cannot find what you are looking for. Perhaps searching can help.', 'rentel' ); ?>
		</p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</section>
