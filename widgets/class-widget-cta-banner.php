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
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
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
		$s   = $this->get_settings_for_display();
		$url = ! empty( $s['btn_url']['url'] ) ? esc_url( $s['btn_url']['url'] ) : '#';
		?>
		<div class="aea-cta">
			<div class="aea-cta-text">
				<h2><?php echo esc_html( $s['title'] ); ?></h2>
				<p><?php echo esc_html( $s['description'] ); ?></p>
			</div>
			<?php if ( ! empty( $s['btn_text'] ) ) : ?>
				<a href="<?php echo $url; ?>" class="aea-btn"><?php echo esc_html( $s['btn_text'] ); ?></a>
			<?php endif; ?>
		</div>
		<?php
	}
}