<?php
declare( strict_types=1 );

namespace EvolvingSoon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Activator {

	public static function activate(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		if ( false === get_option( 'evso_settings' ) ) {
			add_option( 'evso_settings', Settings::get_defaults(), '', 'no' );
		}

		// Redirect to settings page after activation.
		set_transient( 'evso_activated', 1, 30 );

		flush_rewrite_rules();
	}
}
