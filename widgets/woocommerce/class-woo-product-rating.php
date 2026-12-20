<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Product Rating widget showing average stars and review count.
 */
final class Product_Rating extends Widget_Base {

	public function get_name(): string { return 'aea_woo_product_rating'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Product Rating', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-rating'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render star rating and review count.
	 */
	protected function render(): void {
		$product = Woo_Helper::get_product();
		if ( ! $product ) {
			Woo_Helper::editor_placeholder( __( 'No product found for preview.', 'aea' ) );
			return;
		}
		$stars = max( 0, min( 5, (int) round( (float) $product->get_average_rating() ) ) );
		$count = (int) $product->get_review_count();
		?>
		<div class="aea-woo-rating" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'aea' ), $stars ) ); ?>">
			<span class="aea-woo-stars"><?php echo esc_html( str_repeat( '★', $stars ) . str_repeat( '☆', 5 - $stars ) ); ?></span>
			<span class="aea-woo-review-count"><?php echo esc_html( sprintf( _n( '(%d review)', '(%d reviews)', $count, 'aea' ), $count ) ); ?></span>
		</div>
		<?php
	}
}
