<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Price widget.
 */
final class Product_Price extends Widget_Base {

	public function get_name(): string { return 'aea_woo_product_price'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Price', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-price'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Register color control for product price.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_price', [ 'label' => esc_html__( 'Style', 'aea' ), 'tab' => Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'color', [ 'label' => esc_html__( 'Price Color', 'aea' ), 'type' => Controls_Manager::COLOR, 'selectors' => [ '{{WRAPPER}} .aea-woo-single-price' => 'color: {{VALUE}};' ] ] );
		$this->end_controls_section();
	}

	/**
	 * Render the formatted WooCommerce product price.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		echo '<div class="aea-woo-single-price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
	}
}
