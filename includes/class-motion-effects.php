<?php
declare( strict_types=1 );

namespace AEA\Includes;

use Elementor\Controls_Stack;
use Elementor\Element_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers AEA Motion Effects (Sticky, Scrolling Effects, Mouse Effects),
 * outputs sanitized data attributes, and enqueues assets strictly on demand.
 */
final class Motion_Effects {

	private bool $enqueued = false;

	/**
	 * Hook into Elementor control registration, asset registration, and frontend render.
	 */
	public function register(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
		add_action( 'elementor/element/after_section_end', [ $this, 'maybe_add_controls' ], 12, 2 );
		add_action( 'elementor/frontend/before_render', [ $this, 'apply_attributes' ] );
	}

	/**
	 * Register motion CSS/JS without enqueuing them globally.
	 */
	public function register_assets(): void {
		wp_register_style( 'aea-motion-effects', AEA_PLUGIN_URL . 'assets/css/aea-motion-effects.css', [], AEA_VERSION );
		wp_register_script( 'aea-motion-effects', AEA_PLUGIN_URL . 'assets/js/aea-motion-effects.js', [], AEA_VERSION, true );
	}

	/**
	 * Attach AEA Motion Effects controls after Elementor's native section_effects.
	 *
	 * @param Controls_Stack $element    Elementor controls stack (guarded for Element_Base).
	 * @param string         $section_id Ended section ID.
	 */
	public function maybe_add_controls( Controls_Stack $element, string $section_id ): void {
		if ( ! $element instanceof Element_Base || 'section_effects' !== $section_id ) {
			return;
		}
		if ( $element->get_controls( 'aea_m_sticky' ) ) {
			return;
		}
		Motion_Controls::add( $element );
	}

	/**
	 * Attach sanitized sticky classes and data-aea-motion JSON only when effects are enabled.
	 *
	 * @param Element_Base $element Element being rendered.
	 */
	public function apply_attributes( Element_Base $element ): void {
		$s      = $element->get_settings_for_display();
		$sticky = (string) ( $s['aea_m_sticky'] ?? '' );
		$config = $this->build_motion_config( is_array( $s ) ? $s : [] );

		if ( '' === $sticky && empty( $config ) ) {
			return; // Zero overhead for elements without motion effects.
		}

		if ( in_array( $sticky, [ 'top', 'bottom' ], true ) ) {
			$offset  = max( 0, min( 400, absint( $s['aea_m_sticky_offset'] ?? 0 ) ) );
			$z_index = max( 0, min( 9999, absint( $s['aea_m_sticky_z'] ?? 20 ) ) );
			$devices = is_array( $s['aea_m_sticky_devices'] ?? null ) ? $s['aea_m_sticky_devices'] : [ 'desktop', 'tablet', 'mobile' ];

			$classes = [ 'aea-sticky', 'aea-sticky-' . $sticky ];
			foreach ( [ 'desktop', 'tablet', 'mobile' ] as $dev ) {
				if ( ! in_array( $dev, $devices, true ) ) {
					$classes[] = 'aea-sticky-off-' . $dev;
				}
			}

			$element->add_render_attribute( '_wrapper', 'class', implode( ' ', $classes ) );
			$element->add_render_attribute( '_wrapper', 'style', sprintf( '--aea-sticky-offset:%dpx;--aea-sticky-z:%d;', $offset, $z_index ) );
		}

		if ( ! empty( $config ) ) {
			$element->add_render_attribute( '_wrapper', 'data-aea-motion', (string) wp_json_encode( $config ) );
		}

		$this->enqueue_once();
	}

	/**
	 * Build a strictly validated motion config array for JS consumption.
	 *
	 * @param array<string, mixed> $s Element settings.
	 * @return array<string, array<string, int|string>>
	 */
	private function build_motion_config( array $s ): array {
		$cfg = [];

		if ( 'yes' === ( $s['aea_m_scroll'] ?? '' ) ) {
			$this->append_effect( $cfg, 'vScroll', $s['aea_m_vscroll_dir'] ?? '', [ 'up', 'down' ], $s['aea_m_vscroll_spd']['size'] ?? 4 );
			$this->append_effect( $cfg, 'hScroll', $s['aea_m_hscroll_dir'] ?? '', [ 'left', 'right' ], $s['aea_m_hscroll_spd']['size'] ?? 4 );
			$this->append_effect( $cfg, 'fade', $s['aea_m_fade_dir'] ?? '', [ 'in', 'out' ], $s['aea_m_fade_spd']['size'] ?? 5 );
			$this->append_effect( $cfg, 'scale', $s['aea_m_scale_dir'] ?? '', [ 'up', 'down' ], $s['aea_m_scale_spd']['size'] ?? 4 );
		}

		if ( 'yes' === ( $s['aea_m_mouse'] ?? '' ) ) {
			$this->append_effect( $cfg, 'track', $s['aea_m_track_dir'] ?? '', [ 'opposite', 'direct' ], $s['aea_m_track_spd']['size'] ?? 3 );
			$this->append_effect( $cfg, 'tilt', $s['aea_m_tilt_dir'] ?? '', [ 'direct', 'opposite' ], $s['aea_m_tilt_spd']['size'] ?? 3 );
		}

		return $cfg;
	}

	/**
	 * Validate direction allowlist and clamp speed (1-10) before storing an effect.
	 *
	 * @param array<string, array<string, int|string>> $cfg     Target config map.
	 * @param string                                   $key     Effect key.
	 * @param mixed                                    $dir     Raw direction.
	 * @param array<int, string>                       $allowed Allowed direction values.
	 * @param mixed                                    $speed   Raw speed value.
	 */
	private function append_effect( array &$cfg, string $key, $dir, array $allowed, $speed ): void {
		$dir_str = (string) $dir;
		if ( in_array( $dir_str, $allowed, true ) ) {
			$cfg[ $key ] = [
				'dir'   => $dir_str,
				'speed' => max( 1, min( 10, absint( $speed ) ) ),
			];
		}
	}

	/**
	 * Enqueue motion CSS & JS once per page when first used.
	 */
	private function enqueue_once(): void {
		if ( ! $this->enqueued ) {
			wp_enqueue_style( 'aea-motion-effects' );
			wp_enqueue_script( 'aea-motion-effects' );
			$this->enqueued = true;
		}
	}
}
