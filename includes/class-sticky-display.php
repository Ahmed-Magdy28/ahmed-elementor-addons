<?php
declare( strict_types=1 );

namespace AEA\Includes;

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Element_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds lightweight CSS Sticky positioning and Display Conditions (login status & date range)
 * to Elementor widgets, sections, columns, and containers under the Advanced tab.
 */
final class Sticky_Display {

	/**
	 * Register Elementor hooks for controls and frontend visibility filtering.
	 */
	public function register(): void {
		add_action( 'elementor/element/after_section_end', [ $this, 'add_controls' ], 11, 2 );
		add_filter( 'elementor/frontend/widget/should_render', [ $this, 'should_render' ], 10, 2 );
		add_filter( 'elementor/frontend/section/should_render', [ $this, 'should_render' ], 10, 2 );
		add_filter( 'elementor/frontend/container/should_render', [ $this, 'should_render' ], 10, 2 );
	}

	/**
	 * Add Sticky & Display Conditions controls inside Advanced tab.
	 *
	 * @param Controls_Stack $element    Elementor controls stack instance.
	 * @param string         $section_id ID of the section that just ended.
	 */
	public function add_controls( Controls_Stack $element, string $section_id ): void {
		if ( ! $element instanceof Element_Base || ! in_array( $section_id, [ 'aea_section_custom_css', '_section_responsive' ], true ) ) {
			return;
		}
		if ( $element->get_controls( 'aea_sticky_enable' ) ) {
			return;
		}

		$element->start_controls_section( 'aea_section_sticky_display', [ 'label' => esc_html__( 'Sticky & Display (AEA)', 'aea' ), 'tab' => Controls_Manager::TAB_ADVANCED ] );
		$element->add_control(
			'aea_sticky_enable',
			[
				'label'        => esc_html__( 'Enable CSS Sticky', 'aea' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'aea-sticky-',
				'selectors'    => [ '{{WRAPPER}}' => 'position: sticky; z-index: 20;' ],
			]
		);
		$element->add_control(
			'aea_sticky_top',
			[
				'label'     => esc_html__( 'Sticky Top Offset (px)', 'aea' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 20,
				'condition' => [ 'aea_sticky_enable' => 'yes' ],
				'selectors' => [ '{{WRAPPER}}' => 'top: {{VALUE}}px;' ],
			]
		);
		$element->add_control(
			'aea_display_login',
			[
				'label'   => esc_html__( 'Visibility (Login Status)', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'all'        => esc_html__( 'Everyone', 'aea' ),
					'logged_in'  => esc_html__( 'Logged In Only', 'aea' ),
					'logged_out' => esc_html__( 'Logged Out Only', 'aea' ),
				],
				'default' => 'all',
			]
		);
		$element->add_control( 'aea_display_from', [ 'label' => esc_html__( 'Show From (UTC)', 'aea' ), 'type' => Controls_Manager::DATE_TIME, 'default' => '' ] );
		$element->add_control( 'aea_display_until', [ 'label' => esc_html__( 'Show Until (UTC)', 'aea' ), 'type' => Controls_Manager::DATE_TIME, 'default' => '' ] );
		$element->end_controls_section();
	}

	/**
	 * Evaluate lightweight login status and date-range display conditions on frontend.
	 *
	 * @param bool         $should_render Current render decision.
	 * @param Element_Base $element       Elementor element.
	 * @return bool
	 */
	public function should_render( bool $should_render, Element_Base $element ): bool {
		if ( ! $should_render || \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			return $should_render;
		}

		$s     = $element->get_settings_for_display();
		$login = (string) ( $s['aea_display_login'] ?? 'all' );

		if ( 'logged_in' === $login && ! is_user_logged_in() ) {
			return false;
		}
		if ( 'logged_out' === $login && is_user_logged_in() ) {
			return false;
		}

		$now  = time();
		$from = ! empty( $s['aea_display_from'] ) ? strtotime( (string) $s['aea_display_from'] . ' UTC' ) : false;
		$to   = ! empty( $s['aea_display_until'] ) ? strtotime( (string) $s['aea_display_until'] . ' UTC' ) : false;

		if ( false !== $from && $now < $from ) {
			return false;
		}
		if ( false !== $to && $now > $to ) {
			return false;
		}

		return true;
	}
}
