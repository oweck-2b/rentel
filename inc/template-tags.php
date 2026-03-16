<?php
/**
 * Custom template tags for the Rentel theme.
 *
 * @package Rentel
 */

/**
 * Prints an HTML comment if the current user can edit the post.
 */
function rentel_edit_link() {
	edit_post_link(
		sprintf(
			wp_kses(
				/* translators: %s: Post title. */
				__( 'Edit <span class="sr-only">%s</span>', 'rentel' ),
				array( 'span' => array( 'class' => array() ) )
			),
			wp_kses_post( get_the_title() )
		),
		'<span class="edit-link text-sm text-gray-500 hover:text-primary-600">',
		'</span>'
	);
}

/**
 * Prints the posted-on date and author info.
 */
function rentel_posted_on() {
	$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	$byline = sprintf(
		/* translators: %s: post author. */
		esc_html_x( 'by %s', 'post author', 'rentel' ),
		'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
	);

	echo '<span class="posted-on text-sm text-gray-500">' . $time_string . '</span> ';
	echo '<span class="byline text-sm text-gray-500"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Prints the categories and tags for a post.
 */
function rentel_entry_footer() {
	// Hide author and date for pages.
	if ( 'post' === get_post_type() ) {
		$categories_list = get_the_category_list( esc_html__( ', ', 'rentel' ) );
		if ( $categories_list ) {
			/* translators: 1: list of categories. */
			printf( '<span class="cat-links text-sm text-gray-500 mr-3">' . esc_html__( 'Posted in %1$s', 'rentel' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'rentel' ) );
		if ( $tags_list ) {
			/* translators: 1: list of tags. */
			printf( '<span class="tags-links text-sm text-gray-500">' . esc_html__( 'Tagged %1$s', 'rentel' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	rentel_edit_link();
}

/**
 * Returns the property type badge HTML.
 */
function rentel_property_badge( int $post_id ): string {
	$type = get_post_meta( $post_id, '_rentel_property_type', true );
	if ( ! $type ) {
		return '';
	}
	return '<span class="badge-primary">' . esc_html( ucfirst( $type ) ) . '</span>';
}
