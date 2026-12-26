<?php
/**
 * Block Starter theme functions
 *
 * @package Block_Starter
 */

namespace Block_Starter;

/**
 * Load all files from the /inc directory.
 *
 * @since 0.1.0
 *
 * @return void
 */
function load_includes(): void {
	foreach ( glob( get_stylesheet_directory() . '/inc/*.php' ) as $file ) {
		require_once $file;
	}
}
load_includes();
