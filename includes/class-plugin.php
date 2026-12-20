<?php
declare( strict_types=1 );

namespace AEA;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {

	private static ?Plugin $instance = null;

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	public function init(): void {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'notice_missing_elementor' ] );
			return;
		}

		add_action( 'elementor/elements/categories_registered', [ $this, 'register_category' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );

		add_action( 'wp_ajax_aea_contact_submit', [ $this, 'handle_contact_submit' ] );
		add_action( 'wp_ajax_nopriv_aea_contact_submit', [ $this, 'handle_contact_submit' ] );

		add_action( 'wp_ajax_aea_live_search', [ $this, 'handle_live_search' ] );
		add_action( 'wp_ajax_nopriv_aea_live_search', [ $this, 'handle_live_search' ] );
	}

	public function register_category( \Elementor\Elements_Manager $elements_manager ): void {
		$elements_manager->add_category(
			'ahmed-addons',
			[
				'title' => esc_html__( 'Ahmed Addons', 'aea' ),
				'icon'  => 'eicon-plug',
			]
		);
	}

	public function register_widgets( \Elementor\Widgets_Manager $widgets_manager ): void {
		$widgets = [
			// Phase 1 & 2.
			'class-widget-nav-menu.php'          => '\AEA\Widgets\Nav_Menu',
			'class-widget-pricing-table.php'     => '\AEA\Widgets\Pricing_Table',
			'class-widget-testimonials.php'      => '\AEA\Widgets\Testimonials',
			'class-widget-post-grid.php'         => '\AEA\Widgets\Post_Grid',
			'class-widget-flip-box.php'          => '\AEA\Widgets\Flip_Box',
			'class-widget-cta-banner.php'        => '\AEA\Widgets\CTA_Banner',
			'class-widget-team-member.php'       => '\AEA\Widgets\Team_Member',
			'class-widget-price-list.php'        => '\AEA\Widgets\Price_List',
			'class-widget-accordion.php'         => '\AEA\Widgets\Accordion',
			// Phase 3.
			'class-widget-hero-slides.php'       => '\AEA\Widgets\Hero_Slides',
			'class-widget-before-after.php'      => '\AEA\Widgets\Before_After',
			'class-widget-animated-headline.php' => '\AEA\Widgets\Animated_Headline',
			'class-widget-countdown.php'         => '\AEA\Widgets\Countdown',
			'class-widget-breadcrumbs.php'       => '\AEA\Widgets\Breadcrumbs',
			// Phase 4.
			'class-widget-contact-form.php'      => '\AEA\Widgets\Contact_Form',
			'class-widget-popup-modal.php'       => '\AEA\Widgets\Popup_Modal',
			'class-widget-live-search.php'       => '\AEA\Widgets\Live_Search',
		];

		if ( class_exists( 'WooCommerce' ) ) {
			$widgets['class-widget-wc-product-grid.php'] = '\AEA\Widgets\WC_Product_Grid';
		}

		foreach ( $widgets as $file => $class_name ) {
			$path = AEA_PLUGIN_DIR . 'widgets/' . $file;
			if ( is_readable( $path ) ) {
				require_once $path;
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}

	public function register_assets(): void {
		wp_register_style(
			'aea-nav-menu',
			AEA_PLUGIN_URL . 'assets/css/nav-menu.css',
			[],
			AEA_VERSION
		);
		wp_register_script(
			'aea-nav-menu',
			AEA_PLUGIN_URL . 'assets/js/nav-menu.js',
			[],
			AEA_VERSION,
			true
		);
		wp_register_style(
			'aea-widgets',
			AEA_PLUGIN_URL . 'assets/css/aea-widgets.css',
			[],
			AEA_VERSION
		);
		wp_register_script(
			'aea-widgets',
			AEA_PLUGIN_URL . 'assets/js/aea-widgets.js',
			[],
			AEA_VERSION,
			true
		);
		wp_register_style(
			'aea-interactive',
			AEA_PLUGIN_URL . 'assets/css/aea-interactive.css',
			[],
			AEA_VERSION
		);
		wp_register_script(
			'aea-interactive',
			AEA_PLUGIN_URL . 'assets/js/aea-interactive.js',
			[],
			AEA_VERSION,
			true
		);

		wp_localize_script(
			'aea-interactive',
			'aeaConfig',
			[
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'contactNonce' => wp_create_nonce( 'aea_contact_nonce' ),
				'searchNonce'  => wp_create_nonce( 'aea_search_nonce' ),
				'searching'    => esc_html__( 'Searching...', 'aea' ),
				'sending'      => esc_html__( 'Sending...', 'aea' ),
			]
		);
	}

	public function handle_contact_submit(): void {
		check_ajax_referer( 'aea_contact_nonce', 'nonce' );

		// Honeypot check: silently succeed if filled by bots.
		$honeypot = isset( $_POST['website'] ) ? trim( (string) wp_unslash( $_POST['website'] ) ) : '';
		if ( '' !== $honeypot ) {
			wp_send_json_success( [ 'message' => esc_html__( 'Thank you! Your message has been sent.', 'aea' ) ] );
		}

		$name    = isset( $_POST['name'] ) ? sanitize_text_field( (string) wp_unslash( $_POST['name'] ) ) : '';
		$email   = isset( $_POST['email'] ) ? sanitize_email( (string) wp_unslash( $_POST['email'] ) ) : '';
		$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( (string) wp_unslash( $_POST['phone'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( (string) wp_unslash( $_POST['message'] ) ) : '';

		// Prevent email header injection.
		$name  = str_replace( [ "\r", "\n" ], '', $name );
		$email = str_replace( [ "\r", "\n" ], '', $email );

		if ( '' === $name || ! is_email( $email ) || '' === $message ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Please provide a valid name, email address, and message.', 'aea' ) ], 400 );
		}

		$recipient = apply_filters( 'aea_contact_form_recipient', (string) get_option( 'admin_email' ) );
		if ( ! is_email( $recipient ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Recipient email is not configured properly.', 'aea' ) ], 500 );
		}

		$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$subject   = sprintf( '[%s] %s', $site_name, sprintf( __( 'New contact message from %s', 'aea' ), $name ) );
		$body      = "Name: {$name}\nEmail: {$email}\n";
		if ( '' !== $phone ) {
			$body .= "Phone: {$phone}\n";
		}
		$body .= "\nMessage:\n{$message}\n";

		$headers = [
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $name . ' <' . $email . '>',
		];

		$sent = wp_mail( $recipient, $subject, $body, $headers );

		if ( $sent ) {
			wp_send_json_success( [ 'message' => esc_html__( 'Thank you! Your message has been sent.', 'aea' ) ] );
		}

		wp_send_json_error( [ 'message' => esc_html__( 'Unable to send email at this time. Please try again later.', 'aea' ) ], 500 );
	}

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
				'no_found_rows'          => true,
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

	public function notice_missing_elementor(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
			esc_html__( 'Ahmed Elementor Addons requires Elementor to be installed and activated.', 'aea' )
		);
	}
}
