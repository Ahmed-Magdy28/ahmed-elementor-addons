<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Flip_Box extends Widget_Base {

	public function get_name(): string { return 'aea_flip_box'; }
	public function get_title(): string { return esc_html__( 'AEA Flip Box', 'aea' ); }
	public function get_icon(): string { return 'eicon-flip-box'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_front', [ 'label' => esc_html__( 'Front Side', 'aea' ) ] );
		$this->add_control( 'front_title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Front Title' ] );
		$this->add_control( 'front_desc', [ 'label' => esc_html__( 'Description', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Hover to reveal details.' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_back', [ 'label' => esc_html__( 'Back Side', 'aea' ) ] );
		$this->add_control( 'back_title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Back Title' ] );
		$this->add_control( 'back_desc', [ 'label' => esc_html__( 'Description', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Detailed information here.' ] );
		$this->add_control( 'btn_text', [ 'label' => esc_html__( 'Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Learn More' ] );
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
		<div class="aea-flip-box" tabindex="0">
			<div class="aea-flip-inner">
				<div class="aea-flip-front aea-card">
					<h3><?php echo esc_html( (string) ( $s['front_title'] ?? '' ) ); ?></h3>
					<p><?php echo esc_html( (string) ( $s['front_desc'] ?? '' ) ); ?></p>
				</div>
				<div class="aea-flip-back aea-card">
					<h3><?php echo esc_html( (string) ( $s['back_title'] ?? '' ) ); ?></h3>
					<p><?php echo esc_html( (string) ( $s['back_desc'] ?? '' ) ); ?></p>
					<?php if ( ! empty( $s['btn_text'] ) ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" class="aea-btn"<?php echo $target . $rel_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( (string) $s['btn_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}