<?php
/**
 * Admin Settings
 *
 * Manages plugin settings page and options.
 *
 * @package LumoContentRestrictor\Admin
 * @since 1.0.0
 */

namespace LumoContentRestrictor\Admin;

use LumoContentRestrictor\Core\Permissions;

defined( 'ABSPATH' ) || exit;

/**
 * Settings class.
 *
 * @since 1.0.0
 */
class Settings {

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_ajax_lumocr_save_settings', array( $this, 'save_settings_ajax' ) );
	}

	/**
	 * Add admin menu.
	 *
	 * @since 1.0.0
	 */
	public function add_admin_menu() {
		// Check if current user has permission to access settings.
		if ( ! Permissions::can_access_settings() ) {
			return;
		}

		\Lumo_WP_Menu::add_submenu(
			array(
				'page_title' => __( 'Lumo Content Restriction – User Role & Page Access Control', 'lumo-access-studio' ),
				'menu_title' => __( 'Lumo Content Restriction', 'lumo-access-studio' ),
				'capability' => 'read',
				'menu_slug'  => 'lumo-access-studio',
				'callback'   => array( $this, 'render_settings_page' ),
			)
		);

		// Hidden welcome page.
		add_submenu_page(
			'',
			__( 'Welcome to Lumo Content Restriction', 'lumo-access-studio' ),
			__( 'Welcome', 'lumo-access-studio' ),
			'manage_options',
			'lumocr-welcome',
			array( $this, 'render_welcome_page' )
		);
	}

	/**
	 * Render welcome page.
	 *
	 * @since 2.8.0
	 */
	public function render_welcome_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'lumo-access-studio' ) );
		}

		// Include welcome view.
		$view_file = LUMOCR_PLUGIN_DIR . 'includes/Admin/Views/Welcome.php';
		if ( file_exists( $view_file ) ) {
			include $view_file;
		}
	}

	/**
	 * Register settings.
	 *
	 * @since 1.0.0
	 */
	public function register_settings() {
		register_setting(
			'lumocr_settings_group',
			'lumocr_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => array(),
			)
		);
	}

	/**
	 * Sanitize settings.
	 *
	 * @since 1.0.0
	 * @param array $input Raw input data.
	 * @return array Sanitized data.
	 */
	public function sanitize_settings( $input ) {
		$input = is_array( $input ) ? $input : array();
		foreach ( array( 'global_restrictions', 'post_type_restrictions', 'redirect_settings', 'advanced' ) as $section ) {
			$input[ $section ] = isset( $input[ $section ] ) && is_array( $input[ $section ] ) ? $input[ $section ] : array();
		}
		$sanitized = array();

		// Global restrictions.
		if ( isset( $input['global_restrictions'] ) ) {
			$sanitized['global_restrictions'] = array(
				'enabled'        => ! empty( $input['global_restrictions']['enabled'] ),
				'visibility'     => $this->sanitize_visibility( $input['global_restrictions']['visibility'] ?? 'all' ),
				'allowed_roles'  => $this->sanitize_roles( $input['global_restrictions']['allowed_roles'] ?? array() ),
				'redirect_url'   => $this->sanitize_url( $input['global_restrictions']['redirect_url'] ?? '' ),
				'exclude_admins' => ! empty( $input['global_restrictions']['exclude_admins'] ),
			);
		}

		// Post type restrictions.
		if ( isset( $input['post_type_restrictions'] ) && is_array( $input['post_type_restrictions'] ) ) {
			$sanitized['post_type_restrictions'] = array();
			foreach ( $input['post_type_restrictions'] as $post_type => $settings ) {
				if ( ! is_array( $settings ) || ! post_type_exists( $post_type ) || ! is_post_type_viewable( $post_type ) || 'attachment' === $post_type ) {
					continue;
				}
				$post_type_sanitized = array(
					'enabled'       => ! empty( $settings['enabled'] ),
					'visibility'    => $this->sanitize_visibility( $settings['visibility'] ?? 'all' ),
					'allowed_roles' => $this->sanitize_roles( $settings['allowed_roles'] ?? array() ),
					'redirect_url'  => $this->sanitize_url( $settings['redirect_url'] ?? '' ),
				);

				// Sanitize role-specific redirects.
				if ( ! empty( $settings['enable_role_redirects'] ) ) {
					$post_type_sanitized['enable_role_redirects'] = true;

					if ( isset( $settings['role_redirects'] ) && is_array( $settings['role_redirects'] ) ) {
						$post_type_sanitized['role_redirects'] = array();
						$all_roles = array_keys( wp_roles()->get_names() );

						foreach ( $settings['role_redirects'] as $role => $url ) {
							$role = sanitize_text_field( $role );
							if ( in_array( $role, $all_roles, true ) ) {
								$sanitized_url = $this->sanitize_url( $url );
								if ( ! empty( $sanitized_url ) ) {
									$post_type_sanitized['role_redirects'][ $role ] = $sanitized_url;
								}
							}
						}
					}
				} else {
					$post_type_sanitized['enable_role_redirects'] = false;
					$post_type_sanitized['role_redirects']        = array();
				}

				$sanitized['post_type_restrictions'][ sanitize_key( $post_type ) ] = $post_type_sanitized;
			}
		}

		// Redirect settings.
		if ( isset( $input['redirect_settings'] ) ) {
			$sanitized['redirect_settings'] = array(
				'default_url'        => $this->sanitize_url( $input['redirect_settings']['default_url'] ?? '' ),
				'message'            => sanitize_textarea_field( is_scalar( $input['redirect_settings']['message'] ?? '' ) ? $input['redirect_settings']['message'] ?? '' : '' ),
				'return_after_login' => ! empty( $input['redirect_settings']['return_after_login'] ),
			);
		}

		// Advanced settings.
		if ( isset( $input['advanced'] ) ) {
			$sanitized['advanced'] = array(
				'hide_restricted_posts' => ! empty( $input['advanced']['hide_restricted_posts'] ),
				'show_excerpt'          => ! empty( $input['advanced']['show_excerpt'] ),
			);

			// Only administrators can delegate access to the restriction settings.
			$existing = get_option( 'lumocr_settings', array() );
			$roles = current_user_can( 'manage_options' )
				? $this->sanitize_roles( $input['advanced']['allowed_roles'] ?? array() )
				: $this->sanitize_roles( $existing['advanced']['allowed_roles'] ?? array() );
			$sanitized['advanced']['allowed_roles'] = array_values( array_unique( array_merge( $roles, array( 'administrator' ) ) ) );
		}

		return $sanitized;
	}

	/** Validate a site-wide or post-type visibility value. */
	private function sanitize_visibility( $value ) {
		return in_array( $value, array( 'all', 'members', 'guests', 'roles' ), true ) ? $value : 'members';
	}

	/** Keep only registered role names from a list. */
	private function sanitize_roles( $roles ) {
		if ( ! is_array( $roles ) ) {
			return array();
		}
		$roles = array_filter( $roles, 'is_string' );
		return array_values( array_intersect( array_map( 'sanitize_key', $roles ), array_keys( wp_roles()->roles ) ) );
	}

	/** Accept only HTTP(S) redirect destinations. */
	private function sanitize_url( $url ) {
		return is_string( $url ) ? esc_url_raw( $url, array( 'http', 'https' ) ) : '';
	}

	/**
	 * Save settings via AJAX.
	 *
	 * @since 1.0.0
	 */
	public function save_settings_ajax() {
		// Security check.
		check_ajax_referer( 'lumocr_admin_nonce', 'nonce' );

		// Permission check using Permissions class.
		if ( ! Permissions::can_access_settings() ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'lumo-access-studio' ) ) );
		}

		// Get and sanitize input.
		$settings = isset( $_POST['lumocr_settings'] ) && is_array( $_POST['lumocr_settings'] ) ? wp_unslash( $_POST['lumocr_settings'] ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Every field is allowlisted and sanitized by sanitize_settings() below.

		if ( ! is_array( $settings ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid data format.', 'lumo-access-studio' ) ) );
		}

		// Sanitize and save.
		$sanitized_settings = $this->sanitize_settings( $settings );
		update_option( 'lumocr_settings', $sanitized_settings );

		wp_send_json_success( array(
			'message' => __( 'Settings saved successfully!', 'lumo-access-studio' ),
		) );
	}

	/**
	 * Render settings page.
	 *
	 * @since 1.0.0
	 */
	public function render_settings_page() {
		// Check permission using Permissions class.
		if ( ! Permissions::can_access_settings() ) {
			Permissions::permission_denied();
		}

		// Get current settings.
		$settings = get_option( 'lumocr_settings', array() );
		
		// Get all public post types.
		$post_types = get_post_types( array( 'public' => true ), 'objects' );
		unset( $post_types['attachment'] );

		// Load view.
		include LUMOCR_PLUGIN_DIR . 'includes/Admin/Views/settings-page.php';
	}
}

