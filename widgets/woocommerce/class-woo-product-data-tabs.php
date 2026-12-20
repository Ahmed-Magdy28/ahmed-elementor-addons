<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Data Tabs widget (Description / Attributes / Reviews).
 */
final class Product_Data_Tabs extends Widget_Base {

	public function get_name(): string { return 'aea_woo_data_tabs'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Data Tabs', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-tabs'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the product full description and attributes cleanly.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		$desc = $product->get_description();
		?>
		<div class="aea-woo-tabs">
			<?php if ( '' !== trim( wp_strip_all_tags( $desc ) ) ) : ?>
				<section class="aea-woo-tab-sec">
					<h3><?php esc_html_e( 'Description', 'aea' ); ?></h3>
					<?php echo wp_kses_post( wpautop( $desc ) ); ?>
				</section>
			<?php endif; ?>
			<?php if ( function_exists( 'wc_display_product_attributes' ) && $product->has_attributes() ) : ?>
				<section class="aea-woo-tab-sec">
					<h3><?php esc_html_e( 'Additional Information', 'aea' ); ?></h3>
					<?php wc_display_product_attributes( $product ); ?>
				</section>
			<?php endif; ?>
		</div>
		<?php
	}
}
