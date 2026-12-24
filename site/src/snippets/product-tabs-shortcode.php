<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * [product_tabs] shortcode: print a product's tabs anywhere, such as a page
 * builder template, a landing page or a post.
 *
 *   [product_tabs]                  Tabs of the current product.
 *   [product_tabs id="123"]         Tabs of product 123, on any page.
 *   [product_tabs exclude="reviews,additional_information"]
 *
 * It asks WooCommerce for the tabs through the `woocommerce_product_tabs`
 * filter, so the default tabs and any tabs added by plugins or snippets are
 * included, in their normal order. Each tab is printed as a section with its
 * title as a heading. Reviews are left out by default, because the reviews
 * form only works on the product page itself.
 */
add_shortcode( 'product_tabs', function ( $atts ) {
	static $running = false;
	if ( $running ) {
		return ''; // A tab that contains this shortcode would loop forever.
	}

	$atts = shortcode_atts( array( 'id' => 0, 'exclude' => 'reviews' ), $atts, 'product_tabs' );
	$id   = absint( $atts['id'] ) ? absint( $atts['id'] ) : get_the_ID();
	$item = $id ? wc_get_product( $id ) : false;
	if ( ! $item || ( 'publish' !== $item->get_status() && ! current_user_can( 'edit_post', $item->get_id() ) ) ) {
		return '';
	}
	$skip = array_filter( array_map( 'sanitize_key', explode( ',', $atts['exclude'] ) ) );

	// The tab callbacks read the global product and post, so point them at
	// this product for a moment and put the originals back afterwards.
	// $GLOBALS is used because WooCommerce unsets the global product in
	// setup_postdata(), which would detach a `global $product` variable.
	$old_product        = $GLOBALS['product'] ?? null;
	$old_post           = $GLOBALS['post'] ?? null;
	$running            = true;
	$GLOBALS['post']    = get_post( $item->get_id() );
	setup_postdata( $GLOBALS['post'] );
	$GLOBALS['product'] = $item;

	// The shortcode prints each title itself, so hide the default headings.
	add_filter( 'woocommerce_product_description_heading', '__return_empty_string', 99 );
	add_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string', 99 );

	ob_start();
	$tabs = apply_filters( 'woocommerce_product_tabs', array() );
	$shown = 0;
	foreach ( $tabs as $key => $tab ) {
		if ( in_array( $key, $skip, true ) || empty( $tab['callback'] ) || ! is_callable( $tab['callback'] ) ) {
			continue;
		}
		$title = apply_filters( 'woocommerce_product_' . $key . '_tab_title', $tab['title'] ?? '', $key );
		echo '<section class="product-tab product-tab--' . esc_attr( $key ) . '">';
		if ( '' !== trim( wp_strip_all_tags( $title ) ) ) {
			echo '<h2>' . wp_kses_post( $title ) . '</h2>';
		}
		call_user_func( $tab['callback'], $key, $tab );
		echo '</section>';
		$shown++;
	}
	$output = ob_get_clean();
	$html   = $shown ? '<div class="product-tabs-list">' . $output . '</div>' : '';

	remove_filter( 'woocommerce_product_description_heading', '__return_empty_string', 99 );
	remove_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string', 99 );
	$GLOBALS['post'] = $old_post;
	if ( $old_post instanceof WP_Post ) {
		setup_postdata( $old_post );
	}
	$GLOBALS['product'] = $old_product; // After setup_postdata(), which also sets it.
	$running = false;

	return $html;
} );
