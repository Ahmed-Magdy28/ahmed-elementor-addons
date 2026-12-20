<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Additional Information (product attributes table) widget.
 */
final class Additional_Info extends Widget_Base {

	public function get_name(): string { return 'aea_woo_additional_info'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Additional Info', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-info'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render product attributes via WooCommerce core helper.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product || ! function_exists( 'wc_display_product_attributes' ) ) {
			Woo_Helper::editor_placeholder( __( 'No product attributes available.', 'aea' ) );
			return;
		}
		if ( ! $product->has_attributes() && ! $product->has_weight() && ! $product->has_dimensions() ) {
			Woo_Helper::editor_placeholder( __( 'This product has no additional info yet.', 'aea' ) );
			return;
		}
		echo '<div class="aea-woo-additional">';
		wc_display_product_attributes( $product );
		echo '</div>';
	}
}
