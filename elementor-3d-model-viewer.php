<?php
/**
 * Plugin Name: Elementor 3D Model Viewer
 * Description: Adds an Elementor widget for displaying GLB models with Google's model-viewer web component.
 * Version: 1.0.3
 * Author: WP Design Lab
 * Text Domain: elementor-3d-model-viewer
 * Requires at least: 6.0
 * Requires PHP: 7.4
 *
 * @package Elementor3DModelViewer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'E3DMV_VERSION', '1.0.3' );
define( 'E3DMV_FILE', __FILE__ );
define( 'E3DMV_PATH', plugin_dir_path( __FILE__ ) );
define( 'E3DMV_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main plugin bootstrap.
 */
final class E3DMV_Plugin {

	/**
	 * Initialize the plugin.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'load' ) );
	}

	/**
	 * Load the plugin after all plugins are available.
	 *
	 * @return void
	 */
	public static function load() {
		load_plugin_textdomain(
			'elementor-3d-model-viewer',
			false,
			dirname( plugin_basename( E3DMV_FILE ) ) . '/languages'
		);

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( __CLASS__, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register_widgets' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'make_model_viewer_script_a_module' ), 10, 3 );
		add_filter( 'upload_mimes', array( __CLASS__, 'allow_model_uploads' ) );
		add_filter( 'wp_check_filetype_and_ext', array( __CLASS__, 'validate_model_filetype' ), 10, 5 );
	}

	/**
	 * Register widget assets without enqueueing them globally.
	 *
	 * @return void
	 */
	public static function register_assets() {
		wp_register_script(
			'e3dmv-model-viewer',
			'https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js',
			array(),
			null,
			true
		);

		wp_register_script(
			'e3dmv-frontend',
			E3DMV_URL . 'assets/js/model-viewer.js',
			array( 'elementor-frontend', 'e3dmv-model-viewer' ),
			E3DMV_VERSION,
			true
		);

		wp_register_style(
			'e3dmv-frontend',
			E3DMV_URL . 'assets/css/model-viewer.css',
			array(),
			E3DMV_VERSION
		);
	}

	/**
	 * Register the Elementor widget.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public static function register_widgets( $widgets_manager ) {
		require_once E3DMV_PATH . 'widgets/model-viewer-widget.php';

		$widgets_manager->register( new \Elementor3DModelViewer\Widgets\Model_Viewer_Widget() );
	}

	/**
	 * Mark the remote model-viewer dependency as an ES module.
	 *
	 * @param string $tag    Script tag.
	 * @param string $handle Registered script handle.
	 * @param string $src    Script source URL.
	 * @return string
	 */
	public static function make_model_viewer_script_a_module( $tag, $handle, $src ) {
		unset( $src );

		if ( 'e3dmv-model-viewer' !== $handle ) {
			return $tag;
		}

		$tag = preg_replace( '/\s+type=(["\']).*?\1/i', '', $tag );

		return str_replace( '<script ', '<script type="module" ', $tag );
	}

	/**
	 * Allow administrators to upload GLB model files.
	 *
	 * @param array $mimes Allowed upload MIME types.
	 * @return array
	 */
	public static function allow_model_uploads( $mimes ) {
		if ( ! current_user_can( 'upload_files' ) ) {
			return $mimes;
		}

		/*
		 * Browsers commonly identify GLB files as application/octet-stream.
		 * Using that value also lets the block editor's client-side uploader
		 * match the file against WordPress's allowed MIME type list.
		 */
		$mimes['glb']  = 'application/octet-stream';

		return $mimes;
	}

	/**
	 * Supply file type data when the server cannot detect 3D model MIME types.
	 *
	 * WordPress does not natively recognize GLB files on every server.
	 * This only permits the explicitly supported GLB filename extension.
	 *
	 * @param array        $data      File type data.
	 * @param string       $file      Full path to the temporary file.
	 * @param string       $filename  Original filename.
	 * @param array|null   $mimes     Allowed MIME types.
	 * @param string|false $real_mime Detected MIME type.
	 * @return array
	 */
	public static function validate_model_filetype( $data, $file, $filename, $mimes, $real_mime ) {
		unset( $file, $mimes, $real_mime );

		if ( ! current_user_can( 'upload_files' ) ) {
			return $data;
		}

		$extension = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );

		if ( 'glb' === $extension ) {
			$data['ext']  = 'glb';
			$data['type'] = 'application/octet-stream';
		}

		return $data;
	}

	/**
	 * Show an admin notice when Elementor is not active.
	 *
	 * @return void
	 */
	public static function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$message = sprintf(
			/* translators: 1: Plugin name, 2: Required plugin name. */
			esc_html__( '%1$s requires %2$s to be installed and active.', 'elementor-3d-model-viewer' ),
			'<strong>' . esc_html__( 'Elementor 3D Model Viewer', 'elementor-3d-model-viewer' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'elementor-3d-model-viewer' ) . '</strong>'
		);

		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			wp_kses_post( $message )
		);
	}
}

E3DMV_Plugin::init();
