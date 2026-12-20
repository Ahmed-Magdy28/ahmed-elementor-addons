<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clean HTML Sitemap widget listing published pages, posts, and categories.
 */
final class Sitemap extends Widget_Base {

	public function get_name(): string { return 'aea_sitemap'; }
	public function get_title(): string { return esc_html__( 'AEA Sitemap', 'aea' ); }
	public function get_icon(): string { return 'eicon-sitemap'; }
	public function get_categories(): array { return [ 'theme-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-suite' ]; }

	/**
	 * Register section toggles and item limits.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_sitemap', [ 'label' => esc_html__( 'Sitemap Sections', 'aea' ) ] );
		$this->add_control( 'show_pages', [ 'label' => esc_html__( 'Pages', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_posts', [ 'label' => esc_html__( 'Posts', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'show_cats', [ 'label' => esc_html__( 'Categories', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'max_posts', [ 'label' => esc_html__( 'Max Posts', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 5, 'max' => 100, 'default' => 20 ] );
		$this->end_controls_section();
	}

	/**
	 * Render the HTML sitemap columns.
	 */
	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$limit = max( 5, min( 100, absint( $s['max_posts'] ?? 20 ) ) );
		?>
		<div class="aea-sitemap">
			<?php if ( 'yes' === ( $s['show_pages'] ?? 'yes' ) ) : ?>
				<div class="aea-sitemap-col">
					<h3><?php esc_html_e( 'Pages', 'aea' ); ?></h3>
					<ul><?php wp_list_pages( [ 'title_li' => '', 'depth' => 2 ] ); ?></ul>
				</div>
			<?php endif; ?>

			<?php if ( 'yes' === ( $s['show_posts'] ?? 'yes' ) ) :
				$posts = get_posts( [ 'post_type' => 'post', 'posts_per_page' => $limit, 'no_found_rows' => true, 'update_post_meta_cache' => false, 'update_post_term_cache' => false ] );
				?>
				<div class="aea-sitemap-col">
					<h3><?php esc_html_e( 'Posts', 'aea' ); ?></h3>
					<ul>
						<?php foreach ( $posts as $p ) : ?>
							<li><a href="<?php echo esc_url( (string) get_permalink( $p ) ); ?>"><?php echo esc_html( $p->post_title ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( 'yes' === ( $s['show_cats'] ?? 'yes' ) ) : ?>
				<div class="aea-sitemap-col">
					<h3><?php esc_html_e( 'Categories', 'aea' ); ?></h3>
					<ul><?php wp_list_categories( [ 'title_li' => '', 'show_count' => true ] ); ?></ul>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
