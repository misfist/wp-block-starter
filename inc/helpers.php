<?php
/**
 * Helpers
 *
 * @package Block_Starter
 */

namespace Block_Starter;

/**
 * Extract an ID from a class name, such as the post ID in `post-42`.
 *
 * @since 0.1.0
 *
 * @param string $class_value Space-separated class names.
 * @param string $prefix      Prefix that comes before the ID.
 *
 * @return int The ID, or 0 if no class matches.
 */
function get_id_from_class( string $class_value, string $prefix = 'post-' ): int {
	$class_pattern = '/\b' . preg_quote( $prefix, '/' ) . '(\d+)\b/';
	$id            = 0;

	if ( preg_match( $class_pattern, $class_value, $matches ) ) {
		$id = (int) $matches[1];
	}

	return $id;
}
