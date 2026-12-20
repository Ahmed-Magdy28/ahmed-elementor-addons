<?php
declare( strict_types=1 );

namespace AEA\Widgets\Woo;

use AEA\Includes\Woo_Helper;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WooCommerce Shop / Category Archive Description widget.
 */
final class Archive_Description extends Widget_Base {

	public function get_name(): string { return 'aea_woo_archive_description'; }
	public function get_title(): string { return esc_html__( 'AEA Woo Archive Description', 'aea' ); }
	public function get_icon(): string { return 'eicon-product-description'; }
	public function get_categories(): array { return [ 'woocommerce-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-woocommerce' ]; }

	/**
	 * Render the current product archive or taxonomy description.
	 */
	protected function render(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		$desc = '';
		if ( is_tax( [ 'product_cat', 'product_tag' ] ) ) {
			$desc = term_description();
		} elseif ( function_exists( 'wc_get_page_id' ) ) {
			$shop_id = wc_get_page_id( 'shop' );
			if ( $shop_id > 0 ) {
				$shop = get_post( $shop_id );
				$desc = $shop instanceof \WP_Post ? wp_kses_post( wpautop( $shop->post_content ) ) : '';
			}
		}

		if ( '' === trim( wp_strip_all_tags( $desc ) ) ) {
			Woo_Helper::editor_placeholder( __( 'WooCommerce archive description will appear here.', 'aea' ) );
			return;
		}
		echo '<div class="aea-woo-archive-desc">' . wp_kses_post( $desc ) . '</div>';
	}
}
