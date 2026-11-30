<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * Add an "FAQ" tab built from the product's `product_faq` custom field.
 * Separate questions with a blank line. In each block, the first line is
 * the question and the lines below it are the answer:
 *
 *   Is this jacket waterproof?
 *   Yes. The seams are taped and the zips are sealed.
 *
 *   Can I machine wash it?
 *   Yes, on a cool, gentle cycle.
 *
 * A question without an answer is skipped. Products with an empty field
 * get no tab.
 */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}

	$raw    = trim( str_replace( array( "\r\n", "\r" ), "\n", (string) $product->get_meta( 'product_faq' ) ) );
	$blocks = '' === $raw ? array() : preg_split( '/\n[ \t]*\n/', $raw );
	$faqs   = array();
	foreach ( $blocks as $block ) {
		$lines    = explode( "\n", trim( $block ), 2 );
		$question = trim( $lines[0] );
		$answer   = isset( $lines[1] ) ? trim( $lines[1] ) : '';
		if ( '' === $question || '' === $answer ) {
			continue;
		}
		$faqs[] = array( 'question' => $question, 'answer' => $answer );
	}
	if ( ! $faqs ) {
		return $tabs;
	}

	$tabs['faq'] = array(
		'title'    => __( 'FAQ', 'your-textdomain' ),
		'priority' => 25, // After Additional information, before Reviews.
		'callback' => function () use ( $faqs ) {
			echo '<h2>' . esc_html__( 'Frequently asked questions', 'your-textdomain' ) . '</h2>';
			foreach ( $faqs as $faq ) {
				echo '<details class="product-faq">';
				echo '<summary>' . esc_html( $faq['question'] ) . '</summary>';
				echo wp_kses_post( wpautop( $faq['answer'] ) );
				echo '</details>';
			}
		},
	);
	return $tabs;
} );
