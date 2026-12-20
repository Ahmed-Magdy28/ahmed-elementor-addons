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
 * Dynamic WooCommerce Product Title widget with allowlisted heading tag.
 */
final class Product_Title extends Widget_Base {

	public function get_name(): string { return 'aea_woo_product_title'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Title', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-title'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Register heading HTML tag control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_title', [ 'label' => esc_html__( 'Product Title', 'aea' ) ] );
		$this->add_control( 'tag', [ 'label' => esc_html__( 'HTML Tag', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ], 'default' => 'h1' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the resolved product title.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		$allowed = [ 'h1', 'h2', 'h3', 'div' ];
		$tag     = in_array( $this->get_settings_for_display( 'tag' ) ?? 'h1', $allowed, true ) ? (string) $this->get_settings_for_display( 'tag' ) : 'h1';
		echo '<' . $tag . ' class="aea-woo-title">' . esc_html( $product->get_name() ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
