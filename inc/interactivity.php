<?php
/**
 * Interactivity API
 *
 * A small working example. A Group block with the anchor `interactivity-example`
 * toggles the class `is-open` when clicked. See the README for how to use it
 * or remove it.
 *
 * @package Block_Starter
 */

namespace Block_Starter;

const EXAMPLE_NAMESPACE = 'block-starter/example';
const EXAMPLE_ANCHOR    = 'interactivity-example';

/**
 * Add Interactivity API directives to the example Group block.
 *
 * @since 0.1.0
 *
 * @param string $block_content The rendered block content.
 * @param array  $block         The parsed block.
 *
 * @return string The block content with directives added.
 */
function add_example_directives( string $block_content, array $block ): string {
	if ( empty( $block['attrs']['anchor'] ) || EXAMPLE_ANCHOR !== $block['attrs']['anchor'] ) {
		return $block_content;
	}

	$processor = new \WP_HTML_Tag_Processor( $block_content );

	if ( $processor->next_tag() ) {
		$processor->set_attribute( 'data-wp-interactive', EXAMPLE_NAMESPACE );
		$processor->set_attribute( 'data-wp-context', wp_json_encode( array( 'isOpen' => false ) ) );
		$processor->set_attribute( 'data-wp-on--click', 'actions.toggle' );
		$processor->set_attribute( 'data-wp-class--is-open', 'context.isOpen' );
	}

	$updated_content = $processor->get_updated_html();

	return $updated_content;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\add_example_directives', 10, 2 );
