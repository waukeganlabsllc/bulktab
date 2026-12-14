<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * Add a "Specifications" tab with a two-column table built from:
 *
 *   1. The product's attributes that are ticked "Visible on the product page".
 *   2. Weight and dimensions, if the product has them.
 *   3. Extra rows from a custom field named extra_specs, one
 *      "Label: value" per line, for example "Battery life: 30 hours".
 *
 * The tab replaces "Additional information", which shows the same
 * attributes, so nothing appears twice. Products with no rows get no tab.
 */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}

	$rows = array();

	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute->get_visible() ) {
			continue;
		}
		$values = $attribute->is_taxonomy()
			? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) )
			: $attribute->get_options();
		$values = array_filter( array_map( 'trim', $values ) );
		if ( $values ) {
			$rows[ wc_attribute_label( $attribute->get_name(), $product ) ] = implode( ', ', $values );
		}
	}

	if ( $product->has_weight() ) {
		$rows[ __( 'Weight', 'woocommerce' ) ] = wc_format_weight( $product->get_weight() );
	}
	if ( $product->has_dimensions() ) {
		$rows[ __( 'Dimensions', 'woocommerce' ) ] = wc_format_dimensions( $product->get_dimensions( false ) );
	}

	$extra = preg_split( '/\r\n|\r|\n/', (string) $product->get_meta( 'extra_specs' ) );
	foreach ( $extra as $line ) {
		$parts = array_map( 'trim', explode( ':', $line, 2 ) );
		if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
			$rows[ $parts[0] ] = $parts[1];
		}
	}

	if ( ! $rows ) {
		return $tabs; // Nothing to show.
	}

	unset( $tabs['additional_information'] );

	$tabs['specifications'] = array(
		'title'    => __( 'Specifications', 'your-textdomain' ),
		'priority' => 15, // Right after Description (10).
		'callback' => function () use ( $rows ) {
			echo '<h2>' . esc_html__( 'Specifications', 'your-textdomain' ) . '</h2>';
			echo '<table class="woocommerce-product-attributes shop_attributes">';
			foreach ( $rows as $label => $value ) {
				printf(
					'<tr><th>%s</th><td>%s</td></tr>',
					esc_html( $label ),
					esc_html( $value )
				);
			}
			echo '</table>';
		},
	);
	return $tabs;
} );
