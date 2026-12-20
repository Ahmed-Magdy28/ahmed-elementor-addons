<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Previous / Next Post Navigation widget for single posts.
 */
final class Post_Navigation extends Widget_Base {

	public function get_name(): string { return 'aea_post_navigation'; }
	public function get_title(): string { return esc_html__( 'AEA Post Navigation', 'aea' ); }
	public function get_icon(): string { return 'eicon-post-navigation'; }
	public function get_categories(): array { return [ 'theme-elements-single' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register label controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_nav', [ 'label' => esc_html__( 'Labels', 'aea' ) ] );
		$this->add_control( 'prev_label', [ 'label' => esc_html__( 'Previous Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Previous' ] );
		$this->add_control( 'next_label', [ 'label' => esc_html__( 'Next Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Next' ] );
		$this->end_controls_section();
	}

	/**
	 * Render previous and next post navigation links.
	 */
	protected function render(): void {
		$prev = get_previous_post();
		$next = get_next_post();
		if ( ! $prev && ! $next ) {
			return;
		}
		$s = $this->get_settings_for_display();
		?>
		<nav class="aea-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'aea' ); ?>">
			<div class="aea-post-nav-item aea-post-nav-prev">
				<?php if ( $prev instanceof \WP_Post ) : ?>
					<a href="<?php echo esc_url( (string) get_permalink( $prev ) ); ?>">
						<span class="aea-post-nav-label">&larr; <?php echo esc_html( (string) ( $s['prev_label'] ?? 'Previous' ) ); ?></span>
						<span class="aea-post-nav-title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>
			<div class="aea-post-nav-item aea-post-nav-next">
				<?php if ( $next instanceof \WP_Post ) : ?>
					<a href="<?php echo esc_url( (string) get_permalink( $next ) ); ?>">
						<span class="aea-post-nav-label"><?php echo esc_html( (string) ( $s['next_label'] ?? 'Next' ) ); ?> &rarr;</span>
						<span class="aea-post-nav-title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</nav>
		<?php
	}
}
