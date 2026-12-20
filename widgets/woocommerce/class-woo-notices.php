<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Notices banner widget (cart/checkout alerts).
 */
final class Woo_Notices extends Widget_Base {

	public function get_name(): string { return 'aea_woo_notices'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Notices', 'aea' ); }
	public function get_icon(): string { return 'eicon-woocommerce-notices'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render queued WooCommerce notices or a preview placeholder in edit mode.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_print_notices' ) ) {
			return;
		}
		ob_start();
		wc_print_notices();
		$html = (string) ob_get_clean();

		if ( '' === trim( $html ) ) {
			Woo_Helper::editor_placeholder( __( 'WooCommerce notices (e.g. Added to cart) appear here.', 'aea' ) );
			return;
		}
		echo '<div class="aea-woo-notices">' . wp_kses_post( $html ) . '</div>';
	}
}
