<?php
/**
 * Settings Page Template
 *
 * Main admin interface with modern design.
 *
 * @package LumoContentRestrictor\Admin\Views
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;
$lumocr_post_types = get_post_types( array( 'public' => true ), 'objects' );
unset( $lumocr_post_types['attachment'] );

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$lumocr_current_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';
$lumocr_plugin_status = true;

// Get settings.
$lumocr_settings = get_option( 'lumocr_settings', array() );
$lumocr_global_restrictions = $lumocr_settings['global_restrictions'] ?? array();
$lumocr_post_type_restrictions = $lumocr_settings['post_type_restrictions'] ?? array();
$lumocr_redirect_settings = $lumocr_settings['redirect_settings'] ?? array();
$lumocr_advanced_settings = $lumocr_settings['advanced'] ?? array();
?>

<div class="lumocr-settings-wrap" <?php echo is_rtl() ? 'dir="rtl"' : ''; ?>>
	<!-- Header Banner -->
	<div class="lumocr-header-banner">
		<div class="lumocr-header-content">
			<div class="lumocr-header-left">
				<div class="lumocr-plugin-mascot" aria-hidden="true">
					<img class="lumocr-plugin-mascot-img" src="<?php echo esc_url( LUMOCR_PLUGIN_URL . 'assets/images/mascot.png?ver=' . rawurlencode( LUMOCR_VERSION ) ); ?>" alt="" decoding="async" />
				</div>
				<div class="lumocr-header-info">
					<h1 class="lumocr-plugin-title">
						<?php esc_html_e( 'Lumo Content', 'lumo-access-studio' ); ?>
						<span class="lumocr-plugin-title-accent"><?php esc_html_e( 'Restriction', 'lumo-access-studio' ); ?></span>
					</h1>
					<p class="lumocr-plugin-description"><?php esc_html_e( 'User Role & Page Access Control', 'lumo-access-studio' ); ?></p>
				</div>
			</div>
			<div class="lumocr-header-right">
				<div class="lumocr-status-container">
					<?php if ( $lumocr_plugin_status ) : ?>
						<span class="lumocr-status-badge lumocr-status-enabled">
							<span class="lumocr-status-dot"></span>
							<?php esc_html_e( 'ACTIVE', 'lumo-access-studio' ); ?>
						</span>
					<?php endif; ?>
				</div>
				<div class="lumocr-header-actions">
					<button type="button" id="lumocr-save-settings" class="lumocr-btn-save">
						<span class="dashicons dashicons-saved"></span>
						<?php esc_html_e( 'Save Changes', 'lumo-access-studio' ); ?>
					</button>
					<button type="button" id="lumocr-docs-btn" class="lumocr-btn-docs">
						<span class="dashicons dashicons-book-alt"></span>
						<?php esc_html_e( 'Guide', 'lumo-access-studio' ); ?>
					</button>
				</div>
			</div>
		</div>
	</div>

	<div class="lumocr-admin-container">
		<!-- Navigation Rail -->
		<nav class="lumocr-nav-rail">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio&tab=general' ) ); ?>" 
			   class="lumocr-nav-item <?php echo 'general' === $lumocr_current_tab ? 'active' : ''; ?>"
			   title="<?php esc_attr_e( 'General settings', 'lumo-access-studio' ); ?>">
				<span class="dashicons dashicons-admin-generic"></span>
				<div class="lumocr-nav-label">
					<?php esc_html_e( 'General', 'lumo-access-studio' ); ?>
					<div class="lumocr-nav-meta"><?php esc_html_e( 'Global settings', 'lumo-access-studio' ); ?></div>
				</div>
			</a>

			<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio&tab=post-types' ) ); ?>" 
			   class="lumocr-nav-item <?php echo 'post-types' === $lumocr_current_tab ? 'active' : ''; ?>"
			   title="<?php esc_attr_e( 'Post type restrictions', 'lumo-access-studio' ); ?>">
				<span class="dashicons dashicons-admin-post"></span>
				<div class="lumocr-nav-label">
					<?php esc_html_e( 'Post Types', 'lumo-access-studio' ); ?>
					<div class="lumocr-nav-meta"><?php esc_html_e( 'Type-specific rules', 'lumo-access-studio' ); ?></div>
				</div>
			</a>

			<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio&tab=redirect' ) ); ?>" 
			   class="lumocr-nav-item <?php echo 'redirect' === $lumocr_current_tab ? 'active' : ''; ?>"
			   title="<?php esc_attr_e( 'Redirect settings', 'lumo-access-studio' ); ?>">
				<span class="dashicons dashicons-external"></span>
				<div class="lumocr-nav-label">
					<?php esc_html_e( 'Redirect', 'lumo-access-studio' ); ?>
					<div class="lumocr-nav-meta"><?php esc_html_e( 'Redirect settings', 'lumo-access-studio' ); ?></div>
				</div>
			</a>

			<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio&tab=advanced' ) ); ?>" 
			   class="lumocr-nav-item <?php echo 'advanced' === $lumocr_current_tab ? 'active' : ''; ?>"
			   title="<?php esc_attr_e( 'Advanced options', 'lumo-access-studio' ); ?>">
				<span class="dashicons dashicons-admin-tools"></span>
				<div class="lumocr-nav-label">
					<?php esc_html_e( 'Advanced', 'lumo-access-studio' ); ?>
					<div class="lumocr-nav-meta"><?php esc_html_e( 'Advanced options', 'lumo-access-studio' ); ?></div>
				</div>
			</a>

			<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio&tab=help' ) ); ?>" 
			   class="lumocr-nav-item <?php echo 'help' === $lumocr_current_tab ? 'active' : ''; ?>"
			   title="<?php esc_attr_e( 'Help & Guide', 'lumo-access-studio' ); ?>">
				<span class="dashicons dashicons-sos"></span>
				<div class="lumocr-nav-label">
					<?php esc_html_e( 'Help', 'lumo-access-studio' ); ?>
					<div class="lumocr-nav-meta"><?php esc_html_e( 'How to use', 'lumo-access-studio' ); ?></div>
				</div>
			</a>
		</nav>

		<!-- Main Content -->
		<main class="lumocr-main-content">
			<form id="lumocr-settings-form" method="post">
				<?php wp_nonce_field( 'lumocr_save_settings', 'lumocr_settings_nonce' ); ?>

				<?php if ( 'general' === $lumocr_current_tab ) : ?>
					<!-- General Tab -->
					<div class="lumocr-section">
						<div class="lumocr-section-header">
							<span class="dashicons dashicons-lock"></span>
							<h2 class="lumocr-section-title"><?php esc_html_e( 'Global Restrictions', 'lumo-access-studio' ); ?></h2>
						</div>
						<div class="lumocr-section-content">
							<p class="description" style="margin-bottom: 20px;"><?php esc_html_e( 'Apply restrictions to the entire website.', 'lumo-access-studio' ); ?></p>

							<div class="lumocr-settings-group">
								<label class="lumocr-toggle-label">
									<input type="checkbox" name="lumocr_settings[global_restrictions][enabled]" value="1" <?php checked( ! empty( $lumocr_global_restrictions['enabled'] ) ); ?> class="lumocr-toggle-input">
									<span class="lumocr-toggle-slider"></span>
									<span class="lumocr-toggle-text"><?php esc_html_e( 'Enable Global Restrictions', 'lumo-access-studio' ); ?></span>
								</label>
								<p class="description"><?php esc_html_e( 'When enabled, all content will be restricted by default.', 'lumo-access-studio' ); ?></p>
							</div>

							<div class="lumocr-settings-group">
								<label><?php esc_html_e( 'Global Visibility', 'lumo-access-studio' ); ?></label>
								<select name="lumocr_settings[global_restrictions][visibility]" class="lumocr-select">
									<option value="all" <?php selected( $lumocr_global_restrictions['visibility'] ?? '', 'all' ); ?>><?php esc_html_e( 'Everyone', 'lumo-access-studio' ); ?></option>
									<option value="members" <?php selected( $lumocr_global_restrictions['visibility'] ?? '', 'members' ); ?>><?php esc_html_e( 'Members Only', 'lumo-access-studio' ); ?></option>
									<option value="guests" <?php selected( $lumocr_global_restrictions['visibility'] ?? '', 'guests' ); ?>><?php esc_html_e( 'Guests Only', 'lumo-access-studio' ); ?></option>
									<option value="roles" <?php selected( $lumocr_global_restrictions['visibility'] ?? '', 'roles' ); ?>><?php esc_html_e( 'Selected Roles', 'lumo-access-studio' ); ?></option>
								</select>
							</div>

							<div class="lumocr-settings-group" id="lumocr-global-roles-group" style="display: none;">
								<label><?php esc_html_e( 'Allowed User Roles', 'lumo-access-studio' ); ?></label>
								<?php
								$lumocr_all_roles = wp_roles()->get_names();
								$lumocr_selected_roles = $lumocr_global_restrictions['allowed_roles'] ?? array();
								foreach ( $lumocr_all_roles as $lumocr_role_key => $lumocr_role_name ) :
									?>
									<label class="lumocr-checkbox-label">
										<input type="checkbox" name="lumocr_settings[global_restrictions][allowed_roles][]" value="<?php echo esc_attr( $lumocr_role_key ); ?>" <?php checked( in_array( $lumocr_role_key, $lumocr_selected_roles, true ) ); ?>>
										<?php echo esc_html( $lumocr_role_name ); ?>
									</label>
								<?php endforeach; ?>
							</div>

							<div class="lumocr-settings-group">
								<label><?php esc_html_e( 'Redirect URL', 'lumo-access-studio' ); ?></label>
								<input type="url" name="lumocr_settings[global_restrictions][redirect_url]" value="<?php echo esc_url( $lumocr_global_restrictions['redirect_url'] ?? '' ); ?>" class="lumocr-input" placeholder="https://example.com/login">
								<p class="description"><?php esc_html_e( 'Leave empty to use default redirect URL.', 'lumo-access-studio' ); ?></p>
							</div>

							<div class="lumocr-settings-group">
								<label class="lumocr-checkbox-label">
									<input type="checkbox" name="lumocr_settings[global_restrictions][exclude_admins]" value="1" <?php checked( ! empty( $lumocr_global_restrictions['exclude_admins'] ) ); ?>>
									<?php esc_html_e( 'Exclude Administrators', 'lumo-access-studio' ); ?>
								</label>
								<p class="description"><?php esc_html_e( 'Administrators will always have access.', 'lumo-access-studio' ); ?></p>
							</div>
						</div>
					</div>

				<?php elseif ( 'post-types' === $lumocr_current_tab ) : ?>
					<!-- Post Types Tab -->
					<div class="lumocr-section">
						<div class="lumocr-section-header">
							<span class="dashicons dashicons-admin-post"></span>
							<h2 class="lumocr-section-title"><?php esc_html_e( 'Post Type Restrictions', 'lumo-access-studio' ); ?></h2>
						</div>
						<div class="lumocr-section-content">
							<p class="description" style="margin-bottom: 20px;"><?php esc_html_e( 'Configure restrictions for specific post types.', 'lumo-access-studio' ); ?></p>

							<?php foreach ( $lumocr_post_types as $lumocr_post_type ) : ?>
								<?php
								$lumocr_pt_settings = $lumocr_post_type_restrictions[ $lumocr_post_type->name ] ?? array();
								$lumocr_is_enabled  = ! empty( $lumocr_pt_settings['enabled'] );
								$lumocr_is_roles    = isset( $lumocr_pt_settings['visibility'] ) && 'roles' === $lumocr_pt_settings['visibility'];
								?>
								<div class="lumocr-post-type-card">
									<h3><?php echo esc_html( $lumocr_post_type->label ); ?></h3>
									
									<div class="lumocr-settings-group">
										<label class="lumocr-toggle-label">
											<input type="checkbox" name="lumocr_settings[post_type_restrictions][<?php echo esc_attr( $lumocr_post_type->name ); ?>][enabled]" value="1" <?php checked( $lumocr_is_enabled ); ?> class="lumocr-toggle-input">
											<span class="lumocr-toggle-slider"></span>
											<span class="lumocr-toggle-text">
												<?php
												/* translators: %s: post type label */
												echo esc_html( sprintf( __( 'Restrict all %s', 'lumo-access-studio' ), $lumocr_post_type->label ) );
												?>
											</span>
										</label>
									</div>

									<div class="lumocr-settings-group" style="<?php echo $lumocr_is_enabled ? '' : 'display:none;'; ?>">
										<label><?php esc_html_e( 'Visibility', 'lumo-access-studio' ); ?></label>
										<select name="lumocr_settings[post_type_restrictions][<?php echo esc_attr( $lumocr_post_type->name ); ?>][visibility]" class="lumocr-select lumocr-pt-visibility-select">
											<option value="all" <?php selected( $lumocr_pt_settings['visibility'] ?? '', 'all' ); ?>><?php esc_html_e( 'Everyone', 'lumo-access-studio' ); ?></option>
											<option value="members" <?php selected( $lumocr_pt_settings['visibility'] ?? '', 'members' ); ?>><?php esc_html_e( 'Members Only', 'lumo-access-studio' ); ?></option>
											<option value="guests" <?php selected( $lumocr_pt_settings['visibility'] ?? '', 'guests' ); ?>><?php esc_html_e( 'Guests Only', 'lumo-access-studio' ); ?></option>
											<option value="roles" <?php selected( $lumocr_pt_settings['visibility'] ?? '', 'roles' ); ?>><?php esc_html_e( 'Selected Roles', 'lumo-access-studio' ); ?></option>
										</select>
									</div>

									<div class="lumocr-settings-group" style="<?php echo $lumocr_is_enabled ? '' : 'display:none;'; ?>">
										<label><?php esc_html_e( 'Default Redirect URL', 'lumo-access-studio' ); ?></label>
										<input type="url" name="lumocr_settings[post_type_restrictions][<?php echo esc_attr( $lumocr_post_type->name ); ?>][redirect_url]" value="<?php echo esc_url( $lumocr_pt_settings['redirect_url'] ?? '' ); ?>" class="lumocr-input" placeholder="<?php echo esc_url( wp_login_url() ); ?>">
										<p class="description"><?php esc_html_e( 'Where to redirect users who cannot access this post type', 'lumo-access-studio' ); ?></p>
									</div>

									<div class="lumocr-settings-group lumocr-pt-roles-group" style="<?php echo ( $lumocr_is_enabled && $lumocr_is_roles ) ? '' : 'display:none;'; ?>">
										<label><?php esc_html_e( 'Allowed User Roles', 'lumo-access-studio' ); ?></label>
										<?php
										$lumocr_all_roles = wp_roles()->get_names();
										$lumocr_selected_roles = $lumocr_pt_settings['allowed_roles'] ?? array();
										foreach ( $lumocr_all_roles as $lumocr_role_key => $lumocr_role_name ) :
											?>
											<label class="lumocr-checkbox-label">
												<input type="checkbox" name="lumocr_settings[post_type_restrictions][<?php echo esc_attr( $lumocr_post_type->name ); ?>][allowed_roles][]" value="<?php echo esc_attr( $lumocr_role_key ); ?>" <?php checked( in_array( $lumocr_role_key, $lumocr_selected_roles, true ) ); ?>>
												<?php echo esc_html( $lumocr_role_name ); ?>
											</label>
										<?php endforeach; ?>
									</div>

									<div class="lumocr-settings-group" style="<?php echo $lumocr_is_enabled ? '' : 'display:none;'; ?>">
										<label class="lumocr-toggle-label">
											<input type="checkbox" class="lumocr-toggle-input lumocr-enable-role-redirects" data-post-type="<?php echo esc_attr( $lumocr_post_type->name ); ?>" <?php checked( ! empty( $lumocr_pt_settings['enable_role_redirects'] ) ); ?>>
											<span class="lumocr-toggle-slider"></span>
											<span class="lumocr-toggle-text">
												<?php esc_html_e( 'Enable Role-Specific Redirects', 'lumo-access-studio' ); ?>
											</span>
										</label>
										<p class="description"><?php esc_html_e( 'Redirect different roles to different URLs', 'lumo-access-studio' ); ?></p>
									</div>

									<div class="lumocr-settings-group lumocr-role-redirects-container" style="<?php echo ( $lumocr_is_enabled && ! empty( $lumocr_pt_settings['enable_role_redirects'] ) ) ? '' : 'display:none;'; ?>">
										<label style="font-weight: 600; margin-bottom: 15px; display: block;">
											<?php esc_html_e( 'Role-Specific Redirect URLs:', 'lumo-access-studio' ); ?>
										</label>
										<input type="hidden" name="lumocr_settings[post_type_restrictions][<?php echo esc_attr( $lumocr_post_type->name ); ?>][enable_role_redirects]" value="<?php echo ! empty( $lumocr_pt_settings['enable_role_redirects'] ) ? '1' : '0'; ?>" class="lumocr-role-redirects-enabled">
										<div style="display: grid; grid-template-columns: 1fr; gap: 12px;">
											<?php
											$lumocr_all_roles_for_redirect = wp_roles()->get_names();
											$lumocr_role_redirects = $lumocr_pt_settings['role_redirects'] ?? array();
											foreach ( $lumocr_all_roles_for_redirect as $lumocr_role_key => $lumocr_role_name ) :
												?>
												<div style="background: var(--lumocr-neutral-50); padding: 15px; border-radius: 6px; border-left: 3px solid var(--lumocr-primary-500);">
													<label style="font-weight: 600; color: var(--lumocr-neutral-800); display: block; margin-bottom: 8px;">
														<span class="dashicons dashicons-admin-users" style="font-size: 16px; width: 16px; height: 16px; vertical-align: middle;"></span>
														<?php echo esc_html( $lumocr_role_name ); ?>
													</label>
													<input 
														type="url" 
														name="lumocr_settings[post_type_restrictions][<?php echo esc_attr( $lumocr_post_type->name ); ?>][role_redirects][<?php echo esc_attr( $lumocr_role_key ); ?>]" 
														value="<?php echo esc_url( $lumocr_role_redirects[ $lumocr_role_key ] ?? '' ); ?>" 
														class="lumocr-input" 
														placeholder="<?php
														/* translators: %s: role name */
														echo esc_attr( sprintf( __( 'Redirect URL for %s', 'lumo-access-studio' ), $lumocr_role_name ) );
														?>"
														style="width: 100%;"
													>
												</div>
											<?php endforeach; ?>
										</div>
										<div class="lumocr-alert lumocr-alert-warning" style="margin-top: 15px;">
											<span class="dashicons dashicons-warning"></span>
											<div>
												<strong><?php esc_html_e( 'Note:', 'lumo-access-studio' ); ?></strong>
												<?php esc_html_e( 'If a role-specific URL is empty, the default redirect URL will be used.', 'lumo-access-studio' ); ?>
											</div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

				<?php elseif ( 'redirect' === $lumocr_current_tab ) : ?>
					<!-- Redirect Tab -->
					<div class="lumocr-section">
						<div class="lumocr-section-header">
							<span class="dashicons dashicons-external"></span>
							<h2 class="lumocr-section-title"><?php esc_html_e( 'Redirect Settings', 'lumo-access-studio' ); ?></h2>
						</div>
						<div class="lumocr-section-content">
							<p class="description" style="margin-bottom: 20px;"><?php esc_html_e( 'Configure redirect behavior for restricted content.', 'lumo-access-studio' ); ?></p>

							<div class="lumocr-settings-group">
								<label><?php esc_html_e( 'Global Redirect URL', 'lumo-access-studio' ); ?></label>
								<input type="url" name="lumocr_settings[redirect_settings][default_url]" value="<?php echo esc_url( $lumocr_redirect_settings['default_url'] ?? '' ); ?>" class="lumocr-input" placeholder="<?php echo esc_url( wp_login_url() ); ?>">
								<p class="description"><?php esc_html_e( 'Users will be redirected to this URL when accessing restricted content.', 'lumo-access-studio' ); ?></p>
							</div>

							<div class="lumocr-settings-group">
								<label class="lumocr-toggle-label">
									<input type="checkbox" name="lumocr_settings[redirect_settings][return_after_login]" value="1" class="lumocr-toggle-input" <?php checked( ! empty( $lumocr_redirect_settings['return_after_login'] ) ); ?>>
									<span class="lumocr-toggle-slider"></span>
									<span class="lumocr-toggle-text">
										<?php esc_html_e( 'Return to Original Page After Login', 'lumo-access-studio' ); ?>
									</span>
								</label>
								<p class="description">
									<?php esc_html_e( 'When enabled, users will be redirected back to the original page they were trying to access after successfully logging in. This only works when redirecting to WordPress login page.', 'lumo-access-studio' ); ?>
								</p>
							</div>

							<div class="lumocr-settings-group">
								<label><?php esc_html_e( 'Restriction Message', 'lumo-access-studio' ); ?></label>
								<textarea name="lumocr_settings[redirect_settings][message]" class="lumocr-textarea" rows="3"><?php echo esc_textarea( $lumocr_redirect_settings['message'] ?? __( 'This content is restricted.', 'lumo-access-studio' ) ); ?></textarea>
								<p class="description"><?php esc_html_e( 'Message displayed when content is restricted (if not redirected).', 'lumo-access-studio' ); ?></p>
							</div>
						</div>
					</div>

				<?php elseif ( 'advanced' === $lumocr_current_tab ) : ?>
					<!-- Advanced Tab -->
					<div class="lumocr-section">
						<div class="lumocr-section-header">
							<span class="dashicons dashicons-admin-tools"></span>
							<h2 class="lumocr-section-title"><?php esc_html_e( 'Advanced Settings', 'lumo-access-studio' ); ?></h2>
						</div>
						<div class="lumocr-section-content">
							<p class="description" style="margin-bottom: 20px;"><?php esc_html_e( 'Advanced options for power users.', 'lumo-access-studio' ); ?></p>

							<div class="lumocr-settings-group">
								<label class="lumocr-checkbox-label">
									<input type="checkbox" name="lumocr_settings[advanced][hide_restricted_posts]" value="1" <?php checked( ! empty( $lumocr_advanced_settings['hide_restricted_posts'] ) ); ?>>
									<?php esc_html_e( 'Hide Restricted Posts from Archives', 'lumo-access-studio' ); ?>
								</label>
								<p class="description"><?php esc_html_e( 'Restricted posts are left out of archive pages, the blog, search results, and feeds.', 'lumo-access-studio' ); ?></p>
							</div>

							<div class="lumocr-settings-group">
								<label class="lumocr-checkbox-label">
									<input type="checkbox" name="lumocr_settings[advanced][show_excerpt]" value="1" <?php checked( ! empty( $lumocr_advanced_settings['show_excerpt'] ) ); ?>>
									<?php esc_html_e( 'Show Excerpts for Restricted Content', 'lumo-access-studio' ); ?>
								</label>
								<p class="description"><?php esc_html_e( 'Display post excerpts even when content is restricted.', 'lumo-access-studio' ); ?></p>
							</div>

							
						</div>
					</div>

					<!-- Plugin Access Control Section -->
					<div class="lumocr-section">
						<div class="lumocr-section-header">
							<span class="dashicons dashicons-admin-users"></span>
							<h2 class="lumocr-section-title"><?php esc_html_e( 'Plugin Access Control', 'lumo-access-studio' ); ?></h2>
						</div>
						<div class="lumocr-section-content">
							<div class="lumocr-alert lumocr-alert-warning" style="margin-bottom: 20px;">
								<span class="dashicons dashicons-warning"></span>
								<div>
									<strong><?php esc_html_e( 'Control which user roles can access plugin settings and meta box.', 'lumo-access-studio' ); ?></strong><br>
									<?php esc_html_e( 'Administrator role always has access and cannot be removed.', 'lumo-access-studio' ); ?>
								</div>
							</div>

							<div class="lumocr-settings-group">
								<label style="display: block; font-weight: 600; margin-bottom: 10px;">
									<?php esc_html_e( 'Allowed User Roles:', 'lumo-access-studio' ); ?>
								</label>

								<?php
								$lumocr_all_roles      = wp_roles()->get_names();
								$lumocr_allowed_roles  = isset( $lumocr_advanced_settings['allowed_roles'] ) && is_array( $lumocr_advanced_settings['allowed_roles'] ) ? $lumocr_advanced_settings['allowed_roles'] : array( 'administrator' );

								foreach ( $lumocr_all_roles as $lumocr_role_key => $lumocr_role_name ) :
									$lumocr_is_admin    = 'administrator' === $lumocr_role_key;
									$lumocr_is_checked  = in_array( $lumocr_role_key, $lumocr_allowed_roles, true ) || $lumocr_is_admin;
									$lumocr_is_disabled = $lumocr_is_admin;
									?>
									<label class="lumocr-checkbox-label" style="<?php echo $lumocr_is_admin ? 'opacity: 0.7;' : ''; ?>">
										<input 
											type="checkbox" 
											name="lumocr_settings[advanced][allowed_roles][]" 
											value="<?php echo esc_attr( $lumocr_role_key ); ?>" 
											<?php checked( $lumocr_is_checked ); ?>
											<?php disabled( $lumocr_is_disabled ); ?>
											<?php echo $lumocr_is_disabled ? 'onclick="return false;"' : ''; ?>
										>
										<?php echo esc_html( $lumocr_role_name ); ?>
										<?php if ( $lumocr_is_admin ) : ?>
											<em style="color: var(--lumocr-neutral-500); font-size: 12px;"><?php esc_html_e( '(Always enabled)', 'lumo-access-studio' ); ?></em>
										<?php endif; ?>
									</label>
								<?php endforeach; ?>
							</div>

							<div class="lumocr-alert lumocr-alert-danger">
								<span class="dashicons dashicons-warning"></span>
								<div>
									<strong><?php esc_html_e( 'CRITICAL SECURITY WARNING:', 'lumo-access-studio' ); ?></strong>
									<ul style="margin: 10px 0 0 20px; font-size: 13px;">
										<li><?php esc_html_e( 'Only grant access to roles you completely trust.', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Users with access can control all content restrictions.', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Users without access will NOT see the menu or meta box.', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'This setting takes effect immediately after saving.', 'lumo-access-studio' ); ?></li>
									</ul>
								</div>
							</div>
						</div>
					</div>

				<?php elseif ( 'help' === $lumocr_current_tab ) : ?>
					<!-- Help Tab -->
					<div class="lumocr-section">
						<div class="lumocr-section-header">
							<span class="dashicons dashicons-sos"></span>
							<h2 class="lumocr-section-title"><?php esc_html_e( 'How to Use Lumo Content Restriction', 'lumo-access-studio' ); ?></h2>
						</div>
						<div class="lumocr-section-content">
							<p class="description" style="font-size: 15px; margin-bottom: 30px;">
								<?php esc_html_e( 'Learn how to restrict content visibility on your WordPress site', 'lumo-access-studio' ); ?>
							</p>

							<!-- Quick Start -->
							<div class="lumocr-help-quick-start">
								<h3><?php esc_html_e( 'Quick Start', 'lumo-access-studio' ); ?></h3>
								<p style="font-size: 16px; margin-bottom: 20px; opacity: 0.95;">
									<?php esc_html_e( 'There are two ways to restrict content:', 'lumo-access-studio' ); ?>
								</p>
								<div class="lumocr-help-grid">
									<div class="lumocr-help-card">
										<h4><?php esc_html_e( 'Individual Posts/Pages', 'lumo-access-studio' ); ?></h4>
										<p>
											<?php esc_html_e( 'Use the meta box on each post to set specific restrictions. This overrides global settings.', 'lumo-access-studio' ); ?>
										</p>
									</div>
									<div class="lumocr-help-card">
										<h4><?php esc_html_e( 'Global/Post Type Settings', 'lumo-access-studio' ); ?></h4>
										<p>
											<?php esc_html_e( 'Use Global or Post Types tabs to restrict all posts of a specific type at once.', 'lumo-access-studio' ); ?>
										</p>
									</div>
								</div>
							</div>

							<!-- Method 1: Individual Posts -->
							<div class="lumocr-method-card">
								<h3>
									<span class="dashicons dashicons-edit" style="font-size: 24px; width: 24px; height: 24px; vertical-align: middle;"></span>
									<?php esc_html_e( 'Method 1: Restrict Individual Posts/Pages', 'lumo-access-studio' ); ?>
								</h3>
								
								<div class="lumocr-method-steps">
									<h4><?php esc_html_e( 'Steps:', 'lumo-access-studio' ); ?></h4>
									<ol>
										<li><?php esc_html_e( 'Go to Posts > Edit any post', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Find the "Content Restriction Settings" meta box on the right sidebar', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Select Visibility option:', 'lumo-access-studio' ); ?>
											<ul>
												<li><strong><?php esc_html_e( 'Everyone:', 'lumo-access-studio' ); ?></strong> <?php esc_html_e( 'All visitors can view', 'lumo-access-studio' ); ?></li>
												<li><strong><?php esc_html_e( 'Members Only:', 'lumo-access-studio' ); ?></strong> <?php esc_html_e( 'Only logged-in users', 'lumo-access-studio' ); ?></li>
												<li><strong><?php esc_html_e( 'Guests Only:', 'lumo-access-studio' ); ?></strong> <?php esc_html_e( 'Only non-logged-in visitors', 'lumo-access-studio' ); ?></li>
												<li><strong><?php esc_html_e( 'Selected Roles:', 'lumo-access-studio' ); ?></strong> <?php esc_html_e( 'Only specific user roles', 'lumo-access-studio' ); ?></li>
												<li><strong><?php esc_html_e( 'Selected Users:', 'lumo-access-studio' ); ?></strong> <?php esc_html_e( 'Only specific users', 'lumo-access-studio' ); ?></li>
											</ul>
										</li>
										<li><?php esc_html_e( 'Set redirect URL (optional)', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Click Update/Publish', 'lumo-access-studio' ); ?></li>
									</ol>
								</div>

								<div class="lumocr-tip-box">
									<strong><?php esc_html_e( 'Pro Tip:', 'lumo-access-studio' ); ?></strong>
									<p style="margin: 5px 0 0 0;">
										<?php esc_html_e( 'Individual post settings always override global and post type settings!', 'lumo-access-studio' ); ?>
									</p>
								</div>
							</div>

							<!-- Method 2: Global Settings -->
							<div class="lumocr-method-card lumocr-method-green">
								<h3 style="color: #16a34a;">
									<span class="dashicons dashicons-admin-site" style="font-size: 24px; width: 24px; height: 24px; vertical-align: middle;"></span>
									<?php esc_html_e( 'Method 2: Global Restrictions (Entire Site)', 'lumo-access-studio' ); ?>
								</h3>
								
								<div class="lumocr-method-steps" style="background: #f6ffed;">
									<h4><?php esc_html_e( 'Steps:', 'lumo-access-studio' ); ?></h4>
									<ol>
										<li><?php esc_html_e( 'Go to Lumo Content Restriction > General tab', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Enable "Restrict Entire Site"', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Select who can access the site', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Set redirect URL for blocked users', 'lumo-access-studio' ); ?></li>
										<li><?php esc_html_e( 'Click Save Settings', 'lumo-access-studio' ); ?></li>
									</ol>
								</div>

								<div class="lumocr-warning-box">
									<strong><?php esc_html_e( 'Warning:', 'lumo-access-studio' ); ?></strong>
									<p style="margin: 5px 0 0 0;">
										<?php esc_html_e( 'This will restrict your ENTIRE site. Make sure you understand the implications!', 'lumo-access-studio' ); ?>
									</p>
								</div>
							</div>

							<!-- Priority Order -->
							<div class="lumocr-priority-box">
								<h3><?php esc_html_e( 'Priority Order (Important!)', 'lumo-access-studio' ); ?></h3>
								<p style="font-size: 15px; line-height: 1.8; margin-bottom: 15px;">
									<?php esc_html_e( 'When multiple restrictions are set, the plugin uses this priority:', 'lumo-access-studio' ); ?>
								</p>
								<div style="background: rgba(255,255,255,0.15); padding: 20px; border-radius: 8px; backdrop-filter: blur(10px);">
									<ol>
										<li><strong><?php esc_html_e( 'Individual Post Settings', 'lumo-access-studio' ); ?></strong> (<?php esc_html_e( 'Highest Priority', 'lumo-access-studio' ); ?>)</li>
										<li><strong><?php esc_html_e( 'Post Type Settings', 'lumo-access-studio' ); ?></strong></li>
										<li><strong><?php esc_html_e( 'Global Site Settings', 'lumo-access-studio' ); ?></strong> (<?php esc_html_e( 'Lowest Priority', 'lumo-access-studio' ); ?>)</li>
									</ol>
								</div>
							</div>

							<!-- Common Questions -->
							<div class="lumocr-faq-section">
								<h3><?php esc_html_e( 'Common Questions', 'lumo-access-studio' ); ?></h3>
								
								<div class="lumocr-faq-item">
									<h4><?php esc_html_e( 'Q: Can I restrict one post to members and another to guests?', 'lumo-access-studio' ); ?></h4>
									<p><?php esc_html_e( 'Yes! Each post can have different settings using the meta box.', 'lumo-access-studio' ); ?></p>
								</div>

								<div class="lumocr-faq-item">
									<h4><?php esc_html_e( 'Q: Will administrators see restricted content?', 'lumo-access-studio' ); ?></h4>
									<p><?php esc_html_e( 'Yes, you can enable "Exclude Administrators" in Advanced settings to bypass restrictions.', 'lumo-access-studio' ); ?></p>
								</div>

								<div class="lumocr-faq-item">
									<h4><?php esc_html_e( 'Q: What happens if a restricted post is accessed?', 'lumo-access-studio' ); ?></h4>
									<p><?php esc_html_e( 'Users will be redirected to the URL you set, or see a restriction message.', 'lumo-access-studio' ); ?></p>
								</div>

								<div class="lumocr-faq-item">
									<h4><?php esc_html_e( 'Q: Can I control who accesses the plugin settings?', 'lumo-access-studio' ); ?></h4>
									<p><?php esc_html_e( 'Yes! Go to Advanced > Plugin Access Control to select which roles can manage restrictions.', 'lumo-access-studio' ); ?></p>
								</div>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</form>
		</main>
	</div>

	<!-- Guide Popup -->
	<div id="lumocr-guide-popup" class="lumocr-popup-overlay" style="display:none;">
		<div class="lumocr-popup-container">
			<div class="lumocr-popup-header">
				<h3>
					<span class="dashicons dashicons-shield-alt"></span>
					<?php esc_html_e( 'How It Works', 'lumo-access-studio' ); ?>
				</h3>
				<button type="button" class="lumocr-popup-close" id="lumocr-popup-close">
					<span class="dashicons dashicons-no-alt"></span>
				</button>
			</div>
			<div class="lumocr-popup-body">
				<p class="lumocr-popup-intro">
					<?php esc_html_e( 'Lumo Content Restriction helps you control who can see your content. Perfect for membership sites, private content, and role-based access.', 'lumo-access-studio' ); ?>
				</p>
				
				<div class="lumocr-popup-features">
					<div class="lumocr-popup-feature">
						<span class="dashicons dashicons-lock"></span>
						<span><?php esc_html_e( 'Restrict posts, pages & custom types', 'lumo-access-studio' ); ?></span>
					</div>
					<div class="lumocr-popup-feature">
						<span class="dashicons dashicons-groups"></span>
						<span><?php esc_html_e( 'Control access by user role', 'lumo-access-studio' ); ?></span>
					</div>
					<div class="lumocr-popup-feature">
						<span class="dashicons dashicons-migrate"></span>
						<span><?php esc_html_e( 'Custom redirect for unauthorized users', 'lumo-access-studio' ); ?></span>
					</div>
				</div>

				<div class="lumocr-popup-image-section">
					<p class="lumocr-popup-label"><?php esc_html_e( 'Per-Post Control via Meta Box:', 'lumo-access-studio' ); ?></p>
					<img src="<?php echo esc_url( LUMOCR_PLUGIN_URL . 'assets/image/in-pages-metabox.jpg' ); ?>" alt="Meta Box Screenshot" class="lumocr-popup-screenshot">
				</div>
			</div>
			<div class="lumocr-popup-footer">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=lumo-access-studio&tab=help' ) ); ?>" class="lumocr-popup-link">
					<?php esc_html_e( 'Open the guide', 'lumo-access-studio' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>
