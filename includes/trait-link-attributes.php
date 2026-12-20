<?php
declare( strict_types=1 );

namespace AEA\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper trait for rendering safe HTML anchor attributes from Elementor URL controls.
 */
trait Link_Attributes {

	/**
	 * Build escaped target and rel attributes (enforces noopener noreferrer for external links).
	 *
	 * @param array<string, mixed> $link Elementor URL control value.
	 * @return string Attribute string ready to output inside an <a> tag.
	 */
	protected function get_link_attrs( array $link ): string {
		$attrs = '';
		$rels  = [];

		if ( ! empty( $link['is_external'] ) ) {
			$attrs .= ' target="_blank"';
			$rels[] = 'noopener';
			$rels[] = 'noreferrer';
		}

		if ( ! empty( $link['nofollow'] ) ) {
			$rels[] = 'nofollow';
		}

		if ( ! empty( $rels ) ) {
			$attrs .= ' rel="' . esc_attr( implode( ' ', $rels ) ) . '"';
		}

		return $attrs;
	}
}
