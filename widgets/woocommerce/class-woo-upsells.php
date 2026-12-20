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
 * WooCommerce Upsells Products grid widget.
 */
final class Upsells extends Widget_Base {

	public function get_name(): string { return 'aea_woo_upsells'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Upsells', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-upsell'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Register upsell count limit control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_up', [ 'label' => esc_html__( 'Upsells', 'aea' ) ] );
		$this->add_control( 'limit', [ 'label' => esc_html__( 'Products Count', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 12, 'default' => 4 ] );
		$this->end_controls_section();
	}

	/**
	 * Render upsell products configured on the active product.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'Upsells preview requires a product.', 'aea' ) );
			return;
		}
		$limit = max( 1, min( 12, absint( $this->get_settings_for_display( 'limit' ) ?? 4 ) ) );
		$ids   = array_slice( $product->get_upsell_ids(), 0, $limit );
		if ( empty( $ids ) ) {
			Woo_Helper::editor_placeholder( __( 'No upsells assigned to this product.', 'aea' ) );
			return;
		}
		echo '<div class="aea-woo-grid">';
		foreach ( $ids as $uid ) {
			$item = wc_get_product( (int) $uid );
			if ( ! $item instanceof \WC_Product ) {
				continue;
			}
			$link = (string) get_permalink( $item->get_id() );
			?>
			<article class="aea-woo-card">
				<a href="<?php echo esc_url( $link ); ?>"><?php echo wp_kses_post( $item->get_image( 'woocommerce_thumbnail', [ 'loading' => 'lazy' ] ) ); ?></a>
				<h4><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $item->get_name() ); ?></a></h4>
				<div class="aea-woo-price"><?php echo wp_kses_post( $item->get_price_html() ); ?></div>
			</article>
			<?php
		}
		echo '</div>';
	}
}
