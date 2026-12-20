<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Table of Contents widget that auto-generates anchor links from H2/H3 headings via vanilla JS.
 */
final class TOC extends Widget_Base {

	public function get_name(): string { return 'aea_toc'; }
	public function get_title(): string { return esc_html__( 'AEA Table of Contents', 'aea' ); }
	public function get_icon(): string { return 'eicon-table-of-contents'; }
	public function get_categories(): array { return [ 'theme-elements-single' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register TOC title, target selector, and heading level controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_toc', [ 'label' => esc_html__( 'Table of Contents', 'aea' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Table of Contents' ] );
		$this->add_control( 'container', [ 'label' => esc_html__( 'Content Selector', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'main, article, .elementor-location-single, body' ] );
		$this->add_control( 'headings', [ 'label' => esc_html__( 'Heading Tags', 'aea' ), 'type' => Controls_Manager::SELECT, 'options' => [ 'h2' => 'H2 Only', 'h2,h3' => 'H2 & H3', 'h2,h3,h4' => 'H2, H3 & H4' ], 'default' => 'h2,h3' ] );
		$this->add_control( 'empty_text', [ 'label' => esc_html__( 'Empty Fallback', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'No headings found.' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the TOC shell populated client-side from document headings.
	 */
	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$allowed = [ 'h2', 'h2,h3', 'h2,h3,h4' ];
		$tags    = in_array( $s['headings'] ?? 'h2,h3', $allowed, true ) ? (string) $s['headings'] : 'h2,h3';
		?>
		<nav class="aea-toc" aria-label="<?php echo esc_attr( (string) ( $s['title'] ?? __( 'Table of Contents', 'aea' ) ) ); ?>" data-container="<?php echo esc_attr( (string) ( $s['container'] ?? 'body' ) ); ?>" data-headings="<?php echo esc_attr( $tags ); ?>" data-empty="<?php echo esc_attr( (string) ( $s['empty_text'] ?? '' ) ); ?>">
			<?php if ( ! empty( $s['title'] ) ) : ?>
				<h3 class="aea-toc-title"><?php echo esc_html( (string) $s['title'] ); ?></h3>
			<?php endif; ?>
			<ol class="aea-toc-list"></ol>
		</nav>
		<?php
	}
}
