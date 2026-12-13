<?php
/**
 * Fired when the plugin is uninstalled.
 */

declare( strict_types=1 );

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	$sites = get_sites( [ 'fields' => 'ids', 'number' => 0 ] );
	foreach ( $sites as $site_id ) {
		switch_to_blog( $site_id );
		delete_option( 'evso_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'evso_settings' );
}
