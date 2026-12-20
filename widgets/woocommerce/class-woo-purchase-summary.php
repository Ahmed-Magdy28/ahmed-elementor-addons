<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Purchase Summary (Order Received / Thank You) widget.
 */
final class Purchase_Summary extends Widget_Base {

	public function get_name(): string { return 'aea_woo_purchase_summary'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Purchase Summary', 'aea' ); }
	public function get_icon(): string { return 'eicon-purchase-summary'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render order summary details when viewing the thank-you endpoint.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_order' ) ) {
			return;
		}
		$order_id = absint( get_query_var( 'order-received', 0 ) );
		$key      = isset( $_GET['key'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$order    = $order_id > 0 ? wc_get_order( $order_id ) : false;

		if ( ! $order instanceof \WC_Order || '' === $key || ! hash_equals( $order->get_order_key(), $key ) ) {
			Woo_Helper::editor_placeholder( __( 'Purchase summary appears on the Order Received thank-you page.', 'aea' ) );
			return;
		}
		?>
		<div class="aea-woo-summary">
			<h3><?php esc_html_e( 'Thank you for your order!', 'aea' ); ?></h3>
			<ul>
				<li><strong><?php esc_html_e( 'Order #:', 'aea' ); ?></strong> <?php echo esc_html( $order->get_order_number() ); ?></li>
				<li><strong><?php esc_html_e( 'Date:', 'aea' ); ?></strong> <?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></li>
				<li><strong><?php esc_html_e( 'Total:', 'aea' ); ?></strong> <?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></li>
				<li><strong><?php esc_html_e( 'Payment Method:', 'aea' ); ?></strong> <?php echo esc_html( $order->get_payment_method_title() ); ?></li>
			</ul>
		</div>
		<?php
	}
}
