<?php
/**
 * Theme setup
 *
 * @package Block_Starter
 */

namespace Block_Starter;

/**
 * Register theme support, load translations and add the editor stylesheet.
 *
 * @since 0.1.0
 *
 * @return void
 */
function setup(): void {
	load_theme_textdomain( 'block-starter', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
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
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_editor_style( 'build/editor.css' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );
