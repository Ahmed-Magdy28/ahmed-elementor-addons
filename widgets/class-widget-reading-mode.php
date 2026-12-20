<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight Dark/Light Reading Mode toggle persisting preference in localStorage.
 */
final class Reading_Mode extends Widget_Base {

	public function get_name(): string { return 'aea_reading_mode'; }
	public function get_title(): string { return esc_html__( 'AEA Reading Mode Switch', 'aea' ); }
	public function get_icon(): string { return 'eicon-adjust'; }
	public function get_categories(): array { return [ 'aea-theme' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }
	public function get_script_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register button text labels for light and dark states.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_mode', [ 'label' => esc_html__( 'Reading Mode', 'aea' ) ] );
		$this->add_control( 'light_label', [ 'label' => esc_html__( 'Switch to Dark Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Dark Mode' ] );
		$this->add_control( 'dark_label', [ 'label' => esc_html__( 'Switch to Light Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Light Mode' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the accessible reading-mode toggle button.
	 */
	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<button type="button" class="aea-reading-toggle" aria-pressed="false" data-light="<?php echo esc_attr( (string) ( $s['light_label'] ?? 'Dark Mode' ) ); ?>" data-dark="<?php echo esc_attr( (string) ( $s['dark_label'] ?? 'Light Mode' ) ); ?>">
			<?php echo esc_html( (string) ( $s['light_label'] ?? 'Dark Mode' ) ); ?>
		</button>
		<?php
	}
}
