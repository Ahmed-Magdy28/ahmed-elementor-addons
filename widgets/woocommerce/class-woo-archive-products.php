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
 * WooCommerce Archive Products grid widget.
 */
final class Archive_Products extends Widget_Base {

	public function get_name(): string { return 'aea_woo_archive_products'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Archive Products', 'aea' ); }
	public function get_icon(): string { return 'eicon-products'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Register columns and products-per-page controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_archive', [ 'label' => esc_html__( 'Archive Settings', 'aea' ) ] );
		$this->add_control( 'columns', [ 'label' => esc_html__( 'Columns', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 6, 'default' => 4 ] );
		$this->add_control( 'limit', [ 'label' => esc_html__( 'Limit', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 48, 'default' => 12 ] );
		$this->end_controls_section();
	}

	/**
	 * Render the WooCommerce archive product loop via safe shortcode.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		$s       = $this->get_settings_for_display();
		$columns = max( 1, min( 6, absint( $s['columns'] ?? 4 ) ) );
		$limit   = max( 1, min( 48, absint( $s['limit'] ?? 12 ) ) );
		$term    = get_queried_object();
		$cat     = ( $term instanceof \WP_Term && 'product_cat' === $term->taxonomy ) ? $term->slug : '';

		echo '<div class="aea-woo-archive">';
		$sc = sprintf( '[products columns="%d" limit="%d" paginate="true"%s]', $columns, $limit, '' !== $cat ? ' category="' . esc_attr( $cat ) . '"' : '' );
		echo do_shortcode( $sc );
		echo '</div>';
	}
}
