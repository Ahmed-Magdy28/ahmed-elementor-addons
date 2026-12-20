<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Stock availability badge widget.
 */
final class Product_Stock extends Widget_Base {

	public function get_name(): string { return 'aea_woo_product_stock'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Stock', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-stock'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render product stock status badge.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		$status = $product->is_in_stock() ? 'in-stock' : 'out-of-stock';
		$label  = $product->is_in_stock() ? __( 'In Stock', 'aea' ) : __( 'Out of Stock', 'aea' );
		if ( $product->managing_stock() && null !== $product->get_stock_quantity() && $product->is_in_stock() ) {
			$label = sprintf( __( '%d in stock', 'aea' ), (int) $product->get_stock_quantity() );
		}
		echo '<span class="aea-woo-stock is-' . esc_attr( $status ) . '">' . esc_html( $label ) . '</span>';
	}
}
