<?php
declare( strict_types=1 );

namespace AEA\Widgets\WooCommerce;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom WooCommerce Add to Cart Button targeting any product ID.
 */
final class WC_Add_To_Cart extends Widget_Base {

	public function get_name(): string { return 'aea_wc_add_to_cart'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Add to Cart', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-add-to-cart'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register product ID and button text controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_btn', [ 'label' => esc_html__( 'Add to Cart', 'aea' ) ] );
		$this->add_control( 'product_id', [ 'label' => esc_html__( 'Product ID', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'default' => 0 ] );
		$this->add_control( 'button_text', [ 'label' => esc_html__( 'Custom Label (Optional)', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the add-to-cart button for the selected WooCommerce product.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
			return;
		}

		$s       = $this->get_settings_for_display();
		$pid     = absint( $s['product_id'] ?? 0 );
		$product = $pid > 0 ? wc_get_product( $pid ) : false;

		if ( ! $product instanceof \WC_Product ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Enter a valid WooCommerce Product ID.', 'aea' ) . '</p>';
			}
			return;
		}

		$label = trim( (string) ( $s['button_text'] ?? '' ) );
		if ( '' === $label ) {
			$label = $product->add_to_cart_text();
		}
		?>
		<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="aea-btn aea-wc-add-btn" data-product_id="<?php echo esc_attr( (string) $product->get_id() ); ?>">
			<?php echo esc_html( $label ); ?>
		</a>
		<?php
	}
}
