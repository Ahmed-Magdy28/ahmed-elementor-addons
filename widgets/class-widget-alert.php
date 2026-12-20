<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dismissible Alert / Notice Box widget with semantic severity styles.
 */
final class Alert extends Widget_Base {

	public function get_name(): string { return 'aea_alert'; }
	public function get_title(): string { return esc_html__( 'AEA Alert Box', 'aea' ); }
	public function get_icon(): string { return 'eicon-alert'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }
	public function get_script_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register alert type, title, message, and dismissible controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_alert', [ 'label' => esc_html__( 'Alert', 'aea' ) ] );
		$this->add_control(
			'type',
			[
				'label'   => esc_html__( 'Type', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [ 'info' => 'Info', 'success' => 'Success', 'warning' => 'Warning', 'danger' => 'Danger' ],
				'default' => 'info',
			]
		);
		$this->add_control( 'title', [ 'label' => esc_html__( 'Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Heads up!' ] );
		$this->add_control( 'message', [ 'label' => esc_html__( 'Message', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Here is an important update for visitors.' ] );
		$this->add_control( 'dismissible', [ 'label' => esc_html__( 'Dismissible', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the alert box markup.
	 */
	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$allowed = [ 'info', 'success', 'warning', 'danger' ];
		$type    = in_array( $s['type'] ?? 'info', $allowed, true ) ? (string) $s['type'] : 'info';
		?>
		<div class="aea-alert aea-alert-<?php echo esc_attr( $type ); ?>" role="alert">
			<div class="aea-alert-body">
				<?php if ( ! empty( $s['title'] ) ) : ?>
					<strong class="aea-alert-title"><?php echo esc_html( (string) $s['title'] ); ?></strong>
				<?php endif; ?>
				<?php if ( ! empty( $s['message'] ) ) : ?>
					<p class="aea-alert-msg"><?php echo esc_html( (string) $s['message'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( 'yes' === ( $s['dismissible'] ?? 'yes' ) ) : ?>
				<button type="button" class="aea-alert-close" aria-label="<?php esc_attr_e( 'Dismiss alert', 'aea' ); ?>">&times;</button>
			<?php endif; ?>
		</div>
		<?php
	}
}
