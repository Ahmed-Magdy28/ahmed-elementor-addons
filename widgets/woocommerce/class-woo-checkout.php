<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Checkout page wrapper widget.
 */
final class Checkout extends Widget_Base {

	public function get_name(): string { return 'aea_woo_checkout'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Checkout', 'aea' ); }
	public function get_icon(): string { return 'eicon-checkout'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the native WooCommerce checkout shortcode.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		echo '<div class="aea-woo-checkout">' . do_shortcode( '[woocommerce_checkout]' ) . '</div>';
	}
}
