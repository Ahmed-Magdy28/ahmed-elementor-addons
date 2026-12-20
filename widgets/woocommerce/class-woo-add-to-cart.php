<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Single Product dynamic Add To Cart widget.
 */
final class Add_To_Cart extends Widget_Base {

	public function get_name(): string { return 'aea_woo_add_to_cart'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Single Add to Cart', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-add-to-cart'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the active product's add-to-cart action link/form.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		?>
		<div class="aea-woo-single-atc">
			<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="aea-btn" data-product_id="<?php echo esc_attr( (string) $product->get_id() ); ?>">
				<?php echo esc_html( $product->add_to_cart_text() ); ?>
			</a>
		</div>
		<?php
	}
}
