<?php
declare( strict_types=1 );

namespace AEA\Includes;

use Elementor\Controls_Manager;
use Elementor\Element_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Defines AEA Motion Effects controls (Sticky, Scrolling Effects, Mouse Effects)
 * inside Elementor's Advanced tab for widgets, sections, columns, and containers.
 */
final class Motion_Controls {

	/**
	 * Register the AEA Motion Effects controls section on the given element.
	 *
	 * @param Element_Base $element Elementor element instance.
	 */
	public static function add( Element_Base $element ): void {
		$element->start_controls_section(
			'aea_section_motion_effects',
			[
				'label' => esc_html__( 'AEA Motion Effects', 'aea' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		self::add_sticky_controls( $element );
		self::add_scroll_controls( $element );
		self::add_mouse_controls( $element );

		$element->end_controls_section();
	}

	/**
	 * Sticky positioning controls.
	 *
	 * @param Element_Base $el Element instance.
	 */
	private static function add_sticky_controls( Element_Base $el ): void {
		$el->add_control( 'aea_m_sticky_head', [ 'label' => esc_html__( 'Sticky', 'aea' ), 'type' => Controls_Manager::HEADING ] );
		$el->add_control(
			'aea_m_sticky',
			[
				'label'   => esc_html__( 'Sticky', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [ '' => 'None', 'top' => 'Top', 'bottom' => 'Bottom' ],
				'default' => '',
			]
		);
		$el->add_control( 'aea_m_sticky_offset', [ 'label' => esc_html__( 'Sticky Offset (px)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 400, 'default' => 0, 'condition' => [ 'aea_m_sticky!' => '' ] ] );
		$el->add_control( 'aea_m_sticky_z', [ 'label' => esc_html__( 'Z-Index', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 9999, 'default' => 20, 'condition' => [ 'aea_m_sticky!' => '' ] ] );
		$el->add_control(
			'aea_m_sticky_devices',
			[
				'label'       => esc_html__( 'Sticky On', 'aea' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => [ 'desktop' => 'Desktop', 'tablet' => 'Tablet', 'mobile' => 'Mobile' ],
				'default'     => [ 'desktop', 'tablet', 'mobile' ],
				'condition'   => [ 'aea_m_sticky!' => '' ],
			]
		);
	}

	/**
	 * Scroll-linked parallax, transparency, and scale controls.
	 *
	 * @param Element_Base $el Element instance.
	 */
	private static function add_scroll_controls( Element_Base $el ): void {
		$el->add_control( 'aea_m_scroll_head', [ 'label' => esc_html__( 'Scrolling Effects', 'aea' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$el->add_control( 'aea_m_scroll', [ 'label' => esc_html__( 'Enable Scrolling Effects', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '' ] );

		$el->add_control( 'aea_m_vscroll_dir', [ 'label' => esc_html__( 'Vertical Scroll', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ '' => 'Off', 'up' => 'Up', 'down' => 'Down' ], 'default' => '', 'condition' => [ 'aea_m_scroll' => 'yes' ] ] );
		$el->add_control( 'aea_m_vscroll_spd', [ 'label' => esc_html__( 'Vertical Speed (1-10)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 1, 'max' => 10 ] ], 'default' => [ 'size' => 4 ], 'condition' => [ 'aea_m_scroll' => 'yes', 'aea_m_vscroll_dir!' => '' ] ] );

		$el->add_control( 'aea_m_hscroll_dir', [ 'label' => esc_html__( 'Horizontal Scroll', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ '' => 'Off', 'left' => 'Left', 'right' => 'Right' ], 'default' => '', 'condition' => [ 'aea_m_scroll' => 'yes' ] ] );
		$el->add_control( 'aea_m_hscroll_spd', [ 'label' => esc_html__( 'Horizontal Speed (1-10)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 1, 'max' => 10 ] ], 'default' => [ 'size' => 4 ], 'condition' => [ 'aea_m_scroll' => 'yes', 'aea_m_hscroll_dir!' => '' ] ] );

		$el->add_control( 'aea_m_fade_dir', [ 'label' => esc_html__( 'Transparency', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ '' => 'Off', 'in' => 'Fade In', 'out' => 'Fade Out' ], 'default' => '', 'condition' => [ 'aea_m_scroll' => 'yes' ] ] );
		$el->add_control( 'aea_m_fade_spd', [ 'label' => esc_html__( 'Fade Speed (1-10)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 1, 'max' => 10 ] ], 'default' => [ 'size' => 5 ], 'condition' => [ 'aea_m_scroll' => 'yes', 'aea_m_fade_dir!' => '' ] ] );

		$el->add_control( 'aea_m_scale_dir', [ 'label' => esc_html__( 'Scale', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ '' => 'Off', 'up' => 'Scale Up', 'down' => 'Scale Down' ], 'default' => '', 'condition' => [ 'aea_m_scroll' => 'yes' ] ] );
		$el->add_control( 'aea_m_scale_spd', [ 'label' => esc_html__( 'Scale Speed (1-10)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 1, 'max' => 10 ] ], 'default' => [ 'size' => 4 ], 'condition' => [ 'aea_m_scroll' => 'yes', 'aea_m_scale_dir!' => '' ] ] );
	}

	/**
	 * Pointer-driven mouse track and 3D tilt controls.
	 *
	 * @param Element_Base $el Element instance.
	 */
	private static function add_mouse_controls( Element_Base $el ): void {
		$el->add_control( 'aea_m_mouse_head', [ 'label' => esc_html__( 'Mouse Effects', 'aea' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$el->add_control( 'aea_m_mouse', [ 'label' => esc_html__( 'Enable Mouse Effects', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '' ] );

		$el->add_control( 'aea_m_track_dir', [ 'label' => esc_html__( 'Mouse Track', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ '' => 'Off', 'opposite' => 'Opposite', 'direct' => 'Direct' ], 'default' => '', 'condition' => [ 'aea_m_mouse' => 'yes' ] ] );
		$el->add_control( 'aea_m_track_spd', [ 'label' => esc_html__( 'Track Speed (1-10)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 1, 'max' => 10 ] ], 'default' => [ 'size' => 3 ], 'condition' => [ 'aea_m_mouse' => 'yes', 'aea_m_track_dir!' => '' ] ] );

		$el->add_control( 'aea_m_tilt_dir', [ 'label' => esc_html__( '3D Tilt', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ '' => 'Off', 'direct' => 'Direct', 'opposite' => 'Opposite' ], 'default' => '', 'condition' => [ 'aea_m_mouse' => 'yes' ] ] );
		$el->add_control( 'aea_m_tilt_spd', [ 'label' => esc_html__( 'Tilt Speed (1-10)', 'aea' ), 'type' => Controls_Manager::SLIDER, 'range' => [ 'px' => [ 'min' => 1, 'max' => 10 ] ], 'default' => [ 'size' => 3 ], 'condition' => [ 'aea_m_mouse' => 'yes', 'aea_m_tilt_dir!' => '' ] ] );
	}
}
