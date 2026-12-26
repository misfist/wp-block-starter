<?php
/**
 * Title: Footer Credit
 * Slug: block-starter/footer-credit
 * Inserter: no
 */
?>
<!-- wp:columns {"verticalAlignment":"top","metadata":{"patternName":"block-starter/footer-credit","name":"Footer Credit"}} -->
<div class="wp-block-columns are-vertically-aligned-top">
	<!-- wp:column {"verticalAlignment":"top"} -->
	<div class="wp-block-column is-vertically-aligned-top">
		<!-- wp:site-title /-->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"top"} -->
	<div class="wp-block-column is-vertically-aligned-top">
		<!-- wp:navigation {"className":"main-nav","overlayMenu":"never","anchor":"main-nav--footer","layout":{"type":"flex","justifyContent":"center"}} /-->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"top"} -->
	<div class="wp-block-column is-vertically-aligned-top">
		<!-- wp:paragraph {"align":"right"} -->
		<p class="has-text-align-right"><?php
			printf(
				/* translators: 1: current year, 2: site name */
				esc_html__( '© %1$s %2$s', 'block-starter' ),
				esc_html( gmdate( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
		?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
