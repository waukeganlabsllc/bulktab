<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * Add a product tab whose title and content come from two custom fields on
 * the product: extra_tab_title and extra_tab_content.
 *
 * Translation-safe: each translated product uses its own fields. If a
 * translation has no tab content yet, the tab shows the content of the
 * product in the default language instead of disappearing. It uses the
 * wpml_default_language and wpml_object_id hooks, which WPML and Polylang
 * both provide. Without a translation plugin it reads the product's own fields.
 */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}

	$source_id = $product->get_id();
	$content   = trim( (string) get_post_meta( $source_id, 'extra_tab_content', true ) );

	if ( '' === $content ) {
		// Not translated yet: fall back to the product in the default language.
		$default_lang = apply_filters( 'wpml_default_language', null );
		if ( $default_lang ) {
			$original_id = (int) apply_filters( 'wpml_object_id', $source_id, 'product', true, $default_lang );
			if ( $original_id && $original_id !== $source_id ) {
				$source_id = $original_id;
				$content   = trim( (string) get_post_meta( $source_id, 'extra_tab_content', true ) );
			}
		}
	}
	if ( '' === $content ) {
		return $tabs; // Nothing to show in any language.
	}

	// Title and content always come from the same product, so they match.
	$title = trim( (string) get_post_meta( $source_id, 'extra_tab_title', true ) );
	if ( '' === $title ) {
		$title = __( 'More details', 'your-textdomain' );
	}

	$tabs['extra_tab'] = array(
		'title'    => $title,
		'priority' => 25, // After Additional information (20), before Reviews (30).
		'callback' => function () use ( $title, $content ) {
			echo '<h2>' . esc_html( $title ) . '</h2>';
			echo wp_kses_post( wpautop( $content ) );
		},
	);
	return $tabs;
} );
