<?php
declare( strict_types=1 );

namespace EvolvingSoon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Core plugin singleton — wires all services together.
 */
final class Plugin {

	private static ?self $instance = null;
	private Settings $settings;
	private Security $security;

	private function __construct() {}
	private function __clone() {}

	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function boot(): void {
		$this->settings = new Settings();
		$this->security = new Security();

		$this->load_textdomain();

		if ( is_admin() ) {
			( new Admin\Admin( $this->settings, $this->security ) )->init();
		}

		( new Frontend\Frontend( $this->settings, $this->security ) )->init();
	}

	public function settings(): Settings {
		return $this->settings;
	}

	public function security(): Security {
		return $this->security;
	}

	private function load_textdomain(): void {
		load_plugin_textdomain(
			'evolving-soon',
			false,
			dirname( EVSO_PLUGIN_BASENAME ) . '/languages'
		);
	}
}
