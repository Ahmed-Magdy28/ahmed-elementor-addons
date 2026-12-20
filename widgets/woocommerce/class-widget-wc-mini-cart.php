<?php
declare( strict_types=1 );

namespace AEA\Widgets\WooCommerce;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight WooCommerce Mini Cart / Cart Icon widget with live item count.
 */
final class WC_Mini_Cart extends Widget_Base {

	public function get_name(): string { return 'aea_wc_mini_cart'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Mini Cart', 'aea' ); }
	public function get_icon(): string { return 'eicon-cart-medium'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register cart label and subtotal visibility controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_cart', [ 'label' => esc_html__( 'Mini Cart', 'aea' ) ] );
		$this->add_control( 'label', [ 'label' => esc_html__( 'Aria / Text Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Cart' ] );
		$this->add_control( 'show_total', [ 'label' => esc_html__( 'Show Subtotal', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the cart link with item count badge and optional subtotal.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_cart_url' ) ) {
			return;
		}

		$s     = $this->get_settings_for_display();
		$cart  = WC()->cart;
		$count = $cart ? (int) $cart->get_cart_contents_count() : 0;
		$total = $cart ? $cart->get_cart_subtotal() : '';
		$label = (string) ( $s['label'] ?? __( 'Cart', 'aea' ) );
		?>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="aea-wc-mini-cart" aria-label="<?php echo esc_attr( sprintf( __( '%1$s (%2$d items)', 'aea' ), $label, $count ) ); ?>">
			<span class="aea-wc-cart-icon" aria-hidden="true">&#128722;</span>
			<span class="aea-wc-cart-count"><?php echo esc_html( (string) $count ); ?></span>
			<?php if ( 'yes' === ( $s['show_total'] ?? 'yes' ) && '' !== $total ) : ?>
				<span class="aea-wc-cart-total"><?php echo wp_kses_post( $total ); ?></span>
			<?php endif; ?>
		</a>
		<?php
	}
}
