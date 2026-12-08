<?php
/**
 * Welcome Page Template
 *
 * First-time installation welcome screen
 *
 * @package LumoContentRestrictor\Admin\Views
 * @since 2.8.0
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="lumocr-welcome-wrap">
	<div class="lumocr-welcome-container">
		<!-- Left Side: Features -->
		<div class="lumocr-welcome-content">
			<div class="lumocr-welcome-header">
				<span class="lumocr-welcome-badge"><?php esc_html_e( 'Welcome to', 'lumo-access-studio' ); ?></span>
				<h1 class="lumocr-welcome-title"><?php esc_html_e( 'Lumo Content Restriction', 'lumo-access-studio' ); ?></h1>
				<p class="lumocr-welcome-subtitle"><?php esc_html_e( 'Professional content restriction plugin with advanced visibility controls for posts, pages, and custom post types.', 'lumo-access-studio' ); ?></p>
			</div>

			<div class="lumocr-welcome-features">
				<div class="lumocr-feature-item">
					<div class="lumocr-feature-icon lumocr-feature-icon-purple">
						<span class="dashicons dashicons-shield-alt"></span>
					</div>
					<div class="lumocr-feature-text">
						<h3><?php esc_html_e( 'Content Protection', 'lumo-access-studio' ); ?></h3>
						<p><?php esc_html_e( 'Restrict access to posts, pages, and custom post types with powerful visibility controls.', 'lumo-access-studio' ); ?></p>
					</div>
				</div>

				<div class="lumocr-feature-item">
					<div class="lumocr-feature-icon lumocr-feature-icon-green">
						<span class="dashicons dashicons-groups"></span>
					</div>
					<div class="lumocr-feature-text">
						<h3><?php esc_html_e( 'Role-Based Access', 'lumo-access-studio' ); ?></h3>
						<p><?php esc_html_e( 'Control content access based on user roles with granular permission settings.', 'lumo-access-studio' ); ?></p>
					</div>
				</div>

				<div class="lumocr-feature-item">
					<div class="lumocr-feature-icon lumocr-feature-icon-blue">
						<span class="dashicons dashicons-admin-links"></span>
					</div>
					<div class="lumocr-feature-text">
						<h3><?php esc_html_e( 'Custom Redirects', 'lumo-access-studio' ); ?></h3>
						<p><?php esc_html_e( 'Set up custom redirect URLs for unauthorized users with role-specific options.', 'lumo-access-studio' ); ?></p>
					</div>
				</div>

				<div class="lumocr-feature-item">
					<div class="lumocr-feature-icon lumocr-feature-icon-orange">
						<span class="dashicons dashicons-admin-post"></span>
					</div>
					<div class="lumocr-feature-text">
						<h3><?php esc_html_e( 'Post Type Support', 'lumo-access-studio' ); ?></h3>
						<p><?php esc_html_e( 'Works with all public post types including custom post types created by other plugins.', 'lumo-access-studio' ); ?></p>
					</div>
				</div>

				<div class="lumocr-feature-item">
					<div class="lumocr-feature-icon lumocr-feature-icon-pink">
						<span class="dashicons dashicons-visibility"></span>
					</div>
					<div class="lumocr-feature-text">
						<h3><?php esc_html_e( 'Hide Restricted Content', 'lumo-access-studio' ); ?></h3>
						<p><?php esc_html_e( 'Optionally hide restricted posts from archives and search results.', 'lumo-access-studio' ); ?></p>
					</div>
				</div>

				<div class="lumocr-feature-item">
					<div class="lumocr-feature-icon lumocr-feature-icon-cyan">
						<span class="dashicons dashicons-admin-generic"></span>
					</div>
					<div class="lumocr-feature-text">
						<h3><?php esc_html_e( 'Easy Configuration', 'lumo-access-studio' ); ?></h3>
						<p><?php esc_html_e( 'Simple and intuitive settings page with a modern user interface.', 'lumo-access-studio' ); ?></p>
					</div>
				</div>
			</div>

			<div class="lumocr-welcome-actions">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio' ) ); ?>" class="lumocr-welcome-btn lumocr-welcome-btn-primary">
					<span class="dashicons dashicons-arrow-right-alt"></span>
					<?php esc_html_e( 'Start Setup', 'lumo-access-studio' ); ?>
				</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio&tab=help' ) ); ?>" class="lumocr-welcome-btn lumocr-welcome-btn-secondary">
					<?php esc_html_e( 'View guide', 'lumo-access-studio' ); ?>
				</a>
			</div>
		</div>

		<!-- Right Side: Mascot Image -->
		<div class="lumocr-welcome-image">
			<img src="<?php echo esc_url( LUMOCR_PLUGIN_URL . 'assets/images/mascot.png?ver=' . rawurlencode( LUMOCR_VERSION ) ); ?>" alt="<?php esc_attr_e( 'Lumo Content Restriction', 'lumo-access-studio' ); ?>">
		</div>
	</div>

</div>
