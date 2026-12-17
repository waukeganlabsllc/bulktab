<?php
// phpcs:ignoreFile -- example code for the blog, not part of the plugin.
/**
 * Add an "Ask a question" tab with a short contact form to every product.
 * Each question is emailed to the store's admin address (Settings → General)
 * with the product name, SKU and link, and Reply-To set to the shopper.
 *
 * To hide the tab on one product, add a custom field named
 * hide_enquiry_tab with the value yes.
 */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product || 'yes' === $product->get_meta( 'hide_enquiry_tab' ) ) {
		return $tabs;
	}

	$product_id = $product->get_id();
	$tabs['product_enquiry'] = array(
		'title'    => __( 'Ask a question', 'your-textdomain' ),
		'priority' => 40, // After Reviews (30). Use 15 to show it after Description.
		'callback' => function () use ( $product_id ) {
			echo '<h2>' . esc_html__( 'Ask a question', 'your-textdomain' ) . '</h2>';
			if ( isset( $_GET['enquiry'] ) && 'sent' === $_GET['enquiry'] ) {
				echo '<p>' . esc_html__( 'Thanks, your question was sent. We will reply by email.', 'your-textdomain' ) . '</p>';
				return;
			}
			?>
			<form class="product-enquiry" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="product_enquiry">
				<input type="hidden" name="product_id" value="<?php echo esc_attr( $product_id ); ?>">
				<?php wp_nonce_field( 'product_enquiry', 'enquiry_nonce' ); ?>
				<p><label for="enquiry-name"><?php esc_html_e( 'Your name', 'your-textdomain' ); ?></label>
					<input type="text" id="enquiry-name" name="enquiry_name" required></p>
				<p><label for="enquiry-email"><?php esc_html_e( 'Your email', 'your-textdomain' ); ?></label>
					<input type="email" id="enquiry-email" name="enquiry_email" required></p>
				<p><label for="enquiry-message"><?php esc_html_e( 'Your question', 'your-textdomain' ); ?></label>
					<textarea id="enquiry-message" name="enquiry_message" rows="5" required></textarea></p>
				<p hidden><label>Leave this empty <input type="text" name="enquiry_website" tabindex="-1" autocomplete="off"></label></p>
				<p><button type="submit" class="button"><?php esc_html_e( 'Send question', 'your-textdomain' ); ?></button></p>
			</form>
			<?php
		},
	);
	return $tabs;
} );

// Handle the form for guests and logged-in customers.
add_action( 'admin_post_nopriv_product_enquiry', 'your_prefix_product_enquiry' );
add_action( 'admin_post_product_enquiry', 'your_prefix_product_enquiry' );
function your_prefix_product_enquiry() {
	$product = wc_get_product( isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0 );
	if ( ! $product || 'publish' !== $product->get_status() ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['enquiry_name'] ?? '' ) );
	$raw     = trim( wp_unslash( $_POST['enquiry_email'] ?? '' ) );
	$email   = sanitize_email( $raw );
	$message = sanitize_textarea_field( wp_unslash( $_POST['enquiry_message'] ?? '' ) );
	$is_bot  = '' !== ( $_POST['enquiry_website'] ?? '' ); // The hidden field was filled in.

	// Page caches serve one copy of the page to every guest, so the nonce
	// is checked for logged-in users only, as most contact forms do.
	$nonce_ok = ! is_user_logged_in() || wp_verify_nonce( $_POST['enquiry_nonce'] ?? '', 'product_enquiry' );

	$status = 'error';
	if ( $is_bot ) {
		$status = 'sent'; // Pretend it worked, send nothing.
	} elseif ( $nonce_ok && '' !== $name && is_email( $email ) && $email === $raw && '' !== $message ) {
		$body = sprintf(
			"Product: %s\nSKU: %s\nLink: %s\n\nFrom: %s <%s>\n\n%s",
			$product->get_name(),
			$product->get_sku() ? $product->get_sku() : '-',
			$product->get_permalink(),
			$name,
			$email,
			$message
		);
		$sent = wp_mail(
			get_option( 'admin_email' ),
			sprintf( __( 'Question about %s', 'your-textdomain' ), wp_strip_all_tags( $product->get_name() ) ),
			$body,
			array( 'Reply-To: ' . $email )
		);
		$status = $sent ? 'sent' : 'error';
	}

	wp_safe_redirect( add_query_arg( 'enquiry', $status, $product->get_permalink() ) );
	exit;
}

// Show the result at the top of the product page, whichever tab is open.
add_action( 'woocommerce_before_single_product', function () {
	$status = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : '';
	if ( 'sent' === $status ) {
		wc_print_notice( __( 'Thanks, your question was sent. We will reply by email.', 'your-textdomain' ), 'success' );
	} elseif ( 'error' === $status ) {
		wc_print_notice( __( 'Sorry, your question could not be sent. Please check your name, email and question, then try again.', 'your-textdomain' ), 'error' );
	}
} );
