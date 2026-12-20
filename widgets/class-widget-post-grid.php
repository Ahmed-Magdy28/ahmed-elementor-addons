<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Post_Grid extends Widget_Base {

	public function get_name(): string { return 'aea_post_grid'; }
	public function get_title(): string { return esc_html__( 'AEA Post Grid', 'aea' ); }
	public function get_icon(): string { return 'eicon-posts-grid'; }
	public function get_categories(): array { return [ 'theme-elements' ]; }
	public function get_style_depends(): array { return [ 'aea-widgets' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'section_query', [ 'label' => esc_html__( 'Query Settings', 'aea' ) ] );
		$this->add_control( 'posts_per_page', [ 'label' => esc_html__( 'Posts Count', 'aea' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 12, 'default' => 3 ] );
		$this->add_control( 'read_more_text', [ 'label' => esc_html__( 'Read More Text', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Read More' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$count = max( 1, min( 12, absint( $s['posts_per_page'] ?? 3 ) ) );

		$query = new \WP_Query(
			[
				'post_type'              => 'post',
				'posts_per_page'         => $count,
				'post_status'            => 'publish',
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true, // Performance optimization.
				'update_post_term_cache' => false,
			]
		);

		if ( ! $query->have_posts() ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p class="aea-empty">' . esc_html__( 'No published posts found.', 'aea' ) . '</p>';
			}
			return;
		}
		?>
		<div class="aea-grid">
			<?php while ( $query->have_posts() ) : $query->the_post();
				$permalink = (string) get_permalink();
				?>
				<article class="aea-card aea-post-card">
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php echo esc_url( $permalink ); ?>" class="aea-post-thumb">
							<?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy' ] ); ?>
						</a>
					<?php endif; ?>
					<h3 class="aea-post-title">
						<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
					</h3>
					<p class="aea-post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
					<a href="<?php echo esc_url( $permalink ); ?>" class="aea-link"><?php echo esc_html( (string) ( $s['read_more_text'] ?? 'Read More' ) ); ?></a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php
		wp_reset_postdata();
	}
}