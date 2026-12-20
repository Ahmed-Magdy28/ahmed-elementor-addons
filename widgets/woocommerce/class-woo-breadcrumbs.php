<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce native Breadcrumbs wrapper widget.
 */
final class Woo_Breadcrumbs extends Widget_Base {

	public function get_name(): string { return 'aea_woo_breadcrumbs'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Breadcrumbs', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-breadcrumbs'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Register delimiter control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_bc', [ 'label' => esc_html__( 'Breadcrumbs', 'aea' ) ] );
		$this->add_control( 'delimiter', [ 'label' => esc_html__( 'Separator', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => ' / ' ] );
		$this->end_controls_section();
	}

	/**
	 * Render native WooCommerce breadcrumbs.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'woocommerce_breadcrumb' ) ) {
			return;
		}
		$s         = $this->get_settings_for_display();
		$delimiter = esc_html( (string) ( $s['delimiter'] ?? ' / ' ) );
		echo '<div class="aea-woo-breadcrumbs">';
		woocommerce_breadcrumb( [ 'delimiter' => ' ' . $delimiter . ' ' ] );
		echo '</div>';
	}
}
