<?php
/**
 * The front page template.
 *
 * @package Rentel
 */

get_header();
?>

<main id="primary" class="flex-1">

	<!-- ============================================================
	     Hero Section
	     ============================================================ -->
	<section class="relative bg-primary-900 text-white overflow-hidden">
		<!-- Background overlay -->
		<div class="absolute inset-0 bg-gradient-to-br from-primary-900 via-primary-800 to-primary-700 opacity-90"></div>

		<div class="relative site-container py-24 lg:py-32 text-center">
			<h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 tracking-tight">
				<?php esc_html_e( 'Find Your Perfect Rental', 'rentel' ); ?>
			</h1>
			<p class="text-lg sm:text-xl text-primary-100 mb-10 max-w-2xl mx-auto">
				<?php esc_html_e( 'Browse hundreds of verified rental properties. Apartments, houses, and more — all in one place.', 'rentel' ); ?>
			</p>

			<!-- Search bar -->
			<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="max-w-2xl mx-auto flex flex-col sm:flex-row gap-3">
				<label for="hero-search" class="sr-only"><?php esc_html_e( 'Search properties', 'rentel' ); ?></label>
				<input
					id="hero-search"
					type="search"
					name="s"
					placeholder="<?php esc_attr_e( 'Search by city, neighbourhood, or address…', 'rentel' ); ?>"
					value="<?php echo esc_attr( get_search_query() ); ?>"
					class="flex-1 form-input text-gray-900 text-base py-3"
				>
				<button type="submit" class="btn-primary py-3 px-8 text-base whitespace-nowrap">
					<?php esc_html_e( 'Search', 'rentel' ); ?>
				</button>
			</form>
		</div>
	</section><!-- /hero -->

	<!-- ============================================================
	     Features strip
	     ============================================================ -->
	<section class="bg-white border-b border-gray-100">
		<div class="site-container py-10 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">

			<div class="flex flex-col items-center gap-3">
				<div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center">
					<!-- Icon: shield-check -->
					<svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
					</svg>
				</div>
				<h3 class="font-semibold text-gray-900"><?php esc_html_e( 'Verified Listings', 'rentel' ); ?></h3>
				<p class="text-sm text-gray-500"><?php esc_html_e( 'Every property is reviewed before going live.', 'rentel' ); ?></p>
			</div>

			<div class="flex flex-col items-center gap-3">
				<div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center">
					<!-- Icon: lightning-bolt -->
					<svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
					</svg>
				</div>
				<h3 class="font-semibold text-gray-900"><?php esc_html_e( 'Instant Booking', 'rentel' ); ?></h3>
				<p class="text-sm text-gray-500"><?php esc_html_e( 'Book a viewing or apply online in minutes.', 'rentel' ); ?></p>
			</div>

			<div class="flex flex-col items-center gap-3">
				<div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center">
					<!-- Icon: support -->
					<svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
					</svg>
				</div>
				<h3 class="font-semibold text-gray-900"><?php esc_html_e( '24/7 Support', 'rentel' ); ?></h3>
				<p class="text-sm text-gray-500"><?php esc_html_e( 'Our team is always here to help you.', 'rentel' ); ?></p>
			</div>

		</div>
	</section><!-- /features -->

	<!-- ============================================================
	     Featured Listings
	     ============================================================ -->
	<section class="section bg-gray-50">
		<div class="site-container">
			<div class="flex items-end justify-between mb-10">
				<div>
					<p class="text-sm font-semibold text-primary-600 uppercase tracking-widest mb-1"><?php esc_html_e( 'Hand-picked for you', 'rentel' ); ?></p>
					<h2 class="text-3xl font-bold text-gray-900"><?php esc_html_e( 'Featured Properties', 'rentel' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" class="btn-outline hidden sm:inline-flex text-sm">
					<?php esc_html_e( 'View all', 'rentel' ); ?>
				</a>
			</div>

			<?php
			$sticky_posts = get_option( 'sticky_posts', array() );

			if ( ! empty( $sticky_posts ) ) {
				$featured_query = new WP_Query(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => 6,
						'post__in'            => $sticky_posts,
						'ignore_sticky_posts' => true,
					)
				);
			} else {
				// No stickies — show the latest posts.
				$featured_query = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 6,
					)
				);
			}
			?>

			<?php if ( $featured_query->have_posts() ) : ?>
			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
				<?php
				while ( $featured_query->have_posts() ) :
					$featured_query->the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php else : ?>
			<p class="text-gray-500 text-center py-12"><?php esc_html_e( 'No listings found.', 'rentel' ); ?></p>
			<?php endif; ?>

			<div class="text-center mt-10 sm:hidden">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" class="btn-outline">
					<?php esc_html_e( 'View all listings', 'rentel' ); ?>
				</a>
			</div>
		</div>
	</section><!-- /featured listings -->

	<!-- ============================================================
	     Call to Action
	     ============================================================ -->
	<section class="bg-primary-700 text-white">
		<div class="site-container py-16 text-center">
			<h2 class="text-3xl font-bold mb-4"><?php esc_html_e( 'Ready to list your property?', 'rentel' ); ?></h2>
			<p class="text-primary-100 mb-8 max-w-xl mx-auto">
				<?php esc_html_e( 'Join thousands of landlords who trust Rentel to connect them with great tenants.', 'rentel' ); ?>
			</p>
			<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn bg-white text-primary-700 hover:bg-primary-50 focus:ring-white text-base px-8 py-3">
				<?php esc_html_e( 'Get Started for Free', 'rentel' ); ?>
			</a>
		</div>
	</section><!-- /cta -->

	<?php
	// If a static front page is set, also render its content.
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			if ( get_the_content() ) :
			?>
			<section class="section bg-white">
				<div class="site-container prose max-w-3xl mx-auto">
					<?php the_content(); ?>
				</div>
			</section>
			<?php
			endif;
		endwhile;
	endif;
	?>

</main><!-- #primary -->

<?php get_footer(); ?>
