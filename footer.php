<!-- ============================================================
     Site Footer
     ============================================================ -->
<footer id="colophon" class="bg-gray-900 text-gray-300 mt-auto">

	<!-- Footer widgets -->
	<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
	<div class="border-b border-gray-800">
		<div class="site-container py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
			<?php dynamic_sidebar( 'footer-1' ); ?>
		</div>
	</div>
	<?php endif; ?>

	<!-- Footer bottom bar -->
	<div class="site-container py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
		<p class="m-0">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white font-semibold hover:text-primary-400">
				<?php bloginfo( 'name' ); ?>
			</a>.
			<?php esc_html_e( 'All rights reserved.', 'rentel' ); ?>
		</p>

		<nav aria-label="<?php esc_attr_e( 'Footer menu', 'rentel' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_id'        => 'footer-menu',
					'container'      => false,
					'menu_class'     => 'flex flex-wrap gap-4 list-none m-0 p-0',
					'fallback_cb'    => false,
					'link_before'    => '<span class="hover:text-white transition-colors">',
					'link_after'     => '</span>',
				)
			);
			?>
		</nav>
	</div>
</footer><!-- #colophon -->

<?php wp_footer(); ?>
</body>
</html>
