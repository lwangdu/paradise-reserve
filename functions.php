<?php
/**
 * Paradise Reserve child theme setup.
 *
 * @package Paradise_Reserve
 */

if ( ! function_exists( 'paradise_reserve_setup' ) ) :
	/**
	 * Removes the bundled core block patterns.
	 */
	function paradise_reserve_setup() {
		remove_theme_support( 'core-block-patterns' );
	}
endif;
add_action( 'after_setup_theme', 'paradise_reserve_setup' );

if ( ! function_exists( 'paradise_reserve_enqueue_styles' ) ) :
	/**
	 * Enqueues the child theme stylesheet after Twenty Twenty-Five.
	 */
	function paradise_reserve_enqueue_styles() {
		wp_enqueue_style(
			'paradise-reserve-style',
			get_stylesheet_uri(),
			array( 'twentytwentyfive-style' ),
			wp_get_theme()->get( 'Version' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'paradise_reserve_enqueue_styles' );

/**
 * Get the copyright line.
 *
 * Parameters are required by the block bindings API but are not used
 * in this callback, so they are prefixed with an underscore per WPCS.
 *
 * @since 1.0.0
 *
 * @param mixed[]                           $_source_args    Unused. Arguments passed by the block bindings API.
 * @param \WP_Block|null                    $_block_instance Unused. The block instance.
 * @param string                            $_attribute_name Unused. The attribute name being bound.
 * @return string The formatted copyright line.
 */
function paradise_reserve_get_copyright_line(
	$_source_args = array(),
	$_block_instance = null,
	$_attribute_name = ''
) {
	return sprintf(
		/* translators: %s: Current four-digit year. */
		esc_html__( 'Copyright © %s Paradise Reserve.', 'paradise-reserve' ),
		gmdate( 'Y' )
	);
}

/**
 * Register block binding sources.
 *
 * @since 1.0.0
 */
function paradise_reserve_register_block_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'paradise-reserve/copyright',
		array(
			'label'              => esc_html__( 'Copyright', 'paradise-reserve' ),
			'get_value_callback' => 'paradise_reserve_get_copyright_line',
		)
	);
}
add_action( 'init', 'paradise_reserve_register_block_bindings' );

/**
 * Add noindex to feed responses.
 *
 * @since 1.0.0
 *
 * @param string[] $headers Associative array of HTTP response headers.
 * @return string[] Modified headers array.
 */
function paradise_reserve_noindex_feed_headers( $headers ) {
	if ( is_feed() ) {
		$headers['X-Robots-Tag'] = 'noindex, follow';
	}

	return $headers;
}
add_filter( 'wp_headers', 'paradise_reserve_noindex_feed_headers' );

/**
 * Remove the "Category:" prefix from category archive titles.
 *
 * @since 1.0.0
 *
 * @param string $title The archive title including any prefix.
 * @return string The archive title without the prefix on category archives.
 */
function paradise_reserve_category_archive_title( $title ) {
	if ( is_category() ) {
		return single_cat_title( '', false );
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'paradise_reserve_category_archive_title' );

/**
 * Remove starter page patterns inherited from Twenty Twenty-Five.
 *
 * @since 1.0.0
 */
function paradise_reserve_unregister_parent_patterns() {
	if ( ! class_exists( 'WP_Block_Patterns_Registry' ) ) {
		return;
	}

	$registry = WP_Block_Patterns_Registry::get_instance();

	foreach ( $registry->get_all_registered() as $pattern ) {
		if (
			empty( $pattern['name'] ) ||
			0 !== strpos( $pattern['name'], 'twentytwentyfive/' )
		) {
			continue;
		}

		unregister_block_pattern( $pattern['name'] );
	}
}
add_action( 'init', 'paradise_reserve_unregister_parent_patterns', 20 );
