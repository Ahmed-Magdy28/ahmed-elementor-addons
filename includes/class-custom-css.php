<?php
declare( strict_types=1 );

namespace AEA\Includes;

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Core\Files\CSS\Post;
use Elementor\Element_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds a lightweight Custom CSS control (supporting the `selector` keyword)
 * to Elementor Free widgets, sections, columns, containers, and page settings.
 */
final class Custom_CSS {

	/**
	 * Register Elementor hooks for controls and CSS parsing.
	 */
	public function register(): void {
		add_action( 'elementor/element/after_section_end', [ $this, 'add_element_controls' ], 10, 2 );
		add_action( 'elementor/documents/register_controls', [ $this, 'add_page_controls' ] );
		add_action( 'elementor/element/parse_css', [ $this, 'parse_element_css' ], 10, 2 );
		add_action( 'elementor/css-file/post/parse', [ $this, 'parse_page_css' ] );
	}

	/**
	 * Check whether the current user is permitted to edit/save custom CSS.
	 */
	private function can_edit_css(): bool {
		return current_user_can( 'unfiltered_html' ) || current_user_can( 'manage_options' );
	}

	/**
	 * Strip dangerous sequences from raw CSS input.
	 *
	 * @param string $css Raw CSS string.
	 * @return string Sanitized CSS string.
	 */
	private function sanitize_css( string $css ): string {
		$css = preg_replace( '#</?\s*style[^>]*>#i', '', $css ) ?? '';
		$css = preg_replace( '/expression\s*\(/i', '', $css ) ?? '';
		$css = preg_replace( '/(javascript|vbscript|behavior)\s*:/i', '', $css ) ?? '';
		return trim( $css );
	}

	/**
	 * Append the Custom CSS (AEA) section inside the Advanced tab for all elements.
	 *
	 * @param Controls_Stack $element    Elementor controls stack instance.
	 * @param string         $section_id ID of the section that just ended.
	 */
	public function add_element_controls( Controls_Stack $element, string $section_id ): void {
		if ( ! $element instanceof Element_Base || ! in_array( $section_id, [ 'section_custom_css_pro', '_section_responsive' ], true ) ) {
			return;
		}
		if ( $element->get_controls( 'aea_custom_css' ) || ! $this->can_edit_css() ) {
			return;
		}
		$element->start_controls_section( 'aea_section_custom_css', [ 'label' => esc_html__( 'Custom CSS (AEA)', 'aea' ), 'tab' => Controls_Manager::TAB_ADVANCED ] );
		$element->add_control(
			'aea_custom_css',
			[
				'label'       => esc_html__( 'Custom CSS', 'aea' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'css',
				'render_type' => 'ui',
				'description' => esc_html__( 'Use "selector" to target this element wrapper.', 'aea' ),
			]
		);
		$element->end_controls_section();
	}

	/**
	 * Add page-level Custom CSS control in Elementor Page Settings.
	 *
	 * @param \Elementor\Core\Base\Document $document Elementor document instance.
	 */
	public function add_page_controls( $document ): void {
		if ( ! $this->can_edit_css() || ! method_exists( $document, 'start_controls_section' ) ) {
			return;
		}
		if ( method_exists( $document, 'get_controls' ) && $document->get_controls( 'aea_page_custom_css' ) ) {
			return;
		}
		$document->start_controls_section( 'aea_section_page_custom_css', [ 'label' => esc_html__( 'Custom CSS (AEA)', 'aea' ), 'tab' => Controls_Manager::TAB_ADVANCED ] );
		$document->add_control(
			'aea_page_custom_css',
			[
				'label'       => esc_html__( 'Page Custom CSS', 'aea' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'css',
				'render_type' => 'ui',
				'description' => esc_html__( 'Applied to this page only.', 'aea' ),
			]
		);
		$document->end_controls_section();
	}

	/**
	 * Parse and inject element-scoped CSS, replacing `selector` with the unique selector.
	 *
	 * @param Post         $post_css Elementor post CSS file.
	 * @param Element_Base $element  Element being rendered.
	 */
	public function parse_element_css( Post $post_css, Element_Base $element ): void {
		if ( $post_css instanceof \Elementor\Core\DynamicTags\Dynamic_CSS ) {
			return;
		}

		$raw = $element->get_settings( 'aea_custom_css' );
		if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
			return;
		}

		$css = $this->sanitize_css( $raw );
		if ( '' === $css ) {
			return;
		}

		$selector = $post_css->get_element_unique_selector( $element );
		$css      = str_replace( 'selector', $selector, $css );
		$post_css->get_stylesheet()->add_raw_css( sprintf( "/* AEA CSS: %s */\n%s\n", $element->get_id(), $css ) );
	}

	/**
	 * Parse and inject page-level Custom CSS into the post stylesheet.
	 *
	 * @param Post $post_css Elementor post CSS file.
	 */
	public function parse_page_css( Post $post_css ): void {
		$document = \Elementor\Plugin::$instance->documents->get( $post_css->get_post_id() );
		$raw      = $document ? $document->get_settings( 'aea_page_custom_css' ) : '';
		$css      = is_string( $raw ) ? $this->sanitize_css( $raw ) : '';
		if ( '' !== $css ) {
			$post_css->get_stylesheet()->add_raw_css( "/* AEA Page CSS */\n" . $css . "\n" );
		}
	}
}
