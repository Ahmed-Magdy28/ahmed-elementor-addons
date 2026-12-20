<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Embeds any saved Elementor Library template by ID with recursion protection.
 */
final class Template_Embed extends Widget_Base {

	/** @var array<int, bool> Prevent infinite self-embedding loops. */
	private static array $rendering = [];

	public function get_name(): string { return 'aea_template_embed'; }
	public function get_title(): string { return esc_html__( 'AEA Template Embed', 'aea' ); }
	public function get_icon(): string { return 'eicon-document-file'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }

	/**
	 * Fetch saved Elementor templates as ID => title options.
	 *
	 * @return array<string, string>
	 */
	private function get_templates(): array {
		$options = [ '' => esc_html__( '— Select Template —', 'aea' ) ];
		$posts   = get_posts(
			[
				'post_type'              => 'elementor_library',
				'posts_per_page'         => 100,
				'post_status'            => 'publish',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);
		foreach ( $posts as $post ) {
			$options[ (string) $post->ID ] = $post->post_title;
		}
		return $options;
	}

	/**
	 * Register template selector control.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_template', [ 'label' => esc_html__( 'Template', 'aea' ) ] );
		$this->add_control( 'template_id', [ 'label' => esc_html__( 'Choose Template', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => $this->get_templates(), 'default' => '' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the selected Elementor template content safely.
	 */
	protected function render(): void {
		$s  = $this->get_settings_for_display();
		$id = absint( $s['template_id'] ?? 0 );
		if ( 0 === $id || isset( self::$rendering[ $id ] ) ) {
			return;
		}

		self::$rendering[ $id ] = true;
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Elementor frontend engine.
		echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id, true );
		unset( self::$rendering[ $id ] );
	}
}
