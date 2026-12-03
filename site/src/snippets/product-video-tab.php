<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * Add a "Video" tab built from the product's `product_video` custom field.
 * Put one video link per line: a YouTube or Vimeo page link, or the URL of
 * an MP4 or WebM file from the Media Library.
 *
 *   https://www.youtube.com/watch?v=VIDEO_ID
 *   https://yourstore.com/wp-content/uploads/2026/12/assembly.mp4
 *
 * WordPress turns each link into a player, the same way it does in posts.
 * A link it can't embed is shown as a plain link. Products with an empty
 * field get no tab.
 */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}

	$urls = array();
	foreach ( preg_split( '/\s+/', trim( (string) $product->get_meta( 'product_video' ) ) ) as $line ) {
		if ( preg_match( '#^https?://#i', $line ) ) { // Skip anything that isn't a web link.
			$urls[] = esc_url_raw( $line );
		}
	}
	if ( ! $urls ) {
		return $tabs;
	}

	$tabs['video'] = array(
		'title'    => __( 'Video', 'your-textdomain' ),
		'priority' => 15, // After Description, before Additional information.
		'callback' => function () use ( $urls ) {
			global $wp_embed;
			foreach ( $urls as $url ) {
				$file = wp_check_filetype( $url );
				if ( 0 === strpos( (string) $file['type'], 'video/' ) ) {
					// A video file: WordPress's own player, as in the Video block.
					$html = wp_video_shortcode( array( 'src' => $url ) );
				} else {
					// YouTube, Vimeo and other oEmbed sites, cached per product.
					$html = $wp_embed->shortcode( array(), $url );
				}
				echo '<div class="product-video">' . $html . '</div>';
			}
		},
	);
	return $tabs;
} );
