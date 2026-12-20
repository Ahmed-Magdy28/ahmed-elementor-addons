<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Styled Blockquote widget with author attribution and optional X/Twitter share button.
 */
final class Blockquote extends Widget_Base {

	public function get_name(): string { return 'aea_blockquote'; }
	public function get_title(): string { return esc_html__( 'AEA Blockquote', 'aea' ); }
	public function get_icon(): string { return 'eicon-blockquote'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register quote, author, and share button controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_quote', [ 'label' => esc_html__( 'Blockquote', 'aea' ) ] );
		$this->add_control( 'quote', [ 'label' => esc_html__( 'Quote', 'aea' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Simplicity is the ultimate sophistication.' ] );
		$this->add_control( 'author', [ 'label' => esc_html__( 'Author', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Leonardo da Vinci' ] );
		$this->add_control( 'show_tweet', [ 'label' => esc_html__( 'Show Share on X Button', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->add_control( 'tweet_label', [ 'label' => esc_html__( 'Button Label', 'aea' ), 'type' => Controls_Manager::TEXT, 'default' => 'Post Quote' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the styled blockquote with optional share intent URL.
	 */
	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$quote  = (string) ( $s['quote'] ?? '' );
		$author = (string) ( $s['author'] ?? '' );
		$tweet  = 'https://x.com/intent/tweet?text=' . rawurlencode( $quote . ( '' !== $author ? ' — ' . $author : '' ) );
		?>
		<blockquote class="aea-blockquote">
			<p class="aea-bq-text"><?php echo esc_html( $quote ); ?></p>
			<footer class="aea-bq-footer">
				<?php if ( '' !== $author ) : ?>
					<cite class="aea-bq-author"><?php echo esc_html( $author ); ?></cite>
				<?php endif; ?>
				<?php if ( 'yes' === ( $s['show_tweet'] ?? 'yes' ) ) : ?>
					<a href="<?php echo esc_url( $tweet ); ?>" class="aea-bq-share" target="_blank" rel="noopener noreferrer"><?php echo esc_html( (string) ( $s['tweet_label'] ?? 'Post Quote' ) ); ?></a>
				<?php endif; ?>
			</footer>
		</blockquote>
		<?php
	}
}
