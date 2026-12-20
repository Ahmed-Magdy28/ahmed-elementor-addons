<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Cart page wrapper widget.
 */
final class Cart extends Widget_Base {

	public function get_name(): string { return 'aea_woo_cart'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Cart', 'aea' ); }
	public function get_icon(): string { return 'eicon-woo-cart'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the native WooCommerce cart shortcode.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		echo '<div class="aea-woo-cart">' . do_shortcode( '[woocommerce_cart]' ) . '</div>';
	}
}
