<?php
/**
 * Plugin Name:       Evolving Soon
 * Plugin URI:        https://evolvelayers.com/
 * Description:       Premium maintenance & under construction mode plugin with modern design, advanced features, and zero WordPress footprints.
 * Version:           1.7.1
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Ali Raza Usman
 * Author URI:        https://evolvelayers.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       evolving-soon
 * Domain Path:       /languages
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Block activation on PHP < 8.0 with an admin notice instead of a fatal error.
if ( version_compare( PHP_VERSION, '8.0.0', '<' ) ) {
	add_action( 'admin_notices', static function (): void {
		printf(
			'<div class="notice notice-error"><p><strong>Evolving Soon</strong> requires PHP 8.0 or later. Your server is running PHP %s.</p></div>',
			esc_html( PHP_VERSION )
		);
	} );
	return;
}

define( 'EVSO_VERSION',         '1.7.1' );
define( 'EVSO_PLUGIN_FILE',     __FILE__ );
define( 'EVSO_PLUGIN_DIR',      plugin_dir_path( __FILE__ ) );
define( 'EVSO_PLUGIN_URL',      plugin_dir_url( __FILE__ ) );
define( 'EVSO_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

spl_autoload_register( static function ( string $class ): void {
	$prefix   = 'EvolvingSoon\\';
	$base_dir = EVSO_PLUGIN_DIR . 'includes/';

	if ( 0 !== strncmp( $prefix, $class, strlen( $prefix ) ) ) {
		return;
	}

	$relative   = substr( $class, strlen( $prefix ) );
	$parts      = explode( '\\', $relative );
	$class_name = array_pop( $parts );
	// CamelCase + underscores → kebab-case  (e.g. SettingsPage → settings-page).
	$kebab     = preg_replace( '/(?<!^)([A-Z])/', '-$1', str_replace( '_', '-', $class_name ) );
	$file_name = 'class-' . strtolower( $kebab ) . '.php';
	$sub_path   = empty( $parts ) ? '' : strtolower( implode( DIRECTORY_SEPARATOR, $parts ) ) . DIRECTORY_SEPARATOR;
	$file       = $base_dir . $sub_path . $file_name;

	if ( file_exists( $file ) ) {
		require_once $file;
	}
} );

register_activation_hook( __FILE__, static function (): void {
	EvolvingSoon\Activator::activate();
} );

register_deactivation_hook( __FILE__, static function (): void {
	EvolvingSoon\Deactivator::deactivate();
} );

add_action( 'plugins_loaded', static function (): void {
	EvolvingSoon\Plugin::instance()->boot();
} );
