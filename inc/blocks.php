<?php
/**
 * Blocks
 *
 * @package Block_Starter
 */

namespace Block_Starter;

const PATTERN_CATEGORY = 'block-starter';

/**
 * Register the pattern category.
 *
 * @since 0.1.0
 *
 * @return void
 */
function register_pattern_category(): void {
	$args = array(
		'label' => __( 'Block Starter', 'block-starter' ),
	);

	register_block_pattern_category( PATTERN_CATEGORY, $args );
}
add_action( 'init', __NAMESPACE__ . '\register_pattern_category' );

/**
 * Get the block style variations to register, grouped by block name.
 *
 * Each style needs a matching entry under `styles.blocks` in theme.json, or
 * rules in the SCSS, to look different.
 *
 * @since 0.1.0
 *
 * @return array[] Block names, each with a list of styles.
 */
function get_block_styles(): array {
	$block_styles = array(
		// Example:
		// 'core/button' => array(
		// array(
		// 'name'  => 'small',
		// 'label' => __( 'Small', 'block-starter' ),
		// ),
		// ),
	);

	return $block_styles;
}

/**
 * Register block style variations.
 *
 * @since 0.1.0
 *
 * @return void
 */
function register_block_styles(): void {
	foreach ( get_block_styles() as $block_name => $styles ) {
		foreach ( $styles as $style ) {
			register_block_style( $block_name, $style );
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\register_block_styles' );
