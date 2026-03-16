<?php
/**
 * Template part: property / post card.
 *
 * @package Rentel
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'property-card flex flex-col' ); ?>>

	<!-- Thumbnail -->
	<a href="<?php the_permalink(); ?>" class="block overflow-hidden" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'rentel-property-thumb', array( 'class' => 'w-full h-52 object-cover transition-transform duration-300 hover:scale-105', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<div class="w-full h-52 bg-gray-200 flex items-center justify-center">
				<svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
					<polyline stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" points="9 22 9 12 15 12 15 22"/>
				</svg>
			</div>
		<?php endif; ?>
	</a>

	<!-- Card body -->
	<div class="card-body flex flex-col flex-1">

		<!-- Type badge -->
		<?php $badge = rentel_property_badge( get_the_ID() ); ?>
		<?php if ( $badge ) : ?>
		<div class="mb-2"><?php echo $badge; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

		<!-- Title -->
		<h2 class="text-lg font-semibold text-gray-900 mb-1 leading-snug">
			<a href="<?php the_permalink(); ?>" class="hover:text-primary-600 transition-colors no-underline text-gray-900">
				<?php the_title(); ?>
			</a>
		</h2>

		<!-- Excerpt -->
		<p class="text-sm text-gray-500 mb-4 flex-1 line-clamp-2">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
		</p>

		<!-- Price + CTA -->
		<div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
			<?php
			$price = rentel_get_property_price( get_the_ID() );
			if ( $price ) :
			?>
			<span class="text-primary-700 font-bold text-base"><?php echo esc_html( $price ); ?></span>
			<?php else : ?>
			<span class="text-gray-400 text-sm"><?php esc_html_e( 'Contact for price', 'rentel' ); ?></span>
			<?php endif; ?>

			<a href="<?php the_permalink(); ?>" class="text-sm font-semibold text-primary-600 hover:text-primary-800 transition-colors">
				<?php esc_html_e( 'View details &rarr;', 'rentel' ); ?>
			</a>
		</div>
	</div>

</article>
