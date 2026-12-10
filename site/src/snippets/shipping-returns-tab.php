<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * Add a "Shipping & returns" tab to every product. The tab shows:
 *
 *   1. The description of the product's shipping class, if it has one,
 *      for example "Ships on a pallet within 5 working days".
 *   2. The content of a published page with the slug "shipping-returns".
 *      Edit that page once and every product shows the new text.
 *
 * To hide the tab on one product, add a custom field named
 * hide_shipping_tab with the value yes.
 */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product || 'yes' === $product->get_meta( 'hide_shipping_tab' ) ) {
		return $tabs;
	}

	$class_note = '';
	if ( $product->needs_shipping() && $product->get_shipping_class_id() ) {
		$class = get_term( $product->get_shipping_class_id(), 'product_shipping_class' );
		if ( $class instanceof WP_Term ) {
			$class_note = trim( $class->description );
		}
	}

	$page = get_page_by_path( 'shipping-returns' );
	if ( ! $page || 'publish' !== $page->post_status ) {
		$page = null;
	}

	if ( '' === $class_note && ! $page ) {
		return $tabs; // Nothing to show.
	}

	$tabs['shipping_returns'] = array(
		'title'    => __( 'Shipping & returns', 'your-textdomain' ),
		'priority' => 40, // After Reviews (30). Use 15 to show it after Description.
		'callback' => function () use ( $class_note, $page ) {
			echo '<h2>' . esc_html__( 'Shipping & returns', 'your-textdomain' ) . '</h2>';
			if ( '' !== $class_note ) {
				echo '<p class="shipping-class-note">' . wp_kses_post( $class_note ) . '</p>';
			}
			if ( $page ) {
				$html = has_blocks( $page->post_content ) ? do_blocks( $page->post_content ) : wpautop( $page->post_content );
				echo do_shortcode( wp_kses_post( $html ) );
			}
		},
	);
	return $tabs;
} );
