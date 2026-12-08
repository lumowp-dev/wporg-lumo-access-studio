<?php
/**
 * Meta Box
 *
 * Adds restriction meta box to posts and pages.
 *
 * @package LumoContentRestrictor\Admin
 * @since 1.0.0
 */

namespace LumoContentRestrictor\Admin;

use LumoContentRestrictor\Core\Permissions;

defined( 'ABSPATH' ) || exit;

/**
 * MetaBox class.
 *
 * @since 1.0.0
 */
class MetaBox {

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save_meta_box' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_meta_box_assets' ) );
	}

	/**
	 * Add meta box to all public post types.
	 *
	 * @since 1.0.0
	 */
	public function add_meta_box() {
		// Check if current user has permission to access plugin settings.
		if ( ! Permissions::can_access_settings() ) {
			return;
		}

		$post_types = get_post_types( array( 'public' => true ), 'names' );
		unset( $post_types['attachment'] );

		foreach ( $post_types as $post_type ) {
			add_meta_box(
				'lumocr_restriction_metabox',
				__( 'Content Restriction Settings', 'lumo-access-studio' ),
				array( $this, 'render_meta_box' ),
				$post_type,
				'side',
				'high'
			);
		}
	}

	/**
	 * Enqueue meta box assets.
	 *
	 * @since 1.0.0
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_meta_box_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		wp_enqueue_style(
			'lumocr-metabox',
			LUMOCR_PLUGIN_URL . 'assets/css/metabox.css',
			array(),
			LUMOCR_VERSION
		);

		wp_enqueue_script(
			'lumocr-metabox',
			LUMOCR_PLUGIN_URL . 'assets/js/metabox.js',
			array( 'jquery' ),
			LUMOCR_VERSION,
			true
		);
	}

	/**
	 * Render meta box content.
	 *
	 * @since 1.0.0
	 * @param \WP_Post $post Current post object.
	 */
	public function render_meta_box( $post ) {
		// Add nonce for security.
		wp_nonce_field( 'lumocr_save_restriction', 'lumocr_restriction_nonce' );

		// Get current values.
		$visibility      = get_post_meta( $post->ID, '_lumocr_visibility', true );
		$allowed_roles   = get_post_meta( $post->ID, '_lumocr_allowed_roles', true );
		$allowed_users   = get_post_meta( $post->ID, '_lumocr_allowed_users', true );
		$redirect_url    = get_post_meta( $post->ID, '_lumocr_redirect_url', true );

		// Set defaults.
		$visibility      = $visibility ? $visibility : 'none';
		$allowed_roles   = is_array( $allowed_roles ) ? $allowed_roles : array();
		$allowed_users   = is_array( $allowed_users ) ? $allowed_users : array();

		// Get all user roles.
		$all_roles = wp_roles()->get_names();

		// Load meta box template.
		include LUMOCR_PLUGIN_DIR . 'includes/Admin/Views/metabox-content.php';
	}

	/**
	 * Save meta box data.
	 *
	 * @since 1.0.0
	 * @param int      $post_id Post ID.
	 * @param \WP_Post $post    Post object.
	 */
	public function save_meta_box( $post_id, $post ) {
		// Security checks.
		if ( ! isset( $_POST['lumocr_restriction_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['lumocr_restriction_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'lumocr_save_restriction' ) ) {
			return;
		}

		// Check autosave.
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check permissions - user must have plugin access AND edit_post capability.
		if ( ! Permissions::can_access_settings() || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Sanitize and save visibility.
		$visibility = isset( $_POST['lumocr_visibility'] ) ? sanitize_text_field( wp_unslash( $_POST['lumocr_visibility'] ) ) : 'none';
		$allowed_values = array( 'none', 'all', 'members', 'guests', 'roles', 'users' );
		
		if ( ! in_array( $visibility, $allowed_values, true ) ) {
			$visibility = 'none';
		}

		update_post_meta( $post_id, '_lumocr_visibility', $visibility );

		// Save allowed roles.
		$allowed_roles = array();
		if ( isset( $_POST['lumocr_allowed_roles'] ) && is_array( $_POST['lumocr_allowed_roles'] ) ) {
			$allowed_roles = array_map( 'sanitize_text_field', wp_unslash( $_POST['lumocr_allowed_roles'] ) );
		}
		update_post_meta( $post_id, '_lumocr_allowed_roles', $allowed_roles );

		// Save allowed users.
		$allowed_users = array();
		if ( isset( $_POST['lumocr_allowed_users'] ) && is_array( $_POST['lumocr_allowed_users'] ) ) {
			$allowed_users = array_map( 'absint', wp_unslash( $_POST['lumocr_allowed_users'] ) );
		}
		update_post_meta( $post_id, '_lumocr_allowed_users', $allowed_users );

		// Save redirect URL.
		$redirect_url = isset( $_POST['lumocr_redirect_url'] ) ? esc_url_raw( wp_unslash( $_POST['lumocr_redirect_url'] ) ) : '';
		update_post_meta( $post_id, '_lumocr_redirect_url', $redirect_url );
	}
}

