<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * Add an "Ingredients & nutrition" tab built from two custom fields:
 *
 *   ingredients  The ingredients list. Basic HTML is allowed, so you can
 *                write allergens in bold: Oats, <strong>milk</strong>, honey.
 *   nutrition    One row per line, cells separated by a | character:
 *                Energy | 1,580 kJ
 *                Fat | 8.1 g
 *                Start with a heading row such as "Per | 100 g".
 *
 * Products with both fields empty get no tab.
 */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}

	$ingredients = trim( (string) $product->get_meta( 'ingredients' ) );
	$rows        = array();
	foreach ( preg_split( '/\R/', trim( (string) $product->get_meta( 'nutrition' ) ) ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$rows[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	if ( '' === $ingredients && ! $rows ) {
		return $tabs;
	}

	$tabs['ingredients'] = array(
		'title'    => __( 'Ingredients & nutrition', 'your-textdomain' ),
		'priority' => 15, // After Description, before Additional information.
		'callback' => function () use ( $ingredients, $rows ) {
			if ( '' !== $ingredients ) {
				echo '<h2>' . esc_html__( 'Ingredients', 'your-textdomain' ) . '</h2>';
				echo wp_kses_post( wpautop( $ingredients ) );
			}
			if ( $rows ) {
				echo '<h2>' . esc_html__( 'Nutrition', 'your-textdomain' ) . '</h2>';
				echo '<table class="shop_attributes nutrition">';
				foreach ( $rows as $row ) {
					echo '<tr><th scope="row">' . esc_html( array_shift( $row ) ) . '</th>';
					foreach ( $row as $cell ) {
						echo '<td>' . esc_html( $cell ) . '</td>';
					}
					echo '</tr>';
				}
				echo '</table>';
			}
		},
	);
	return $tabs;
} );
