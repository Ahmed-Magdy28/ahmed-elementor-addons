<?php
declare( strict_types=1 );

namespace AEA\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers and handles secure AJAX endpoints for interactive AEA widgets.
 */
final class Ajax_Handlers {

	/**
	 * Hook AJAX actions for both logged-in and anonymous visitors.
	 */
	public function register(): void {
		add_action( 'wp_ajax_aea_contact_submit', [ $this, 'handle_contact_submit' ] );
		add_action( 'wp_ajax_nopriv_aea_contact_submit', [ $this, 'handle_contact_submit' ] );

		add_action( 'wp_ajax_aea_live_search', [ $this, 'handle_live_search' ] );
		add_action( 'wp_ajax_nopriv_aea_live_search', [ $this, 'handle_live_search' ] );
	}

	/**
	 * Handle contact form submission with nonce, honeypot, and header-injection protection.
	 */
	public function handle_contact_submit(): void {
		check_ajax_referer( 'aea_contact_nonce', 'nonce' );

		// Honeypot anti-spam: silently succeed if populated by bots.
		$honeypot = isset( $_POST['website'] ) ? trim( (string) wp_unslash( $_POST['website'] ) ) : '';
		if ( '' !== $honeypot ) {
			wp_send_json_success( [ 'message' => esc_html__( 'Thank you! Your message has been sent.', 'aea' ) ] );
		}

		$name    = isset( $_POST['name'] ) ? sanitize_text_field( (string) wp_unslash( $_POST['name'] ) ) : '';
		$email   = isset( $_POST['email'] ) ? sanitize_email( (string) wp_unslash( $_POST['email'] ) ) : '';
		$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( (string) wp_unslash( $_POST['phone'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( (string) wp_unslash( $_POST['message'] ) ) : '';

		// Strip CRLF to prevent email header injection.
		$name  = str_replace( [ "\r", "\n" ], '', $name );
		$email = str_replace( [ "\r", "\n" ], '', $email );

		if ( '' === $name || ! is_email( $email ) || '' === $message ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Please provide a valid name, email address, and message.', 'aea' ) ], 400 );
		}

		// Prevent open-relay abuse by never trusting a recipient address from $_POST.
		$recipient = (string) apply_filters( 'aea_contact_form_recipient', (string) get_option( 'admin_email' ) );
		if ( ! is_email( $recipient ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Recipient email is not configured properly.', 'aea' ) ], 500 );
		}

		$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$subject   = sprintf( '[%s] %s', $site_name, sprintf( __( 'New contact message from %s', 'aea' ), $name ) );
		$body      = "Name: {$name}\nEmail: {$email}\n" . ( '' !== $phone ? "Phone: {$phone}\n" : '' ) . "\nMessage:\n{$message}\n";
		$headers   = [
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $name . ' <' . $email . '>',
		];

		if ( wp_mail( $recipient, $subject, $body, $headers ) ) {
			wp_send_json_success( [ 'message' => esc_html__( 'Thank you! Your message has been sent.', 'aea' ) ] );
		}

		wp_send_json_error( [ 'message' => esc_html__( 'Unable to send email at this time. Please try again later.', 'aea' ) ], 500 );
	}

	/**
	 * Handle debounced live search requests with strict post-type allowlist and result limits.
	 */
	public function handle_live_search(): void {
		check_ajax_referer( 'aea_search_nonce', 'nonce' );

		$term = isset( $_POST['query'] ) ? sanitize_text_field( (string) wp_unslash( $_POST['query'] ) ) : '';
		if ( strlen( $term ) < 2 ) {
			wp_send_json_success( [ 'items' => [] ] );
		}

		$allowed_types = [ 'any', 'post', 'page', 'product' ];
		$raw_type      = isset( $_POST['post_type'] ) ? sanitize_key( (string) wp_unslash( $_POST['post_type'] ) ) : 'any';
		$post_type     = in_array( $raw_type, $allowed_types, true ) ? $raw_type : 'any';
		if ( 'product' === $post_type && ! class_exists( 'WooCommerce' ) ) {
			$post_type = 'any';
		}

		$limit = isset( $_POST['limit'] ) ? max( 1, min( 10, absint( $_POST['limit'] ) ) ) : 5;

		$query = new \WP_Query(
			[
				's'                      => $term,
				'post_type'              => $post_type,
				'post_status'            => 'publish',
				'posts_per_page'         => $limit,
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true, // Skip SQL_CALC_FOUND_ROWS.
				'update_post_term_cache' => false,
				'update_post_meta_cache' => false,
			]
		);

		$items = [];
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$pt_obj  = get_post_type_object( get_post_type() );
				$items[] = [
					'title' => wp_strip_all_tags( get_the_title() ),
					'url'   => esc_url_raw( (string) get_permalink() ),
					'type'  => $pt_obj ? wp_strip_all_tags( $pt_obj->labels->singular_name ) : '',
				];
			}
			wp_reset_postdata();
		}

		wp_send_json_success( [ 'items' => $items ] );
	}
}
