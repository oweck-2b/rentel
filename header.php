<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'min-h-screen flex flex-col bg-gray-50' ); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 btn-primary z-50" href="#primary">
	<?php esc_html_e( 'Skip to content', 'rentel' ); ?>
</a>

<!-- ============================================================
     Site Header
     ============================================================ -->
<header id="masthead" class="sticky top-0 z-40 bg-white shadow-sm">
	<div class="site-container flex items-center justify-between h-16">

		<!-- Logo / Site title -->
		<div class="site-branding flex items-center gap-3">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xl font-bold text-primary-700 hover:text-primary-900 no-underline">
					<?php bloginfo( 'name' ); ?>
				</a>
				<?php
				$description = get_bloginfo( 'description', 'display' );
				if ( $description ) :
				?>
					<p class="site-description sr-only"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div><!-- .site-branding -->

		<!-- Desktop navigation -->
		<nav id="site-navigation" class="hidden md:flex items-center gap-1" aria-label="<?php esc_attr_e( 'Primary menu', 'rentel' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'menu_class'     => 'flex items-center gap-1 list-none m-0 p-0',
					'fallback_cb'    => false,
					'link_before'    => '<span class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition-colors block">',
					'link_after'     => '</span>',
				)
			);
			?>
			<a href="<?php echo esc_url( home_url( '/listings' ) ); ?>" class="btn-primary ml-3 text-sm">
				<?php esc_html_e( 'Browse Listings', 'rentel' ); ?>
			</a>
		</nav><!-- #site-navigation -->

		<!-- Mobile menu toggle -->
		<button id="menu-toggle"
			class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-primary-700 hover:bg-gray-100 transition"
			aria-controls="mobile-menu"
			aria-expanded="false">
			<span class="sr-only"><?php esc_html_e( 'Open main menu', 'rentel' ); ?></span>
			<!-- Hamburger icon -->
			<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
				<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
			</svg>
		</button>
	</div>

	<!-- Mobile menu (hidden by default) -->
	<div id="mobile-menu" class="hidden md:hidden border-t border-gray-100">
		<div class="site-container py-3 flex flex-col gap-1">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'mobile-primary-menu',
					'container'      => false,
					'menu_class'     => 'list-none m-0 p-0 flex flex-col gap-1',
					'fallback_cb'    => false,
					'link_before'    => '<span class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-700">',
					'link_after'     => '</span>',
				)
			);
			?>
			<a href="<?php echo esc_url( home_url( '/listings' ) ); ?>" class="btn-primary text-center text-sm mt-2">
				<?php esc_html_e( 'Browse Listings', 'rentel' ); ?>
			</a>
		</div>
	</div>
</header><!-- #masthead -->
