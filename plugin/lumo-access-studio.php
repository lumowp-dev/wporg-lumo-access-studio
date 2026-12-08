<?php
/**
 * Plugin Name: Lumo Content Restriction – User Role & Page Access Control
 * Plugin URI: https://lumowp.com/product/lumo-content-restriction-plugin-control-your-wordpress-page-access-with-user-role-permissions-protected-content/
 * Description: Restrict posts, pages, and custom post types by login, role, or selected users, and redirect visitors who cannot view them.
 * Version: 2.10.11
 * Author: Lumo WP Group
 * Author URI: https://lumowp.com
 * Text Domain: lumo-access-studio
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package LumoContentRestrictor
 * @since 1.0.0
 */

namespace LumoContentRestrictor;

defined( 'ABSPATH' ) || exit;

// Define plugin constants.
define( 'LUMOCR_VERSION', '2.10.11' );
define( 'LUMOCR_PLUGIN_FILE', __FILE__ );
define( 'LUMOCR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'LUMOCR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'LUMOCR_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'LUMOCR_TEXT_DOMAIN', 'lumo-access-studio' );

require_once LUMOCR_PLUGIN_DIR . 'includes/lumo-wp-menu.php';

// PSR-4 Autoloader.
spl_autoload_register(
	function ( $class ) {
		$prefix   = 'LumoContentRestrictor\\';
		$base_dir = LUMOCR_PLUGIN_DIR . 'includes/';

		$len = strlen( $prefix );
		if ( strncmp( $prefix, $class, $len ) !== 0 ) {
			return;
		}

		$relative_class = substr( $class, $len );
		$file           = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

		if ( file_exists( $file ) ) {
			require $file;
		}
	}
);

/**
 * Main plugin class.
 *
 * @since 1.0.0
 */
final class Plugin {

	/**
	 * Plugin instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get plugin instance.
	 *
	 * @since 1.0.0
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	private function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize hooks.
	 *
	 * @since 1.0.0
	 */
	private function init_hooks() {
		register_activation_hook( LUMOCR_PLUGIN_FILE, array( $this, 'activate' ) );
		register_deactivation_hook( LUMOCR_PLUGIN_FILE, array( $this, 'deactivate' ) );

		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Plugin activation.
	 *
	 * @since 1.0.0
	 */
	public function activate() {
		$installer = new Core\Installer();
		$installer->activate();

		// Set activation flag for redirect.
		set_transient( 'lumocr_activation_redirect', true, 30 );
	}

	/**
	 * Plugin deactivation.
	 *
	 * @since 1.0.0
	 */
	public function deactivate() {
		$installer = new Core\Installer();
		$installer->deactivate();
	}

	/**
	 * Initialize plugin.
	 *
	 * @since 1.0.0
	 */
	public function init() {
		// Initialize core.
		new Core\PluginManager();

		// Admin redirect after activation.
		add_action( 'admin_init', array( $this, 'activation_redirect' ) );

		// Check for welcome page redirect.
		add_action( 'admin_init', array( $this, 'maybe_redirect_to_welcome' ) );
	}

	/**
	 * Redirect to settings page after activation.
	 *
	 * @since 1.0.0
	 */
	public function activation_redirect() {
		if ( ! current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
			return;
		}
		if ( ! get_transient( 'lumocr_activation_redirect' ) ) {
			return;
		}

		delete_transient( 'lumocr_activation_redirect' );

		if ( is_network_admin() || isset( $_GET['activate-multi'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		// Check if welcome page has been shown.
		if ( ! get_option( 'lumocr_welcome_shown' ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=lumocr-welcome' ) );
			exit;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=lumo-access-studio' ) );
		exit;
	}

	/**
	 * Redirect to welcome page on first visit.
	 *
	 * @since 2.8.0
	 */
	public function maybe_redirect_to_welcome() {
		if ( ! current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
			return;
		}
		// Only redirect on our plugin page.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! isset( $_GET['page'] ) || 'lumo-access-studio' !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) {
			return;
		}

		// Check if should show welcome page (first time).
		if ( ! get_option( 'lumocr_welcome_shown' ) ) {
			update_option( 'lumocr_welcome_shown', true );
			wp_safe_redirect( admin_url( 'admin.php?page=lumocr-welcome' ) );
			exit;
		}
	}
}

// Initialize plugin.
Plugin::instance();

