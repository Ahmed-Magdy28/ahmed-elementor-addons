<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce My Account dashboard wrapper widget.
 */
final class My_Account extends Widget_Base {

	public function get_name(): string { return 'aea_woo_my_account'; }
	public function get_title(): string { return esc_html__( 'AEA Woo My Account', 'aea' ); }
	public function get_icon(): string { return 'eicon-my-account'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the native WooCommerce My Account shortcode.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		echo '<div class="aea-woo-account">' . do_shortcode( '[woocommerce_my_account]' ) . '</div>';
	}
}
