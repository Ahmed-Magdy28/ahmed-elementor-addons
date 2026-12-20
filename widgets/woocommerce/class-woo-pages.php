<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders core WooCommerce Pages (Cart, Checkout, My Account, Order Tracking).
 */
final class Woo_Pages extends Widget_Base {

	public function get_name(): string { return 'aea_woo_pages'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Pages', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-pages'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Register page selector control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_page', [ 'label' => esc_html__( 'WooCommerce Page', 'aea' ) ] );
		$this->add_control(
			'page',
			[
				'label'   => esc_html__( 'Page', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'cart'           => esc_html__( 'Cart', 'aea' ),
					'checkout'       => esc_html__( 'Checkout', 'aea' ),
					'my_account'     => esc_html__( 'My Account', 'aea' ),
					'order_tracking' => esc_html__( 'Order Tracking', 'aea' ),
				],
				'default' => 'cart',
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the allowlisted WooCommerce page shortcode.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		$map = [
			'cart'           => '[woocommerce_cart]',
			'checkout'       => '[woocommerce_checkout]',
			'my_account'     => '[woocommerce_my_account]',
			'order_tracking' => '[woocommerce_order_tracking]',
		];
		$key = (string) ( $this->get_settings_for_display( 'page' ) ?? 'cart' );
		echo '<div class="aea-woo-page">' . do_shortcode( $map[ $key ] ?? $map['cart'] ) . '</div>';
	}
}
