<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Countdown extends Widget_Base {

	public function get_name(): string { return 'aea_countdown'; }
	public function get_title(): string { return esc_html__( 'AEA Countdown Timer', 'aea' ); }
	public function get_icon(): string { return 'eicon-countdown'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }
	public function get_script_depends(): array { return [ 'aea-interactive' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_timer', [ 'label' => esc_html__( 'Timer Settings', 'aea' ) ] );

		$this->add_control(
			'due_date',
			[
				'label'   => esc_html__( 'Due Date', 'aea' ),
				'type'    => Controls_Manager::DATE_TIME,
				'default' => gmdate( 'Y-m-d H:i', strtotime( '+7 days' ) ),
			]
		);

		$this->add_control( 'show_days', [ 'label' => esc_html__( 'Show Days', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_hours', [ 'label' => esc_html__( 'Show Hours', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_minutes', [ 'label' => esc_html__( 'Show Minutes', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_seconds', [ 'label' => esc_html__( 'Show Seconds', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );

		$this->add_control( 'label_days', [ 'label' => esc_html__( 'Days Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Days' ] );
		$this->add_control( 'label_hours', [ 'label' => esc_html__( 'Hours Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Hours' ] );
		$this->add_control( 'label_minutes', [ 'label' => esc_html__( 'Minutes Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Minutes' ] );
		$this->add_control( 'label_seconds', [ 'label' => esc_html__( 'Seconds Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Seconds' ] );

		$this->add_control( 'expired_message', [ 'label' => esc_html__( 'Expired Message', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'This offer has ended.' ] );

		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$due_raw  = sanitize_text_field( (string) ( $s['due_date'] ?? '' ) );
		$due_ts   = '' !== $due_raw ? strtotime( $due_raw . ' UTC' ) : false;
		$due_iso  = ( false !== $due_ts ) ? gmdate( 'c', $due_ts ) : '';
		$expired  = (string) ( $s['expired_message'] ?? __( 'This offer has ended.', 'aea' ) );

		$units = [
			'days'    => [ 'show' => 'yes' === ( $s['show_days'] ?? 'yes' ), 'label' => (string) ( $s['label_days'] ?? 'Days' ) ],
			'hours'   => [ 'show' => 'yes' === ( $s['show_hours'] ?? 'yes' ), 'label' => (string) ( $s['label_hours'] ?? 'Hours' ) ],
			'minutes' => [ 'show' => 'yes' === ( $s['show_minutes'] ?? 'yes' ), 'label' => (string) ( $s['label_minutes'] ?? 'Minutes' ) ],
			'seconds' => [ 'show' => 'yes' === ( $s['show_seconds'] ?? 'yes' ), 'label' => (string) ( $s['label_seconds'] ?? 'Seconds' ) ],
		];
		?>
		<div class="aea-countdown" data-due="<?php echo esc_attr( $due_iso ); ?>" data-expired="<?php echo esc_attr( $expired ); ?>" role="timer" aria-live="off">
			<?php foreach ( $units as $key => $unit ) :
				if ( ! $unit['show'] ) {
					continue;
				}
				?>
				<div class="aea-cd-box">
					<span class="aea-cd-num" data-unit="<?php echo esc_attr( $key ); ?>">00</span>
					<span class="aea-cd-label"><?php echo esc_html( $unit['label'] ); ?></span>
				</div>
			<?php endforeach; ?>
			<div class="aea-cd-expired" hidden><?php echo esc_html( $expired ); ?></div>
		</div>
		<?php
	}
}
