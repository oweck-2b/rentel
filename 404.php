<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Rentel
 */

get_header();
?>

<main id="primary" class="flex-1 flex items-center section">
	<div class="site-container text-center max-w-2xl mx-auto">

		<p class="text-8xl font-black text-primary-200 select-none mb-4">404</p>
		<h1 class="text-4xl font-bold text-gray-900 mb-4">
			<?php esc_html_e( 'Page Not Found', 'rentel' ); ?>
		</h1>
		<p class="text-gray-500 text-lg mb-10">
			<?php esc_html_e( "Oops! The page you're looking for doesn't exist or has been moved.", 'rentel' ); ?>
		</p>

		<div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">
				<?php esc_html_e( '&larr; Back to Home', 'rentel' ); ?>
			</a>
			<a href="<?php echo esc_url( home_url( '/listings' ) ); ?>" class="btn-outline">
				<?php esc_html_e( 'Browse Listings', 'rentel' ); ?>
			</a>
		</div>

		<!-- Search widget -->
		<div class="card card-body max-w-md mx-auto">
			<p class="text-sm text-gray-500 mb-3"><?php esc_html_e( 'Or try searching:', 'rentel' ); ?></p>
			<?php get_search_form(); ?>
		</div>

	</div>
</main><!-- #primary -->

<?php get_footer(); ?>
