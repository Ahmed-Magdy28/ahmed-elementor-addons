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
 * WooCommerce Related Products grid widget.
 */
final class Product_Related extends Widget_Base {

	public function get_name(): string { return 'aea_woo_related'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Related Products', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-related'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Register limit control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_rel', [ 'label' => esc_html__( 'Related Products', 'aea' ) ] );
		$this->add_control( 'limit', [ 'label' => esc_html__( 'Products Count', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 12, 'default' => 4 ] );
		$this->end_controls_section();
	}

	/**
	 * Render related products using wc_get_related_products().
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product || ! function_exists( 'wc_get_related_products' ) ) {
			Woo_Helper::editor_placeholder( __( 'Related products preview requires a product.', 'aea' ) );
			return;
		}
		$limit = max( 1, min( 12, absint( $this->get_settings_for_display( 'limit' ) ?? 4 ) ) );
		$ids   = wc_get_related_products( $product->get_id(), $limit );
		if ( empty( $ids ) ) {
			return;
		}
		echo '<div class="aea-woo-grid">';
		foreach ( $ids as $rid ) {
			$item = wc_get_product( (int) $rid );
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
