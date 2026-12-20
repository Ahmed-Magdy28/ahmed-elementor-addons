<?php
declare( strict_types=1 );

namespace AEA\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clean Code Highlight block with copy-to-clipboard button via vanilla JS.
 */
final class Code_Highlight extends Widget_Base {

	public function get_name(): string { return 'aea_code_highlight'; }
	public function get_title(): string { return esc_html__( 'AEA Code Highlight', 'aea' ); }
	public function get_icon(): string { return 'eicon-code-highlight'; }
	public function get_categories(): array { return [ 'ahmed-addons' ]; }
	public function get_style_depends(): array { return [ 'aea-pro' ]; }
	public function get_script_depends(): array { return [ 'aea-pro' ]; }

	/**
	 * Register language, code content, and copy button controls.
	 */
	protected function register_controls(): void {
		$this->start_controls_section( 'section_code', [ 'label' => esc_html__( 'Code', 'aea' ) ] );
		$this->add_control(
			'language',
			[
				'label'   => esc_html__( 'Language', 'aea' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [ 'php' => 'PHP', 'js' => 'JavaScript', 'css' => 'CSS', 'html' => 'HTML', 'bash' => 'Bash', 'json' => 'JSON', 'text' => 'Plain Text' ],
				'default' => 'php',
			]
		);
		$this->add_control( 'code', [ 'label' => esc_html__( 'Snippet', 'aea' ), 'type' => Controls_Manager::CODE, 'language' => 'php', 'default' => "<?php\necho 'Hello WordPress!';" ] );
		$this->add_control( 'show_copy', [ 'label' => esc_html__( 'Show Copy Button', 'aea' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	/**
	 * Render the escaped code snippet block with optional copy button.
	 */
	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$allowed = [ 'php', 'js', 'css', 'html', 'bash', 'json', 'text' ];
		$lang    = in_array( $s['language'] ?? 'php', $allowed, true ) ? (string) $s['language'] : 'text';
		$code    = (string) ( $s['code'] ?? '' );
		?>
		<div class="aea-code-wrap" dir="ltr">
			<div class="aea-code-head">
				<span class="aea-code-lang"><?php echo esc_html( strtoupper( $lang ) ); ?></span>
				<?php if ( 'yes' === ( $s['show_copy'] ?? 'yes' ) ) : ?>
					<button type="button" class="aea-code-copy" data-copied="<?php esc_attr_e( 'Copied!', 'aea' ); ?>"><?php esc_html_e( 'Copy', 'aea' ); ?></button>
				<?php endif; ?>
			</div>
			<pre class="aea-code-pre"><code class="language-<?php echo esc_attr( $lang ); ?>"><?php echo esc_html( $code ); ?></code></pre>
		</div>
		<?php
	}
}
