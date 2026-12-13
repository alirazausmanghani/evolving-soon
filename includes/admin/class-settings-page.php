<?php
declare( strict_types=1 );

namespace EvolvingSoon\Admin;

use EvolvingSoon\Settings;
use EvolvingSoon\Security;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SettingsPage {

	private Settings $settings;
	private Security $security;

	public function __construct( Settings $settings, Security $security ) {
		$this->settings = $settings;
		$this->security = $security;
	}

	public function render(): void {
		if ( ! $this->security->current_user_can_manage() ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'evolving-soon' ) );
		}

		include EVSO_PLUGIN_DIR . 'includes/admin/views/admin-page.php';
	}

	public function ajax_save(): void {
		$this->gate();

		$data = [];
		if ( ! empty( $_POST['settings'] ) ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			parse_str( wp_unslash( $_POST['settings'] ), $data );
		}

		if ( $this->settings->save( $data ) ) {
			wp_send_json_success( [ 'message' => __( 'Settings saved successfully.', 'evolving-soon' ) ] );
		}

		wp_send_json_error( [ 'message' => __( 'Could not save settings.', 'evolving-soon' ) ] );
	}

	public function ajax_export(): void {
		$this->gate();

		wp_send_json_success( [
			// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
			'data'     => base64_encode( (string) wp_json_encode( $this->settings->all() ) ),
			'filename' => 'evso-settings-' . gmdate( 'Y-m-d' ) . '.json',
		] );
	}

	public function ajax_import(): void {
		$this->gate();

		$raw = sanitize_textarea_field( wp_unslash( $_POST['import_data'] ?? '' ) );
		if ( '' === $raw ) {
			wp_send_json_error( [ 'message' => __( 'No data provided.', 'evolving-soon' ) ] );
		}

		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
		$decoded = json_decode( base64_decode( $raw ), true );
		if ( ! is_array( $decoded ) ) {
			wp_send_json_error( [ 'message' => __( 'Invalid import data.', 'evolving-soon' ) ] );
		}

		if ( $this->settings->save( $decoded ) ) {
			wp_send_json_success( [ 'message' => __( 'Settings imported.', 'evolving-soon' ) ] );
		}

		wp_send_json_error( [ 'message' => __( 'Import failed.', 'evolving-soon' ) ] );
	}

	public function ajax_reset(): void {
		$this->gate();

		update_option( 'evso_settings', Settings::get_defaults() );
		wp_send_json_success( [ 'message' => __( 'Settings reset to defaults.', 'evolving-soon' ) ] );
	}

	private function gate(): void {
		if ( ! $this->security->current_user_can_manage() ) {
			wp_send_json_error( [ 'message' => __( 'Unauthorized.', 'evolving-soon' ) ], 403 );
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['nonce'] ?? '' ) );
		if ( ! $this->security->verify_nonce( $nonce, 'evso_admin_nonce' ) ) {
			wp_send_json_error( [ 'message' => __( 'Security check failed.', 'evolving-soon' ) ], 403 );
		}
	}
}
