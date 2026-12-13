<?php
declare( strict_types=1 );

namespace EvolvingSoon\Admin;

use EvolvingSoon\Settings;
use EvolvingSoon\Security;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Admin {

	private Settings     $settings;
	private Security     $security;
	private SettingsPage $page;

	public function __construct( Settings $settings, Security $security ) {
		$this->settings = $settings;
		$this->security = $security;
		$this->page     = new SettingsPage( $settings, $security );
	}

	public function init(): void {
		add_action( 'admin_menu',              [ $this, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts',   [ $this, 'enqueue_assets' ] );
		add_action( 'admin_bar_menu',          [ $this, 'admin_bar_indicator' ], 100 );
		add_action( 'admin_notices',           [ $this, 'maintenance_active_notice' ] );
		add_action( 'admin_init',              [ $this, 'activation_redirect' ] );
		add_filter( 'plugin_action_links_' . EVSO_PLUGIN_BASENAME, [ $this, 'action_links' ] );

		add_action( 'wp_ajax_evso_save_settings',   [ $this->page, 'ajax_save' ] );
		add_action( 'wp_ajax_evso_export_settings', [ $this->page, 'ajax_export' ] );
		add_action( 'wp_ajax_evso_import_settings', [ $this->page, 'ajax_import' ] );
		add_action( 'wp_ajax_evso_reset_settings',  [ $this->page, 'ajax_reset' ] );
	}

	public function register_menu(): void {
		add_menu_page(
			__( 'Evolving Soon', 'evolving-soon' ),
			__( 'Evolving Soon', 'evolving-soon' ),
			'manage_options',
			'evolving-soon',
			[ $this->page, 'render' ],
			'dashicons-hammer',
			81
		);
	}

	public function enqueue_assets( string $hook ): void {
		if ( 'toplevel_page_evolving-soon' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'evso-admin',
			EVSO_PLUGIN_URL . 'assets/admin/css/admin.css',
			[],
			EVSO_VERSION
		);

		wp_enqueue_media();

		wp_enqueue_script(
			'evso-admin',
			EVSO_PLUGIN_URL . 'assets/admin/js/admin.js',
			[],
			EVSO_VERSION,
			true
		);

		wp_localize_script( 'evso-admin', 'evsoAdmin', [
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'evso_admin_nonce' ),
			'i18n'    => [
				'saved'        => __( 'Settings saved successfully.', 'evolving-soon' ),
				'saveError'    => __( 'Failed to save. Please try again.', 'evolving-soon' ),
				'confirmReset' => __( 'Reset all settings to defaults? This cannot be undone.', 'evolving-soon' ),
				'exported'     => __( 'Settings exported.', 'evolving-soon' ),
				'imported'     => __( 'Settings imported successfully.', 'evolving-soon' ),
				'importError'  => __( 'Invalid import file.', 'evolving-soon' ),
				'selectImage'  => __( 'Select Image', 'evolving-soon' ),
				'useImage'     => __( 'Use This Image', 'evolving-soon' ),
				'removeImage'  => __( 'Remove', 'evolving-soon' ),
			],
		] );
	}

	public function admin_bar_indicator( \WP_Admin_Bar $bar ): void {
		if ( ! $this->security->current_user_can_manage() ) {
			return;
		}

		$active = (bool) $this->settings->get( 'enabled' );

		$bar->add_node( [
			'id'    => 'evso-indicator',
			'title' => $active
				? '<span class="evso-ab-dot evso-ab-dot--on"></span>' . __( 'Maintenance ON', 'evolving-soon' )
				: '<span class="evso-ab-dot evso-ab-dot--off"></span>' . __( 'Maintenance OFF', 'evolving-soon' ),
			'href'  => admin_url( 'admin.php?page=evolving-soon' ),
			'meta'  => [ 'title' => __( 'Evolving Soon Settings', 'evolving-soon' ) ],
		] );
	}

	/**
	 * Show a prominent notice in wp-admin when maintenance mode is on.
	 */
	public function maintenance_active_notice(): void {
		if ( ! $this->security->current_user_can_manage() ) {
			return;
		}

		if ( ! (bool) $this->settings->get( 'enabled' ) ) {
			return;
		}

		$screen = get_current_screen();
		// Only show on plugin's own page OR the dashboard.
		if ( $screen && ! in_array( $screen->id, [ 'dashboard', 'toplevel_page_evolving-soon' ], true ) ) {
			return;
		}

		printf(
			'<div class="notice notice-warning" style="border-left-color:#ef4444;background:#fef2f2;">
				<p style="display:flex;align-items:center;gap:.6rem;font-size:.9rem;">
					<span style="font-size:1.1rem">🔴</span>
					<strong>%s</strong> — %s
					<a href="%s" style="margin-left:auto;text-decoration:none;background:#ef4444;color:#fff;padding:.3rem .9rem;border-radius:6px;font-size:.8rem;font-weight:600">%s</a>
				</p>
			</div>',
			esc_html__( 'Maintenance Mode is ACTIVE', 'evolving-soon' ),
			esc_html__( 'Visitors are seeing your maintenance page. You\'re bypassing it as an administrator. Visit the frontend in an incognito window to preview it.', 'evolving-soon' ),
			esc_url( admin_url( 'admin.php?page=evolving-soon' ) ),
			esc_html__( 'Manage', 'evolving-soon' )
		);
	}

	/**
	 * Redirect to settings page immediately after plugin activation.
	 */
	public function activation_redirect(): void {
		if ( ! get_transient( 'evso_activated' ) ) {
			return;
		}

		delete_transient( 'evso_activated' );

		if ( ! $this->security->current_user_can_manage() ) {
			return;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=evolving-soon&evso_welcome=1' ) );
		exit;
	}

	public function action_links( array $links ): array {
		array_unshift(
			$links,
			'<a href="' . esc_url( admin_url( 'admin.php?page=evolving-soon' ) ) . '">' . __( 'Settings', 'evolving-soon' ) . '</a>'
		);
		return $links;
	}
}
