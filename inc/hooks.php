<?php
/**
 * Hooks
 *
 * @package Block_Starter
 */

namespace Block_Starter;

/**
 * Add custom classes to the array of body classes.
 *
 * @since 0.1.0
 *
 * @param string[] $classes Classes for the body element.
 *
 * @return string[] Body classes.
 */
function body_classes( array $classes ): array {
	if ( wp_is_mobile() ) {
		$classes[] = 'mobile';
	}

	if ( is_singular() ) {
		$classes[] = 'page-' . get_post_field( 'post_name', get_queried_object_id() );
	}

	if ( is_singular() && ! is_front_page() ) {
		$classes[] = 'single-' . get_post_type();
	}

	if ( is_singular() && is_front_page() ) {
		$classes[] = 'front-page';
	}

	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\body_classes' );

/**
 * Remove the default color palette from the generated CSS variables.
 *
 * @since 0.1.0
 *
 * @param \WP_Theme_JSON_Data $theme_json Default theme.json data.
 *
 * @return \WP_Theme_JSON_Data Default data without the palette.
 */
function remove_default_palette( \WP_Theme_JSON_Data $theme_json ): \WP_Theme_JSON_Data {
	$data = $theme_json->get_data();

	$data['settings']['color']['palette'] = array();

	$updated = $theme_json->update_with( $data );

	return $updated;
}
add_filter( 'wp_theme_json_data_default', __NAMESPACE__ . '\remove_default_palette' );
