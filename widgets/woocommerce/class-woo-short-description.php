<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Short Description widget.
 */
final class Short_Description extends Widget_Base {

	public function get_name(): string { return 'aea_woo_short_description'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Short Description', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-description'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the product excerpt / short description safely.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		$desc = $product->get_short_description();
		if ( '' === trim( wp_strip_all_tags( $desc ) ) ) {
			Woo_Helper::editor_placeholder( __( 'No short description set for this product.', 'aea' ) );
			return;
		}
		echo '<div class="aea-woo-short-desc">' . wp_kses_post( wpautop( $desc ) ) . '</div>';
	}
}
