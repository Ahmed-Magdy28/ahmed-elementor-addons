<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Popup_Modal extends Widget_Base {

	public function get_name(): string { return 'aea_popup_modal'; }
	public function get_title(): string { return esc_html__( 'AEA Popup Modal', 'aea' ); }
	public function get_icon(): string { return 'eicon-lightbox'; }
	public function get_categories(): array { return [ 'aea-marketing' ]; }
	public function get_style_depends(): array { return [ 'aea-interactive' ]; }
	public function get_script_depends(): array { return [ 'aea-interactive' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_content', [ 'label' => esc_html__( 'Modal Content', 'aea' ) ] );
		$this->add_control( 'trigger_text', [ 'label' => esc_html__( 'Trigger Button Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Open Modal' ] );
		$this->add_control( 'modal_title', [ 'label' => esc_html__( 'Modal Title', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Special Announcement' ] );
		$this->add_control( 'modal_content', [ 'label' => esc_html__( 'Modal Content', 'aea' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '<p>Add your modal message or offer details here.</p>' ] );
		$this->add_control( 'close_label', [ 'label' => esc_html__( 'Close Aria Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Close modal' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s           = $this->get_settings_for_display();
		$modal_id    = 'aea-modal-' . $this->get_id();
		$title_id    = $modal_id . '-title';
		$trigger_txt = (string) ( $s['trigger_text'] ?? __( 'Open Modal', 'aea' ) );
		$modal_title = (string) ( $s['modal_title'] ?? '' );
		$content     = (string) ( $s['modal_content'] ?? '' );
		$close_label = (string) ( $s['close_label'] ?? __( 'Close modal', 'aea' ) );
		?>
		<div class="aea-modal-widget">
			<button
				type="button"
				class="aea-btn aea-modal-trigger"
				aria-haspopup="dialog"
				aria-expanded="false"
				aria-controls="<?php echo esc_attr( $modal_id ); ?>"
			>
				<?php echo esc_html( $trigger_txt ); ?>
			</button>

			<div
				id="<?php echo esc_attr( $modal_id ); ?>"
				class="aea-modal"
				role="dialog"
				aria-modal="true"
				aria-labelledby="<?php echo esc_attr( $title_id ); ?>"
				hidden
			>
				<div class="aea-modal-backdrop" data-aea-modal-close></div>
				<div class="aea-modal-dialog" role="document" tabindex="-1">
					<button
						type="button"
						class="aea-modal-close"
						data-aea-modal-close
						aria-label="<?php echo esc_attr( $close_label ); ?>"
					>&times;</button>
					<?php if ( '' !== $modal_title ) : ?>
						<h3 id="<?php echo esc_attr( $title_id ); ?>" class="aea-modal-title"><?php echo esc_html( $modal_title ); ?></h3>
					<?php endif; ?>
					<div class="aea-modal-body">
						<?php echo wp_kses_post( $content ); ?>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
