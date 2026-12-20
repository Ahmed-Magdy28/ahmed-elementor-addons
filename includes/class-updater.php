<?php
declare( strict_types=1 );

namespace AEA;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lightweight zero-dependency GitHub Releases auto-updater for WordPress Plugins.
 */
final class Updater {

	private const API_URL     = 'https://api.github.com/repos/Ahmed-Magdy28/ahmed-elementor-addons/releases/latest';
	private const CACHE_KEY   = 'aea_github_update_cache';
	private const CACHE_TTL   = 43200; // 12 hours.
	private const PLUGIN_SLUG = 'ahmed-elementor-addons';
	private const PLUGIN_FILE = 'ahmed-elementor-addons/ahmed-elementor-addons.php';

	/**
	 * Register WordPress update and plugin info hooks.
	 */
	public function register(): void {
		add_filter( 'pre_set_site_transient_update_plugins', [ $this, 'check_update' ] );
		add_filter( 'plugins_api', [ $this, 'plugin_info' ], 10, 3 );
		add_filter( 'upgrader_source_selection', [ $this, 'fix_source_dir' ], 10, 4 );
	}

	/**
	 * Fetch latest GitHub release metadata with 12-hour transient caching.
	 *
	 * @return array<string, mixed>|null
	 */
	private function get_release(): ?array {
		$cached = get_transient( self::CACHE_KEY );
		if ( is_array( $cached ) ) { return $cached; }
		if ( 'error' === $cached ) { return null; }

		$response = wp_safe_remote_get(
			self::API_URL,
			[ 'timeout' => 10, 'sslverify' => true, 'headers' => [ 'Accept' => 'application/vnd.github+json', 'User-Agent' => 'AEA-WP/' . AEA_VERSION ] ]
		);
		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			set_transient( self::CACHE_KEY, 'error', HOUR_IN_SECONDS );
			return null;
		}
		$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		$tag  = is_array( $data ) ? trim( (string) ( $data['tag_name'] ?? '' ) ) : '';
		if ( ! preg_match( '/^v?\d+\.\d+(?:\.\d+)?$/', $tag ) ) {
			set_transient( self::CACHE_KEY, 'error', HOUR_IN_SECONDS );
			return null;
		}
		$download_url = '';
		$allowed_base = 'https://github.com/Ahmed-Magdy28/' . self::PLUGIN_SLUG . '/';
		foreach ( (array) ( $data['assets'] ?? [] ) as $asset ) {
			if ( is_array( $asset ) && ( $asset['name'] ?? '' ) === self::PLUGIN_SLUG . '.zip' ) {
				$candidate = esc_url_raw( (string) ( $asset['browser_download_url'] ?? '' ) );
				if ( 0 === strpos( $candidate, $allowed_base ) ) { $download_url = $candidate; }
				break;
			}
		}
		$release = [
			'version'      => ltrim( $tag, 'vV' ),
			'download_url' => $download_url,
			'body'         => wp_kses_post( (string) ( $data['body'] ?? '' ) ),
			'published_at' => sanitize_text_field( (string) ( $data['published_at'] ?? '' ) ),
			'html_url'     => esc_url_raw( (string) ( $data['html_url'] ?? '' ) ),
		];
		set_transient( self::CACHE_KEY, $release, self::CACHE_TTL );
		return $release;
	}

	/**
	 * Inject update info into WordPress update_plugins transient when a newer tag exists.
	 *
	 * @param object $transient WordPress update transient object.
	 * @return object
	 */
	public function check_update( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}
		$release = $this->get_release();
		if ( $release && '' !== $release['download_url'] && version_compare( $release['version'], AEA_VERSION, '>' ) ) {
			$transient->response[ self::PLUGIN_FILE ] = (object) [
				'slug'        => self::PLUGIN_SLUG,
				'plugin'      => self::PLUGIN_FILE,
				'new_version' => $release['version'],
				'url'         => $release['html_url'],
				'package'     => $release['download_url'],
			];
		}
		return $transient;
	}

	/**
	 * Populate the WordPress "View version details" modal with GitHub release notes.
	 *
	 * @param false|object|array $result Current result.
	 * @param string             $action API action.
	 * @param object             $args   Request arguments.
	 * @return false|object|array
	 */
	public function plugin_info( $result, string $action, $args ) {
		if ( 'plugin_information' !== $action || ( $args->slug ?? '' ) !== self::PLUGIN_SLUG ) {
			return $result;
		}
		$release = $this->get_release();
		if ( ! $release ) {
			return $result;
		}
		return (object) [
			'name'          => 'Ahmed Elementor Addons',
			'slug'          => self::PLUGIN_SLUG,
			'version'       => $release['version'],
			'author'        => '<a href="https://github.com/Ahmed-Magdy28">Ahmed Magdy</a>',
			'homepage'      => 'https://github.com/Ahmed-Magdy28/ahmed-elementor-addons',
			'last_updated'  => $release['published_at'],
			'download_link' => $release['download_url'],
			'sections'      => [
				'description' => esc_html__( 'Lightweight, modular, and security-hardened custom Elementor widgets.', 'aea' ),
				'changelog'   => nl2br( esc_html( wp_strip_all_tags( $release['body'] ) ) ),
			],
		];
	}

	/**
	 * Ensure extracted ZIP directory matches the plugin slug after upgrading.
	 *
	 * @param string             $source        Extracted source path.
	 * @param string             $remote_source Remote temp path.
	 * @param \WP_Upgrader       $upgrader      Upgrader instance.
	 * @param array<string,mixed> $hook_extra   Extra hook args.
	 * @return string|\WP_Error
	 */
	public function fix_source_dir( string $source, string $remote_source, $upgrader, array $hook_extra ) {
		if ( ( $hook_extra['plugin'] ?? '' ) !== self::PLUGIN_FILE ) {
			return $source;
		}
		global $wp_filesystem;
		$corrected = trailingslashit( $remote_source ) . self::PLUGIN_SLUG . '/';
		if ( trailingslashit( $source ) !== $corrected && $wp_filesystem && $wp_filesystem->move( $source, $corrected ) ) {
			return $corrected;
		}
		return $source;
	}
}
