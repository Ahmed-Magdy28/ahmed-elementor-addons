<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Meta widget (SKU, Categories, Tags).
 */
final class Product_Meta extends Widget_Base {

	public function get_name(): string { return 'aea_woo_product_meta'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Meta', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-meta'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render SKU, categories, and tags for the current product.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		$sku  = (string) $product->get_sku();
		$cats = function_exists( 'wc_get_product_category_list' ) ? wc_get_product_category_list( $product->get_id(), ', ' ) : '';
		$tags = function_exists( 'wc_get_product_tag_list' ) ? wc_get_product_tag_list( $product->get_id(), ', ' ) : '';
		?>
		<ul class="aea-woo-meta">
			<?php if ( '' !== $sku ) : ?>
				<li><strong><?php esc_html_e( 'SKU:', 'aea' ); ?></strong> <?php echo esc_html( $sku ); ?></li>
			<?php endif; ?>
			<?php if ( is_string( $cats ) && '' !== $cats ) : ?>
				<li><strong><?php esc_html_e( 'Categories:', 'aea' ); ?></strong> <?php echo wp_kses_post( $cats ); ?></li>
			<?php endif; ?>
			<?php if ( is_string( $tags ) && '' !== $tags ) : ?>
				<li><strong><?php esc_html_e( 'Tags:', 'aea' ); ?></strong> <?php echo wp_kses_post( $tags ); ?></li>
			<?php endif; ?>
		</ul>
		<?php
	}
}
