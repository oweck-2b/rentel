<?php
/**
 * Rentel theme functions and definitions.
 *
 * @package Rentel
 */

if ( ! defined( 'RENTEL_VERSION' ) ) {
	define( 'RENTEL_VERSION', '1.0.0' );
}

/* ---------------------------------------------------------------
 * Theme setup
 * --------------------------------------------------------------- */
function rentel_setup() {
	/*
	 * Make theme available for translation.
	 */
	load_theme_textdomain( 'rentel', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Let WordPress manage the document title.
	add_theme_support( 'title-tag' );

	// Enable support for Post Thumbnails.
	add_theme_support( 'post-thumbnails' );

	// Add image sizes.
	add_image_size( 'rentel-property-thumb', 640, 420, true );
	add_image_size( 'rentel-property-hero',  1280, 720, true );

	// Register primary navigation menu.
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'rentel' ),
			'footer'  => esc_html__( 'Footer Menu', 'rentel' ),
		)
	);

	// Switch default core markup for search form, comment form, and comments
	// to output valid HTML5.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add support for core custom logo.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Editor style.
	add_editor_style( 'assets/css/style.css' );
}
add_action( 'after_setup_theme', 'rentel_setup' );

/* ---------------------------------------------------------------
 * Enqueue styles and scripts
 * --------------------------------------------------------------- */
function rentel_scripts() {
	// Google Fonts – Inter.
	wp_enqueue_style(
		'rentel-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	// Compiled Tailwind CSS.
	wp_enqueue_style(
		'rentel-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array( 'rentel-google-fonts' ),
		RENTEL_VERSION
	);

	// Theme main JS.
	wp_enqueue_script(
		'rentel-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		RENTEL_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'rentel_scripts' );

/* ---------------------------------------------------------------
 * Register widget areas / sidebars
 * --------------------------------------------------------------- */
function rentel_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'rentel' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'rentel' ),
			'before_widget' => '<section id="%1$s" class="widget card card-body mb-6 %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title text-lg font-semibold mb-3 text-gray-900">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Widgets', 'rentel' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add footer widgets here.', 'rentel' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title text-base font-semibold mb-3 text-white">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'rentel_widgets_init' );

/* ---------------------------------------------------------------
 * Custom template tags
 * --------------------------------------------------------------- */
require get_template_directory() . '/inc/template-tags.php';

/* ---------------------------------------------------------------
 * Helper: return formatted price meta (custom field)
 * --------------------------------------------------------------- */
function rentel_get_property_price( int $post_id ): string {
	$price = get_post_meta( $post_id, '_rentel_price', true );
	if ( ! $price ) {
		return '';
	}
	return '$' . number_format( (float) $price ) . ' / month';
}
