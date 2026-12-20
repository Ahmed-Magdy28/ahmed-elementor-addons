<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Accordion extends Widget_Base {

	public function get_name(): string { return 'aea_accordion'; }
	public function get_title(): string { return esc_html__( 'AEA FAQ Accordion', 'aea' ); }
	public function get_icon(): string { return 'eicon-accordion'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }
	public function get_script_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'Questions', 'aea' ) ] );

		$repeater = new Repeater();
		$repeater->add_control( 'question', [ 'label' => esc_html__( 'Question', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'How does it work?' ] );
		$repeater->add_control( 'answer', [ 'label' => esc_html__( 'Answer', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Install, activate, and drag widgets into Elementor.' ] );

		$this->add_control(
			'items',
			[
				'label'       => esc_html__( 'FAQ Items', 'aea' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => [ [ 'question' => 'Is this plugin lightweight?', 'answer' => 'Yes, assets load only where widgets are used.' ] ],
				'title_field' => '{{{ question }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		if ( empty( $s['items'] ) || ! is_array( $s['items'] ) ) {
			return;
		}
		?>
		<div class="aea-accordion">
			<?php foreach ( $s['items'] as $idx => $item ) :
				$panel_id = 'aea-acc-' . esc_attr( $this->get_id() ) . '-' . absint( $idx );
				?>
				<div class="aea-acc-item">
					<button type="button" class="aea-acc-trigger" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
						<span><?php echo esc_html( $item['question'] ?? '' ); ?></span>
						<span class="aea-acc-icon" aria-hidden="true">+</span>
					</button>
					<div id="<?php echo esc_attr( $panel_id ); ?>" class="aea-acc-panel" hidden>
						<p><?php echo esc_html( $item['answer'] ?? '' ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}