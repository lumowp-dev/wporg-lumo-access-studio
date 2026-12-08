<?php
/**
 * Meta Box Content Template
 *
 * Content restriction settings for individual posts.
 *
 * @package LumoContentRestrictor\Admin\Views
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="lumocr-metabox-wrap">
	<div class="lumocr-metabox-field">
		<label for="lumocr_visibility">
			<strong><?php esc_html_e( 'Visibility', 'lumo-access-studio' ); ?></strong>
		</label>
		<select name="lumocr_visibility" id="lumocr_visibility" class="lumocr-metabox-select">
			<option value="none" <?php selected( $visibility, 'none' ); ?>>
				<?php esc_html_e( '— Use Global Settings —', 'lumo-access-studio' ); ?>
			</option>
			<option value="all" <?php selected( $visibility, 'all' ); ?>>
				<?php esc_html_e( 'Everyone', 'lumo-access-studio' ); ?>
			</option>
			<option value="members" <?php selected( $visibility, 'members' ); ?>>
				<?php esc_html_e( 'Members Only', 'lumo-access-studio' ); ?>
			</option>
			<option value="guests" <?php selected( $visibility, 'guests' ); ?>>
				<?php esc_html_e( 'Guests Only', 'lumo-access-studio' ); ?>
			</option>
			<option value="roles" <?php selected( $visibility, 'roles' ); ?>>
				<?php esc_html_e( 'Selected User Roles', 'lumo-access-studio' ); ?>
			</option>
			<option value="users" <?php selected( $visibility, 'users' ); ?>>
				<?php esc_html_e( 'Selected Users', 'lumo-access-studio' ); ?>
			</option>
		</select>
		<p class="description">
			<?php esc_html_e( 'Control who can view this content.', 'lumo-access-studio' ); ?>
		</p>
	</div>

	<!-- Roles Section -->
	<div id="lumocr-roles-section" class="lumocr-metabox-field" style="<?php echo 'roles' === $visibility ? '' : 'display:none;'; ?>">
		<label>
			<strong><?php esc_html_e( 'Allowed User Roles', 'lumo-access-studio' ); ?></strong>
		</label>
		<div class="lumocr-checkbox-group">
			<?php foreach ( $all_roles as $lumocr_role_key => $lumocr_role_name ) : ?>
				<label class="lumocr-checkbox-label">
					<input 
						type="checkbox" 
						name="lumocr_allowed_roles[]" 
						value="<?php echo esc_attr( $lumocr_role_key ); ?>"
						<?php checked( in_array( $lumocr_role_key, $allowed_roles, true ) ); ?>
					>
					<?php echo esc_html( $lumocr_role_name ); ?>
				</label>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- Users Section -->
	<div id="lumocr-users-section" class="lumocr-metabox-field" style="<?php echo 'users' === $visibility ? '' : 'display:none;'; ?>">
		<label for="lumocr_allowed_users">
			<strong><?php esc_html_e( 'Allowed Users', 'lumo-access-studio' ); ?></strong>
		</label>
		<select name="lumocr_allowed_users[]" id="lumocr_allowed_users" multiple class="lumocr-user-select" style="width: 100%; min-height: 100px;">
			<?php
			if ( ! empty( $allowed_users ) ) {
				foreach ( $allowed_users as $lumocr_user_id ) {
					$lumocr_user = get_userdata( $lumocr_user_id );
					if ( $lumocr_user ) {
						printf(
							'<option value="%d" selected>%s (%s)</option>',
							esc_attr( $lumocr_user_id ),
							esc_html( $lumocr_user->display_name ),
							esc_html( $lumocr_user->user_email )
						);
					}
				}
			}
			?>
		</select>
		<p class="description">
			<?php esc_html_e( 'Hold Ctrl/Cmd to select multiple users.', 'lumo-access-studio' ); ?>
		</p>
	</div>

	<!-- Redirect URL -->
	<div class="lumocr-metabox-field">
		<label for="lumocr_redirect_url">
			<strong><?php esc_html_e( 'Custom Redirect URL', 'lumo-access-studio' ); ?></strong>
		</label>
		<input 
			type="url" 
			name="lumocr_redirect_url" 
			id="lumocr_redirect_url" 
			value="<?php echo esc_url( $redirect_url ); ?>"
			class="lumocr-metabox-input"
			placeholder="<?php echo esc_attr( wp_login_url( get_permalink( $post->ID ) ) ); ?>"
		>
		<p class="description">
			<?php esc_html_e( 'Leave empty to use default redirect URL.', 'lumo-access-studio' ); ?>
		</p>
	</div>

	<!-- Info Box -->
	<div class="lumocr-metabox-info">
		<span class="dashicons dashicons-info"></span>
		<p>
			<?php esc_html_e( 'These settings will override global restrictions for this specific content.', 'lumo-access-studio' ); ?>
		</p>
	</div>
</div>

