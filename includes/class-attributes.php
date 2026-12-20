<?php
declare( strict_types=1 );

namespace AEA;

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Element_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds Custom HTML Attributes (`key|value`) under Elementor's Advanced tab
 * for every Widget, Section, Column, and Container with strict XSS hardening.
 */
final class Attributes {

	/** @var array<int, string> Explicitly disallowed attribute keys. */
	private const BLOCKED_KEYS = [ 'srcdoc', 'formaction', 'xlink:href' ];

	/**
	 * Register Elementor hooks for attribute controls and frontend rendering.
	 */
	public function register(): void {
		add_action( 'elementor/element/after_section_end', [ $this, 'add_controls' ], 13, 2 );
		add_action( 'elementor/frontend/before_render', [ $this, 'apply_attributes' ] );
	}

	/**
	 * Check whether the current user is permitted to edit/save custom attributes.
	 */
	private function can_edit(): bool {
		return current_user_can( 'unfiltered_html' ) || current_user_can( 'manage_options' );
	}

	/**
	 * Append Custom Attributes (AEA) section inside the Advanced tab.
	 *
	 * @param Controls_Stack $element    Elementor controls stack instance.
	 * @param string         $section_id ID of the section that just ended.
	 */
	public function add_controls( Controls_Stack $element, string $section_id ): void {
		if ( ! $element instanceof Element_Base ) {
			return;
		}
		if ( ! in_array( $section_id, [ 'section_custom_attributes_pro', 'section_custom_css_pro', '_section_responsive' ], true ) ) {
			return;
		}
		if ( $element->get_controls( 'aea_custom_attributes' ) || ! $this->can_edit() ) {
			return;
		}

		$element->start_controls_section(
			'aea_section_attributes',
			[
				'label' => esc_html__( 'Custom Attributes (AEA)', 'aea' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);
		$element->add_control(
			'aea_custom_attributes',
			[
				'label'       => esc_html__( 'Attributes', 'aea' ),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic'     => [ 'active' => true ],
				'placeholder' => "data-cta|hero\naria-label|Main Section\nrole|region",
				'description' => esc_html__( 'One attribute per line using key|value syntax. Inline event handlers (on*) and unsafe URI schemes are blocked.', 'aea' ),
			]
		);
		$element->end_controls_section();
	}

	/**
	 * Parse and apply validated custom attributes to the element wrapper.
	 *
	 * @param Element_Base $element Element being rendered.
	 */
	public function apply_attributes( Element_Base $element ): void {
		$raw = $element->get_settings_for_display( 'aea_custom_attributes' );
		if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
			return; // Zero overhead when empty.
		}

		$lines = preg_split( '/\r\n|\r|\n/', $raw ) ?: [];
		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line || false === strpos( $line, '|' ) ) {
				continue;
			}

			[ $key, $value ] = explode( '|', $line, 2 );
			$key   = strtolower( trim( $key ) );
			$value = trim( $value );

			if ( ! $this->is_safe_attribute( $key, $value ) ) {
				continue;
			}

			$element->add_render_attribute( '_wrapper', $key, $value, true );
		}
	}

	/**
	 * Validate attribute key and value against strict allowlist/blocklist security rules.
	 *
	 * @param string $key   Normalized lowercase attribute name.
	 * @param string $value Attribute value.
	 */
	private function is_safe_attribute( string $key, string $value ): bool {
		if ( '' === $key || 1 !== preg_match( '/^[a-z0-9\-_:]+$/', $key ) ) {
			return false;
		}
		// Block inline JS event handlers (onclick, onerror, onload, etc.).
		if ( 0 === strpos( $key, 'on' ) || in_array( $key, self::BLOCKED_KEYS, true ) ) {
			return false;
		}
		// Block unsafe URI schemes inside values.
		if ( preg_match( '/(javascript|vbscript)\s*:/i', $value ) ) {
			return false;
		}
		if ( preg_match( '/data\s*:\s*(text\/html|image\/svg\+xml|application\/javascript|text\/javascript)/i', $value ) ) {
			return false;
		}
		return true;
	}
}
