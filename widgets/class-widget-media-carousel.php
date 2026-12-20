<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight Image / Media Carousel powered by vanilla JS.
 */
final class Media_Carousel extends Widget_Base {

	public function get_name(): string { return 'aea_media_carousel'; }
	public function get_title(): string { return esc_html__( 'AEA Media Carousel', 'aea' ); }
	public function get_icon(): string { return 'eicon-media-carousel'; }
	public function get_categories(): array { return [ 'pro-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }
	public function get_script_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register gallery control for carousel slides.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_media', [ 'label' => esc_html__( 'Media Slides', 'aea' ) ] );
		$this->add_control( 'images', [ 'label' => esc_html__( 'Images', 'aea' ), 'type' => Controls_Manager::GALLERY, 'default' => [] ] );
		$this->end_controls_section();
	}

	/**
	 * Render the vanilla JS image carousel.
	 */
	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$images = ( isset( $s['images'] ) && is_array( $s['images'] ) ) ? array_values( $s['images'] ) : [];
		if ( empty( $images ) ) {
			return;
		}
		?>
		<div class="aea-mini-carousel aea-media-carousel" role="region" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Media Carousel', 'aea' ); ?>">
			<div class="aea-mc-track">
				<?php foreach ( $images as $i => $img ) :
					$url = ! empty( $img['url'] ) ? esc_url( (string) $img['url'] ) : '';
					if ( '' === $url ) {
						continue;
					}
					?>
					<div class="aea-mc-slide<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-hidden="<?php echo 0 === $i ? 'false' : 'true'; ?>">
						<img src="<?php echo $url; ?>" alt="" class="aea-mc-img" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>" decoding="async">
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $images ) > 1 ) : ?>
				<div class="aea-mc-nav">
					<button type="button" class="aea-mc-prev" aria-label="<?php esc_attr_e( 'Previous', 'aea' ); ?>">&#10094;</button>
					<button type="button" class="aea-mc-next" aria-label="<?php esc_attr_e( 'Next', 'aea' ); ?>">&#10095;</button>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
