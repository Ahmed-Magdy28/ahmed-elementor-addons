<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Team_Member extends Widget_Base {

	public function get_name(): string { return 'aea_team_member'; }
	public function get_title(): string { return esc_html__( 'AEA Team Member', 'aea' ); }
	public function get_icon(): string { return 'eicon-person'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Member Details', 'aea' ) ] );
		$this->add_control( 'photo', [ 'label' => esc_html__( 'Photo', 'aea' ), 'type' => Controls_Manager::MEDIA ] );
		$this->add_control( 'name', [ 'label' => esc_html__( 'Name', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Ahmed Magdy' ] );
		$this->add_control( 'role', [ 'label' => esc_html__( 'Role', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Lead Developer' ] );
		$this->add_control( 'bio', [ 'label' => esc_html__( 'Short Bio', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Building fast and maintainable WordPress solutions.' ] );
		$this->add_control( 'linkedin', [ 'label' => esc_html__( 'LinkedIn URL', 'aea' ), 'type' => Controls_Manager::URL ] );
		$this->add_control( 'github', [ 'label' => esc_html__( 'GitHub URL', 'aea' ), 'type' => Controls_Manager::URL ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$img  = ! empty( $s['photo']['url'] ) ? esc_url( $s['photo']['url'] ) : '';
		$name = (string) ( $s['name'] ?? '' );
		?>
		<div class="aea-card aea-team">
			<?php if ( $img ) : ?>
				<img src="<?php echo $img; ?>" alt="<?php echo esc_attr( $name ); ?>" class="aea-team-img" loading="lazy">
			<?php endif; ?>
			<h3><?php echo esc_html( $name ); ?></h3>
			<span class="aea-team-role"><?php echo esc_html( (string) ( $s['role'] ?? '' ) ); ?></span>
			<p><?php echo esc_html( (string) ( $s['bio'] ?? '' ) ); ?></p>
			<div class="aea-team-links">
				<?php if ( ! empty( $s['linkedin']['url'] ) ) : ?>
					<a href="<?php echo esc_url( $s['linkedin']['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'LinkedIn', 'aea' ); ?></a>
				<?php endif; ?>
				<?php if ( ! empty( $s['github']['url'] ) ) : ?>
					<a href="<?php echo esc_url( $s['github']['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'GitHub', 'aea' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}