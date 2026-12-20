<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Responsive Image Gallery with lightweight native lightbox modal (vanilla JS).
 */
final class Gallery extends Widget_Base {

	public function get_name(): string { return 'aea_gallery'; }
	public function get_title(): string { return esc_html__( 'AEA Image Gallery', 'aea' ); }
	public function get_icon(): string { return 'eicon-gallery-grid'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-extra' ]; }
	public function get_script_depends(): array { return [ 'aea-extra' ]; }

	/**
	 * Register gallery images and column count controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_gallery', [ 'label' => esc_html__( 'Gallery', 'aea' ) ] );
		$this->add_control( 'images', [ 'label' => esc_html__( 'Images', 'aea' ), 'type' => Controls_Manager::GALLERY, 'default' => [] ] );
		$this->add_responsive_control(
			'columns',
			[
				'label'     => esc_html__( 'Columns', 'aea' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [ '2' => '2', '3' => '3', '4' => '4' ],
				'default'   => '3',
				'selectors' => [ '{{WRAPPER}} .aea-gallery' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ],
			]
		);
		$this->end_controls_section();
	}

	/**
	 * Render the thumbnail grid; clicking opens the shared native lightbox modal.
	 */
	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$images = ( isset( $s['images'] ) && is_array( $s['images'] ) ) ? $s['images'] : [];

		if ( empty( $images ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'Select images to build your gallery.', 'aea' ) . '</p>';
			}
			return;
		}
		?>
		<div class="aea-gallery">
			<?php foreach ( $images as $image ) :
				$img_id   = absint( $image['id'] ?? 0 );
				$full_url = $img_id > 0 ? (string) wp_get_attachment_image_url( $img_id, 'full' ) : (string) ( $image['url'] ?? '' );
				$thumb    = $img_id > 0 ? (string) wp_get_attachment_image_url( $img_id, 'medium_large' ) : $full_url;
				$alt      = $img_id > 0 ? (string) get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : '';
				if ( '' === $full_url ) {
					continue;
				}
				?>
				<button type="button" class="aea-gallery-item" data-lightbox-src="<?php echo esc_url( $full_url ); ?>" data-lightbox-alt="<?php echo esc_attr( $alt ); ?>" aria-label="<?php echo esc_attr( '' !== $alt ? $alt : __( 'View image', 'aea' ) ); ?>">
					<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy" decoding="async">
				</button>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
