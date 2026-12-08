<?php
/**
 * Frontend Restrictor
 *
 * Handles content restriction on the frontend.
 *
 * @package LumoContentRestrictor\Frontend
 * @since 1.0.0
 */

namespace LumoContentRestrictor\Frontend;

defined( 'ABSPATH' ) || exit;

/**
 * Restrictor class.
 *
 * @since 1.0.0
 */
class Restrictor {

	/**
	 * Plugin settings.
	 *
	 * @var array
	 */
	private $settings;

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		$this->settings = get_option( 'lumocr_settings', array() );

		add_action( 'template_redirect', array( $this, 'check_restrictions' ), 1 );
		add_action( 'pre_get_posts', array( $this, 'hide_restricted_from_listings' ) );
		add_filter( 'posts_where', array( $this, 'filter_listing_where' ), 10, 2 );
		add_filter( 'the_content', array( $this, 'filter_content' ), 999 );
		add_filter( 'get_the_excerpt', array( $this, 'filter_excerpt' ), 999, 2 );
		add_action( 'rest_api_init', array( $this, 'register_rest_guards' ) );
	}

	/**
	 * Check and apply restrictions.
	 *
	 * @since 1.0.0
	 */
	public function check_restrictions() {
		// Skip for admins if configured.
		if ( current_user_can( 'manage_options' ) && $this->is_admin_excluded() ) {
			return;
		}

		global $post;

		if ( ! $post || ! is_singular() ) {
			return;
		}
		$visibility = get_post_meta( $post->ID, '_lumocr_visibility', true );
		$rule = $this->rule_for_post_type( $post->post_type );
		$effective = $visibility && 'none' !== $visibility ? $visibility : ( $rule['visibility'] ?? 'all' );
		if ( 'all' !== $effective ) {
			nocache_headers();
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Shared cache-plugin interoperability constant; a private prefix would not be recognized.
				define( 'DONOTCACHEPAGE', true );
			}
		}

		// Check if content is restricted.
		if ( ! $this->is_content_accessible( $post->ID ) ) {
			$this->handle_restricted_access( $post->ID );
		}
	}

	/**
	 * Check if admin is excluded from restrictions.
	 *
	 * @since 1.0.0
	 * @return bool
	 */
	private function is_admin_excluded() {
		return ! empty( $this->settings['global_restrictions']['exclude_admins'] );
	}

	/**
	 * Check if content is accessible.
	 *
	 * @since 1.0.0
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private function is_content_accessible( $post_id ) {
		if ( current_user_can( 'manage_options' ) && $this->is_admin_excluded() ) {
			return true;
		}
		// Get post-specific visibility.
		$visibility = get_post_meta( $post_id, '_lumocr_visibility', true );

		// No per-post rule: post type rules apply on their own, then global rules.
		if ( empty( $visibility ) || 'none' === $visibility ) {
			return $this->check_type_or_global_restrictions( $post_id );
		}

		// Check post-specific restrictions.
		return $this->check_visibility( $visibility, $post_id );
	}

	/**
	 * Post type rules, then global rules.
	 *
	 * A post type rule does not require global restrictions to be enabled.
	 * An individual post rule is handled before this method is called.
	 *
	 * @since 2.10.5
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private function check_type_or_global_restrictions( $post_id ) {
		$post_type = get_post_type( $post_id );
		$rule      = $post_type ? $this->rule_for_post_type( $post_type ) : null;

		if ( null === $rule ) {
			return true;
		}

		return $this->check_visibility( $rule['visibility'] ?? 'all', $post_id, $rule );
	}

	/**
	 * Active rule for a post type, if one applies to every post of that type.
	 *
	 * Post type settings win over the global rule.
	 *
	 * @since 2.10.5
	 * @param string $post_type Post type name.
	 * @return array|null
	 */
	private function rule_for_post_type( $post_type ) {
		$post_type_rules = $this->settings['post_type_restrictions'][ $post_type ] ?? array();
		if ( ! empty( $post_type_rules['enabled'] ) ) {
			return $post_type_rules;
		}

		$global = $this->settings['global_restrictions'] ?? array();
		if ( ! empty( $global['enabled'] ) ) {
			return $global;
		}

		return null;
	}

	/**
	 * Check visibility based on settings.
	 *
	 * @since 1.0.0
	 * @param string $visibility Visibility type.
	 * @param int    $post_id    Post ID.
	 * @param array  $settings   Additional settings.
	 * @return bool
	 */
	private function check_visibility( $visibility, $post_id, $settings = array() ) {
		$is_logged_in = is_user_logged_in();

		switch ( $visibility ) {
			case 'all':
				return true;

			case 'members':
				return $is_logged_in;

			case 'guests':
				return ! $is_logged_in;

			case 'roles':
				if ( ! $is_logged_in ) {
					return false;
				}

				$allowed_roles = array_key_exists( 'allowed_roles', $settings )
					? $settings['allowed_roles']
					: get_post_meta( $post_id, '_lumocr_allowed_roles', true );

				if ( empty( $allowed_roles ) || ! is_array( $allowed_roles ) ) {
					return false;
				}

				$user = wp_get_current_user();
				return count( array_intersect( $user->roles, $allowed_roles ) ) > 0;

			case 'users':
				if ( ! $is_logged_in ) {
					return false;
				}

				$allowed_users = get_post_meta( $post_id, '_lumocr_allowed_users', true );
				if ( empty( $allowed_users ) || ! is_array( $allowed_users ) ) {
					return false;
				}

				return in_array( get_current_user_id(), array_map( 'intval', $allowed_users ), true );

			default:
				return true;
		}
	}

	/**
	 * Handle restricted access.
	 *
	 * @since 1.0.0
	 * @param int $post_id Post ID.
	 */
	private function handle_restricted_access( $post_id ) {
		// Get redirect URL from individual post meta.
		$redirect_url = get_post_meta( $post_id, '_lumocr_redirect_url', true );

		// If no individual redirect URL, check post type restrictions.
		if ( empty( $redirect_url ) ) {
			$post_type = get_post_type( $post_id );
			$pt_settings = $this->settings['post_type_restrictions'][ $post_type ] ?? array();
			if ( empty( $pt_settings['enabled'] ) ) {
				$pt_settings = array();
			}

			// Check if role-specific redirects are enabled for this post type.
			if ( ! empty( $pt_settings['enable_role_redirects'] ) && is_user_logged_in() ) {
				$user = wp_get_current_user();
				$user_roles = (array) $user->roles;

				// Find redirect URL for user's first role (primary role).
				foreach ( $user_roles as $role ) {
					if ( ! empty( $pt_settings['role_redirects'][ $role ] ) ) {
						$redirect_url = $pt_settings['role_redirects'][ $role ];
						break;
					}
				}
			}

			// If no role-specific redirect found, use post type default redirect.
			if ( empty( $redirect_url ) && ! empty( $pt_settings['redirect_url'] ) ) {
				$redirect_url = $pt_settings['redirect_url'];
			}
		}

		// If still no redirect URL, use global default.
		if ( empty( $redirect_url ) && ! empty( $this->settings['global_restrictions']['enabled'] ) ) {
			$redirect_url = $this->settings['global_restrictions']['redirect_url'] ?? '';
		}
		if ( empty( $redirect_url ) ) {
			$redirect_url = $this->settings['redirect_settings']['default_url'] ?? '';
		}
		if ( empty( $redirect_url ) ) {
			$redirect_url = wp_login_url();
		}

		// Add redirect_to parameter if enabled and redirecting to login page.
		$redirect_url = $this->add_redirect_to_parameter( $redirect_url, $post_id );

		// Apply filters for custom handling.
		$redirect_url = apply_filters( 'lumocr_redirect_url', $redirect_url, $post_id );

		nocache_headers();
		if ( is_string( $redirect_url ) && $redirect_url && $redirect_url !== get_permalink( $post_id ) && wp_safe_redirect( esc_url_raw( $redirect_url ) ) ) {
			exit;
		}
		wp_die( esc_html__( 'You do not have permission to view this content.', 'lumo-access-studio' ), '', array( 'response' => 403 ) );
	}

	/**
	 * Add redirect_to parameter to login URLs for return after login.
	 *
	 * @since 2.4.0
	 * @param string $redirect_url Redirect URL.
	 * @param int    $post_id      Post ID user was trying to access.
	 * @return string Modified redirect URL.
	 */
	private function add_redirect_to_parameter( $redirect_url, $post_id ) {
		// Check if return after login is enabled.
		$return_after_login = ! empty( $this->settings['redirect_settings']['return_after_login'] );

		if ( ! $return_after_login ) {
			return $redirect_url;
		}

		// Get the current page URL (the page user was trying to access).
		$current_url = get_permalink( $post_id );

		if ( ! $current_url ) {
			return $redirect_url;
		}

		// Parse the redirect URL.
		$parsed_url = wp_parse_url( $redirect_url );

		if ( ! $parsed_url ) {
			return $redirect_url;
		}

		// Check if redirect URL is WordPress login page.
		$login_url = wp_login_url();
		$login_parsed = wp_parse_url( $login_url );

		// Compare paths to see if it's the login page.
		$is_login_page = false;
		if ( isset( $parsed_url['path'] ) && isset( $login_parsed['path'] ) ) {
			$is_login_page = ( $parsed_url['path'] === $login_parsed['path'] );
		}

		// Also check if URL contains wp-login.php.
		if ( ! $is_login_page && isset( $parsed_url['path'] ) ) {
			$is_login_page = ( false !== strpos( $parsed_url['path'], 'wp-login.php' ) );
		}

		// Also check full URL comparison (for custom login URLs).
		if ( ! $is_login_page ) {
			$redirect_path = isset( $parsed_url['path'] ) ? $parsed_url['path'] : '';
			$login_path = isset( $login_parsed['path'] ) ? $login_parsed['path'] : '';
			if ( $redirect_path && $login_path && $redirect_path === $login_path ) {
				$is_login_page = true;
			}
		}

		// If it's a login page, add redirect_to parameter.
		if ( $is_login_page ) {
			// Parse existing query string.
			$query_args = array();
			if ( ! empty( $parsed_url['query'] ) ) {
				parse_str( $parsed_url['query'], $query_args );
			}

			// Add redirect_to parameter.
			$query_args['redirect_to'] = $current_url;

			// Rebuild URL.
			// Handle absolute URLs.
			if ( isset( $parsed_url['scheme'] ) && isset( $parsed_url['host'] ) ) {
				$redirect_url = $parsed_url['scheme'] . '://' . $parsed_url['host'];
				if ( ! empty( $parsed_url['port'] ) ) {
					$redirect_url .= ':' . $parsed_url['port'];
				}
				$redirect_url .= isset( $parsed_url['path'] ) ? $parsed_url['path'] : '';
			} else {
				// Handle relative URLs.
				$redirect_url = isset( $parsed_url['path'] ) ? $parsed_url['path'] : '';
			}

			// Add query string.
			if ( ! empty( $query_args ) ) {
				$redirect_url .= '?' . http_build_query( $query_args );
			}

			// Add fragment if exists.
			if ( ! empty( $parsed_url['fragment'] ) ) {
				$redirect_url .= '#' . $parsed_url['fragment'];
			}
		}

		return $redirect_url;
	}

	/**
	 * Filter content for restricted posts.
	 *
	 * @since 1.0.0
	 * @param string $content Post content.
	 * @return string
	 */
	public function filter_content( $content ) {
		global $post;

		if ( ! $post ) {
			return $content;
		}

		// Check if content is accessible.
		if ( ! $this->is_content_accessible( $post->ID ) ) {
			$message = $this->settings['redirect_settings']['message'] ?? __( 'This content is restricted.', 'lumo-access-studio' );
			
			return sprintf(
				'<div class="lumocr-restricted-content-message">%s</div>',
				wp_kses_post( $message )
			);
		}

		return $content;
	}

	/**
	 * Filter excerpt for restricted posts.
	 *
	 * @since 1.0.0
	 * @param string   $excerpt Post excerpt.
	 * @param \WP_Post $post    Post object.
	 * @return string
	 */
	public function filter_excerpt( $excerpt, $post ) {
		if ( ! $post ) {
			return $excerpt;
		}

		// Check if should hide excerpts.
		if ( empty( $this->settings['advanced']['show_excerpt'] ) && ! $this->is_content_accessible( $post->ID ) ) {
			return '';
		}

		return $excerpt;
	}

	/**
	 * Mark archive, blog, search, and feed queries that should omit restricted posts.
	 *
	 * @since 2.10.5
	 * @param \WP_Query $query Query being prepared.
	 */
	public function hide_restricted_from_listings( $query ) {
		if ( $query instanceof \WP_Query && $query->get( 'lumocr_internal_rule_scan' ) ) {
			return;
		}
		$is_rest = defined( 'REST_REQUEST' ) && REST_REQUEST;
		if ( ! $query instanceof \WP_Query || ( ! $is_rest && ( is_admin() || ! $query->is_main_query() ) ) ) {
			return;
		}

		if ( ! $is_rest && empty( $this->settings['advanced']['hide_restricted_posts'] ) ) {
			return;
		}

		if ( ! $is_rest && ( $query->is_singular() || ! ( $query->is_home() || $query->is_archive() || $query->is_search() || $query->is_feed() ) ) ) {
			return;
		}

		if ( current_user_can( 'manage_options' ) && $this->is_admin_excluded() ) {
			return;
		}

		$post_types = $this->queried_post_types( $query );
		if ( ! $post_types ) {
			return;
		}

		$blocked = array();
		$open    = array();
		foreach ( $post_types as $post_type ) {
			if ( $this->is_post_type_blocked_for_current_user( $post_type ) ) {
				$blocked[] = $post_type;
			} else {
				$open[] = $post_type;
			}
		}

		$allowed_ids = $blocked ? $this->individual_post_ids( $blocked, true ) : array();
		$denied_ids  = $open ? $this->individual_post_ids( $open, false ) : array();

		if ( ! $blocked && ! $denied_ids ) {
			return;
		}

		$query->set(
			'lumocr_hide_archives',
			array(
				'blocked' => $blocked,
				'allowed' => $allowed_ids,
				'denied'  => $denied_ids,
			)
		);
	}

	/**
	 * Apply the archive exclusion prepared in pre_get_posts.
	 *
	 * Whole post types that the visitor cannot access are removed, except posts
	 * with their own visibility rule that allows access. Posts in an open type
	 * stay listed unless that post has its own denying rule.
	 *
	 * @since 2.10.5
	 * @param string    $where SQL WHERE clause.
	 * @param \WP_Query $query Query being filtered.
	 * @return string
	 */
	public function filter_listing_where( $where, $query ) {
		if ( ! $query instanceof \WP_Query ) {
			return $where;
		}

		$rules = $query->get( 'lumocr_hide_archives' );
		if ( empty( $rules ) || ! is_array( $rules ) ) {
			return $where;
		}

		global $wpdb;

		$blocked = array_values( array_filter( array_map( 'sanitize_key', $rules['blocked'] ?? array() ) ) );
		$allowed = array_values( array_filter( array_map( 'intval', $rules['allowed'] ?? array() ) ) );
		$denied  = array_values( array_filter( array_map( 'intval', $rules['denied'] ?? array() ) ) );

		if ( $blocked ) {
			$type_placeholders = implode( ', ', array_fill( 0, count( $blocked ), '%s' ) );
			$args              = $blocked;
			$override_sql      = '';

			if ( $allowed ) {
				$id_placeholders = implode( ', ', array_fill( 0, count( $allowed ), '%d' ) );
				$override_sql    = " OR {$wpdb->posts}.ID IN ({$id_placeholders})";
				$args            = array_merge( $args, $allowed );
			}

			$where .= $wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Only generated %s/%d placeholders and the core table name are interpolated; all values are passed separately.
				" AND ( {$wpdb->posts}.post_type NOT IN ({$type_placeholders}){$override_sql} )",
				...$args
			);
		}

		if ( $denied ) {
			$id_placeholders = implode( ', ', array_fill( 0, count( $denied ), '%d' ) );
			$where          .= $wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Generated %d placeholders only; each ID is bound below.
				" AND {$wpdb->posts}.ID NOT IN ({$id_placeholders})",
				...$denied
			);
		}

		return $where;
	}

	/**
	 * Post types the listing query will actually read.
	 *
	 * @since 2.10.5
	 * @param \WP_Query $query Query.
	 * @return string[]
	 */
	private function queried_post_types( $query ) {
		$post_type = $query->get( 'post_type' );

		if ( empty( $post_type ) || 'any' === $post_type ) {
			if ( $query->is_search() ) {
				$post_type = get_post_types( array( 'exclude_from_search' => false ), 'names' );
			} else {
				$post_type = array( 'post' );
			}
		}

		$post_types = is_array( $post_type ) ? $post_type : array( $post_type );

		return array_values( array_filter( array_map( 'sanitize_key', $post_types ) ) );
	}

	/**
	 * Whether every post of this type is blocked unless a post sets its own rule.
	 *
	 * @since 2.10.5
	 * @param string $post_type Post type name.
	 * @return bool
	 */
	private function is_post_type_blocked_for_current_user( $post_type ) {
		$rule = $this->rule_for_post_type( $post_type );
		if ( null === $rule ) {
			return false;
		}

		return ! $this->check_visibility( $rule['visibility'] ?? 'all', 0, $rule );
	}

	/**
	 * Published posts that set their own visibility, split by whether the visitor may see them.
	 *
	 * @since 2.10.5
	 * @param string[] $post_types Post types to scan.
	 * @param bool     $accessible True to return posts the visitor can open.
	 * @return int[]
	 */
	private function individual_post_ids( $post_types, $accessible ) {
		$ids = get_posts(
			array(
				'lumocr_internal_rule_scan' => true,
				'post_type'              => $post_types,
				'post_status'            => 'publish',
				'posts_per_page'         => -1,
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'suppress_filters'       => false,
				'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => '_lumocr_visibility',
						'value'   => array( 'all', 'members', 'guests', 'roles', 'users' ),
						'compare' => 'IN',
					),
				),
			)
		);

		$matched = array();
		foreach ( $ids as $post_id ) {
			$visibility = get_post_meta( $post_id, '_lumocr_visibility', true );
			$can_access = $this->check_visibility( $visibility, (int) $post_id );
			if ( $accessible === $can_access ) {
				$matched[] = (int) $post_id;
			}
		}

		return $matched;
	}

	/** Register guards for the standard REST endpoints of public post types. */
	public function register_rest_guards() {
		foreach ( get_post_types( array( 'public' => true, 'show_in_rest' => true ) ) as $post_type ) {
			add_filter( 'rest_prepare_' . $post_type, array( $this, 'protect_rest_response' ), 10, 3 );
		}
	}

	/**
	 * Prevent denied readers from receiving raw or rendered REST content.
	 *
	 * @param \WP_REST_Response $response Response.
	 * @param \WP_Post $post Post.
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response
	 */
	public function protect_rest_response( $response, $post, $request ) {
		if ( 'edit' === $request->get_param( 'context' ) && current_user_can( 'edit_post', $post->ID ) ) {
			return $response;
		}
		if ( ! $this->is_content_accessible( $post->ID ) ) {
			$status = rest_authorization_required_code();
			return new \WP_REST_Response( array(
				'code' => 'lumocr_rest_forbidden',
				'message' => __( 'You do not have permission to view this content.', 'lumo-access-studio' ),
				'data' => array( 'status' => $status ),
			), $status );
		}
		return $response;
	}
}

