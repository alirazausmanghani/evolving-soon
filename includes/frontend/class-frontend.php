<?php
declare( strict_types=1 );

namespace EvolvingSoon\Frontend;

use EvolvingSoon\Settings;
use EvolvingSoon\Security;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Frontend {

	private Settings $settings;
	private Security $security;

	public function __construct( Settings $settings, Security $security ) {
		$this->settings = $settings;
		$this->security = $security;
	}

	public function init(): void {
		add_action( 'template_redirect', [ $this, 'maybe_intercept' ], 1 );
		add_filter( 'robots_txt',        [ $this, 'filter_robots_txt' ], 10, 2 );
		add_action( 'admin_bar_menu',    [ $this, 'admin_bar_notice' ], 100 );
		add_action( 'wp_head',           [ $this, 'admin_bar_notice_css' ] );
		add_action( 'admin_head',        [ $this, 'admin_bar_notice_css' ] );
	}

	// ── Main intercept ────────────────────────────────────────────────────────

	public function maybe_intercept(): void {
		if ( ! $this->is_maintenance_active() ) {
			return;
		}

		if ( $this->should_bypass() ) {
			return;
		}

		( new Renderer( $this->settings ) )->render();
		exit;
	}

	// ── Robots.txt ────────────────────────────────────────────────────────────

	/**
	 * When maintenance is active and seo_block_indexing is on, tell all crawlers to stay out.
	 */
	public function filter_robots_txt( string $output, bool $public ): string {
		if ( ! $this->is_maintenance_active() ) {
			return $output;
		}

		if ( ! (bool) $this->settings->get( 'seo_block_indexing', 1 ) ) {
			return $output;
		}

		return "User-agent: *\nDisallow: /\n\n" . $output;
	}

	// ── Admin bar notice ──────────────────────────────────────────────────────

	public function admin_bar_notice( \WP_Admin_Bar $wp_admin_bar ): void {
		if ( ! current_user_can( 'manage_options' ) || ! $this->is_maintenance_active() ) {
			return;
		}

		$settings_url = admin_url( 'admin.php?page=evolving-soon' );

		$wp_admin_bar->add_node( [
			'id'    => 'evso-maintenance-notice',
			'title' => '🔴 &nbsp;MAINTENANCE MODE ACTIVE',
			'href'  => $settings_url,
			'meta'  => [ 'class' => 'evso-maintenance-notice' ],
		] );

		$wp_admin_bar->add_node( [
			'id'     => 'evso-manage-settings',
			'parent' => 'evso-maintenance-notice',
			'title'  => '⚙️ &nbsp;Manage Settings',
			'href'   => $settings_url,
		] );

		$wp_admin_bar->add_node( [
			'id'     => 'evso-preview-hint',
			'parent' => 'evso-maintenance-notice',
			'title'  => '🕵️ &nbsp;Open incognito to preview',
			'href'   => '#',
			'meta'   => [ 'onclick' => 'return false;' ],
		] );
	}

	public function admin_bar_notice_css(): void {
		if ( ! current_user_can( 'manage_options' ) || ! $this->is_maintenance_active() ) {
			return;
		}

		echo '<style>
#wp-admin-bar-evso-maintenance-notice > .ab-item {
	background: #991b1b !important;
	color: #fff !important;
	font-weight: 600 !important;
	letter-spacing: .01em;
}
#wp-admin-bar-evso-maintenance-notice > .ab-item:hover,
#wp-admin-bar-evso-maintenance-notice:hover > .ab-item {
	background: #7f1d1d !important;
	color: #fff !important;
}
#wp-admin-bar-evso-maintenance-notice .ab-sub-wrapper {
	background: #7f1d1d !important;
	min-width: 240px !important;
}
#wp-admin-bar-evso-maintenance-notice .ab-submenu .ab-item {
	color: rgba(255,255,255,.85) !important;
}
#wp-admin-bar-evso-maintenance-notice .ab-submenu .ab-item:hover {
	background: rgba(0,0,0,.2) !important;
	color: #fff !important;
}
#wp-admin-bar-evso-preview-hint > .ab-item {
	cursor: default !important;
	opacity: .75;
}
</style>';
	}

	// ── Helpers ───────────────────────────────────────────────────────────────

	public function is_maintenance_active(): bool {
		if ( (bool) $this->settings->get( 'enabled' ) ) {
			return true;
		}

		if ( ! (bool) $this->settings->get( 'scheduled_enabled' ) ) {
			return false;
		}

		$start = (string) $this->settings->get( 'scheduled_start', '' );
		$end   = (string) $this->settings->get( 'scheduled_end', '' );

		if ( '' === $start && '' === $end ) {
			return false;
		}

		$now = current_time( 'timestamp' );

		if ( '' !== $start && $now < strtotime( $start ) ) {
			return false;
		}

		if ( '' !== $end && $now > strtotime( $end ) ) {
			return false;
		}

		return true;
	}

	private function should_bypass(): bool {
		if ( current_user_can( 'manage_options' ) ) {
			return true;
		}

		$allowed_roles = (array) $this->settings->get( 'allowed_roles', [] );
		if ( ! empty( $allowed_roles ) && $this->security->is_role_allowed( $allowed_roles ) ) {
			return true;
		}

		$ips = (string) $this->settings->get( 'whitelisted_ips', '' );
		if ( '' !== $ips && $this->security->is_ip_whitelisted( $ips ) ) {
			return true;
		}

		$excluded = (string) $this->settings->get( 'excluded_urls', '' );
		if ( '' !== $excluded && $this->is_current_url_excluded( $excluded ) ) {
			return true;
		}

		return false;
	}

	private function is_current_url_excluded( string $raw ): bool {
		$current_path = wp_parse_url( home_url( add_query_arg( [] ) ), PHP_URL_PATH ) ?? '';
		$current_url  = home_url( add_query_arg( [] ) );

		foreach ( $this->parse_lines( $raw ) as $pattern ) {
			$regex = '#^' . str_replace( '\*', '.*', preg_quote( $pattern, '#' ) ) . '#i';
			if ( preg_match( $regex, $current_path ) || preg_match( $regex, $current_url ) ) {
				return true;
			}
		}

		return false;
	}

	private function parse_lines( string $raw ): array {
		return array_filter( array_map( 'trim', explode( "\n", $raw ) ) );
	}
}
