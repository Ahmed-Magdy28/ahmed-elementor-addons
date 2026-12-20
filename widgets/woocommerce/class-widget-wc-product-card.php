<?php
declare( strict_types=1 );

namespace AEA\Widgets\WooCommerce;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Focused WooCommerce Product Price & Rating Card widget.
 */
final class WC_Product_Card extends Widget_Base {

	public function get_name(): string { return 'aea_wc_product_card'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Price & Rating Card', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-rating'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register product ID and rating toggle controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_card', [ 'label' => esc_html__( 'Product Card', 'aea' ) ] );
		$this->add_control( 'product_id', [ 'label' => esc_html__( 'Product ID', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'default' => 0 ] );
		$this->add_control( 'show_rating', [ 'label' => esc_html__( 'Show Rating', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_button', [ 'label' => esc_html__( 'Show View Button', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the product price and star rating card.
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

		$rating = (int) round( (float) $product->get_average_rating() );
		$stars  = max( 0, min( 5, $rating ) );
		?>
		<div class="aea-card aea-wc-price-card">
			<h3 class="aea-wc-title"><?php echo esc_html( $product->get_name() ); ?></h3>
			<div class="aea-wc-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			<?php if ( 'yes' === ( $s['show_rating'] ?? 'yes' ) ) : ?>
				<div class="aea-wc-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'aea' ), $stars ) ); ?>">
					<?php echo esc_html( str_repeat( '★', $stars ) . str_repeat( '☆', 5 - $stars ) ); ?>
				</div>
			<?php endif; ?>
			<?php if ( 'yes' === ( $s['show_button'] ?? 'yes' ) ) : ?>
				<a href="<?php echo esc_url( (string) get_permalink( $product->get_id() ) ); ?>" class="aea-btn"><?php esc_html_e( 'View Product', 'aea' ); ?></a>
			<?php endif; ?>
		</div>
		<?php
	}
}
