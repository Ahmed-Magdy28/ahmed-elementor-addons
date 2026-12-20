<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class CTA_Banner extends Widget_Base {

	public function get_name(): string { return 'aea_cta_banner'; }
	public function get_title(): string { return esc_html__( 'AEA CTA Banner', 'aea' ); }
	public function get_icon(): string { return 'eicon-call-to-action'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Content', 'aea' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Heading', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Ready to start your project?' ] );
		$this->add_control( 'description', [ 'label' => esc_html__( 'Description', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Let us build something fast, clean, and reliable.' ] );
		$this->add_control( 'btn_text', [ 'label' => esc_html__( 'Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Contact Us' ] );
		$this->add_control( 'btn_url', [ 'label' => esc_html__( 'Button Link', 'aea' ), 'type' => Controls_Manager::URL, 'default' => [ 'url' => '#' ] ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$url    = ! empty( $s['btn_url']['url'] ) ? $s['btn_url']['url'] : '#';
		$target = ! empty( $s['btn_url']['is_external'] ) ? ' target="_blank"' : '';
		$rels   = [];
		if ( ! empty( $s['btn_url']['is_external'] ) ) {
			$rels[] = 'noopener';
			$rels[] = 'noreferrer';
		}
		if ( ! empty( $s['btn_url']['nofollow'] ) ) {
			$rels[] = 'nofollow';
		}
		$rel_attr = ! empty( $rels ) ? ' rel="' . esc_attr( implode( ' ', $rels ) ) . '"' : '';
		?>
		<div class="aea-cta">
			<div class="aea-cta-text">
				<h2><?php echo esc_html( (string) ( $s['title'] ?? '' ) ); ?></h2>
				<p><?php echo esc_html( (string) ( $s['description'] ?? '' ) ); ?></p>
			</div>
			<?php if ( ! empty( $s['btn_text'] ) ) : ?>
				<a href="<?php echo esc_url( $url ); ?>" class="aea-btn"<?php echo $target . $rel_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $s['btn_text'] ); ?></a>
			<?php endif; ?>
		</div>
		<?php
	}
}