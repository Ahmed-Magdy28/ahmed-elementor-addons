<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Animated number Counter widget powered by lightweight IntersectionObserver vanilla JS.
 */
final class Counter extends Widget_Base {

	public function get_name(): string { return 'aea_counter'; }
	public function get_title(): string { return esc_html__( 'AEA Counter', 'aea' ); }
	public function get_icon(): string { return 'eicon-counter'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }
	public function get_script_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register start/end values, prefix, suffix, duration, and title controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Counter', 'aea' ) ] );
		$this->add_control( 'start_value', [ 'label' => esc_html__( 'Starting Number', 'aea' ), 'type' => Controls_Manager::NUMBER, 'default' => 0 ] );
		$this->add_control( 'end_value', [ 'label' => esc_html__( 'Ending Number', 'aea' ), 'type' => Controls_Manager::NUMBER, 'default' => 250 ] );
		$this->add_control( 'prefix', [ 'label' => esc_html__( 'Prefix', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'suffix', [ 'label' => esc_html__( 'Suffix', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => '+' ] );
		$this->add_control( 'duration', [ 'label' => esc_html__( 'Duration (ms)', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 300, 'max' => 5000, 'default' => 1500 ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Happy Clients' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the animated counter markup.
	 */
	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$start    = (float) ( $s['start_value'] ?? 0 );
		$end      = (float) ( $s['end_value'] ?? 0 );
		$duration = max( 300, min( 5000, absint( $s['duration'] ?? 1500 ) ) );
		?>
		<div class="aea-counter">
			<div class="aea-counter-value">
				<?php if ( ! empty( $s['prefix'] ) ) : ?>
					<span class="aea-counter-prefix"><?php echo esc_html( (string) $s['prefix'] ); ?></span>
				<?php endif; ?>
				<span class="aea-counter-num" data-start="<?php echo esc_attr( (string) $start ); ?>" data-end="<?php echo esc_attr( (string) $end ); ?>" data-duration="<?php echo esc_attr( (string) $duration ); ?>"><?php echo esc_html( (string) $end ); ?></span>
				<?php if ( ! empty( $s['suffix'] ) ) : ?>
					<span class="aea-counter-suffix"><?php echo esc_html( (string) $s['suffix'] ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $s['title'] ) ) : ?>
				<div class="aea-counter-title"><?php echo esc_html( (string) $s['title'] ); ?></div>
			<?php endif; ?>
		</div>
		<?php
	}
}
