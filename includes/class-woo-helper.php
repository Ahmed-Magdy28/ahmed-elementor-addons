<?php
declare( strict_types=1 );

namespace AEA\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared WooCommerce helper to safely resolve the active \WC_Product object
 * with an Elementor editor preview fallback so widgets never fatal when null.
 */
final class Woo_Helper {

	/**
	 * Safely resolve a \WC_Product for the current context or editor preview.
	 *
	 * @param int $product_id Optional explicit product ID.
	 * @return \WC_Product|null
	 */
	public static function get_product( int $product_id = 0 ): ?\WC_Product {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product' ) ) {
			return null;
		}

		if ( $product_id > 0 ) {
			$product = wc_get_product( $product_id );
			return $product instanceof \WC_Product ? $product : null;
		}

		global $product;
		if ( $product instanceof \WC_Product ) {
			return $product;
		}

		$post = get_post();
		if ( $post instanceof \WP_Post && 'product' === $post->post_type ) {
			$found = wc_get_product( $post->ID );
			if ( $found instanceof \WC_Product ) {
				return $found;
			}
		}

		// Editor preview fallback: load latest published product.
		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() && function_exists( 'wc_get_products' ) ) {
			$preview = wc_get_products( [ 'limit' => 1, 'status' => 'publish', 'return' => 'objects' ] );
			if ( ! empty( $preview ) && $preview[0] instanceof \WC_Product ) {
				return $preview[0];
			}
		}

		return null;
	}

	/**
	 * Render a subtle placeholder notice when inside Elementor edit mode.
	 *
	 * @param string $message Message to display.
	 */
	public static function editor_placeholder( string $message ): void {
		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<p class="aea-woo-empty">' . esc_html( $message ) . '</p>';
		}
	}
}
