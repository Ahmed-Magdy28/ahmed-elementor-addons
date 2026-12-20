<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Images gallery widget with lazy-loaded thumbnails.
 */
final class Product_Images extends Widget_Base {

	public function get_name(): string { return 'aea_woo_product_images'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Images', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-images'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the main product image and gallery thumbnails.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		$gallery_ids = $product->get_gallery_image_ids();
		?>
		<div class="aea-woo-images">
			<div class="aea-woo-main-img"><?php echo wp_kses_post( $product->get_image( 'woocommerce_single', [ 'loading' => 'eager' ] ) ); ?></div>
			<?php if ( ! empty( $gallery_ids ) ) : ?>
				<div class="aea-woo-thumbs">
					<?php foreach ( $gallery_ids as $gid ) : ?>
						<?php echo wp_kses_post( wp_get_attachment_image( (int) $gid, 'woocommerce_gallery_thumbnail', false, [ 'loading' => 'lazy' ] ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
