<?php
declare( strict_types=1 );

namespace EvolvingSoon\Frontend;

use EvolvingSoon\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Renderer {

	private Settings $settings;
	private array    $opts;

	public function __construct( Settings $settings ) {
		$this->settings = $settings;
		$this->opts     = $settings->all();
	}

	public function render(): void {
		$this->send_headers();

		ob_start();
		include $this->resolve_template();
		echo ob_get_clean(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	private function send_headers(): void {
		$retry = max( 60, (int) $this->settings->get( 'retry_after', 3600 ) );

		http_response_code( 503 );
		header( 'HTTP/1.1 503 Service Unavailable' );
		header( 'Status: 503 Service Unavailable' );
		header( 'Retry-After: ' . $retry );
		header( 'Cache-Control: no-store, no-cache, must-revalidate' );
		header( 'Pragma: no-cache' );
		header( 'X-Robots-Tag: noindex, nofollow' );
	}

	private function resolve_template(): string {
		$name  = sanitize_key( $this->settings->get( 'template', 'minimal' ) );
		$valid = [ 'minimal', 'split', 'corporate', 'dark', 'agency', 'tech', 'workshop' ];

		if ( ! in_array( $name, $valid, true ) ) {
			$name = 'minimal';
		}

		// Allow child/parent-theme overrides.
		$theme_file = get_stylesheet_directory() . '/evso-templates/template-' . $name . '.php';
		if ( file_exists( $theme_file ) ) {
			return $theme_file;
		}

		return EVSO_PLUGIN_DIR . 'includes/frontend/templates/template-' . $name . '.php';
	}

	// ── Data helpers ──────────────────────────────────────────────────────────

	public function get( string $key, mixed $fallback = '' ): mixed {
		return $this->opts[ $key ] ?? $fallback;
	}

	public function e( string $key, string $fallback = '' ): void {
		echo esc_html( $this->get( $key, $fallback ) );
	}

	public function attachment_url( string $key ): string {
		$id = (int) $this->get( $key );
		if ( $id < 1 ) {
			return '';
		}
		return wp_get_attachment_image_url( $id, 'full' ) ?: '';
	}

	public function get_accent_color(): string {
		return sanitize_hex_color( $this->get( 'accent_color', '#6366f1' ) ) ?: '#6366f1';
	}

	public function get_overlay_rgba(): string {
		$hex     = sanitize_hex_color( $this->get( 'bg_overlay_color', '#000000' ) ) ?: '#000000';
		$opacity = min( 100, max( 0, (int) $this->get( 'bg_overlay_opacity', 55 ) ) );
		$alpha   = round( $opacity / 100, 2 );
		/** @var int[] $rgb */
		$rgb = sscanf( $hex, '#%02x%02x%02x' );
		return sprintf( 'rgba(%d,%d,%d,%s)', $rgb[0], $rgb[1], $rgb[2], $alpha );
	}

	public function get_social_links(): array {
		$map = [
			'facebook'  => [ 'label' => 'Facebook',  'path' => 'M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z' ],
			'instagram' => [ 'label' => 'Instagram', 'path' => 'M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37zM17.5 6.5h.01M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9A5.5 5.5 0 0 1 16.5 22h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2z' ],
			'linkedin'  => [ 'label' => 'LinkedIn',  'path' => 'M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2zM4 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4z' ],
			'tiktok'    => [ 'label' => 'TikTok',    'path' => 'M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5' ],
			'twitter'   => [ 'label' => 'X/Twitter', 'path' => 'M18 6L6 18M6 6l12 12' ],
			'youtube'   => [ 'label' => 'YouTube',   'path' => 'M22.54 6.42A2.78 2.78 0 0 0 20.6 4.47C19 4 12 4 12 4s-7 0-8.6.47A2.78 2.78 0 0 0 1.46 6.42 29.94 29.94 0 0 0 1 12a29.94 29.94 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.4 19.53C5 20 12 20 12 20s7 0 8.6-.47a2.78 2.78 0 0 0 1.94-1.95A29.94 29.94 0 0 0 23 12a29.94 29.94 0 0 0-.46-5.58zM10 15V9l5.2 3z' ],
		];

		$active = [];
		foreach ( $map as $key => $meta ) {
			$url = (string) $this->get( 'social_' . $key, '' );
			if ( '' !== $url ) {
				$active[ $key ] = array_merge( $meta, [ 'url' => $url ] );
			}
		}

		return $active;
	}

	public function get_google_fonts_url(): string {
		$body    = str_replace( ' ', '+', (string) $this->get( 'body_font', 'Inter' ) );
		$heading = str_replace( ' ', '+', (string) $this->get( 'heading_font', 'Poppins' ) );
		$fonts   = array_unique( [ $body, $heading ] );

		$families = implode( '&family=', array_map(
			fn( $f ) => $f . ':wght@300;400;500;600;700;800',
			$fonts
		) );

		return 'https://fonts.googleapis.com/css2?family=' . $families . '&display=swap';
	}

	public function has_countdown(): bool {
		return (bool) $this->get( 'show_countdown' ) && '' !== (string) $this->get( 'launch_date' );
	}

	public function get_contact_items(): array {
		$items = [];

		$phone    = (string) $this->get( 'contact_phone', '' );
		$whatsapp = (string) $this->get( 'whatsapp', '' );
		$email    = (string) $this->get( 'email', '' );
		$address  = (string) $this->get( 'address', '' );

		if ( '' !== $phone ) {
			$items[] = [ 'type' => 'phone', 'value' => $phone, 'href' => 'tel:' . preg_replace( '/\s+/', '', $phone ) ];
		}
		if ( '' !== $whatsapp ) {
			$items[] = [ 'type' => 'whatsapp', 'value' => $whatsapp, 'href' => 'https://wa.me/' . preg_replace( '/\D/', '', $whatsapp ) ];
		}
		if ( '' !== $email ) {
			$items[] = [ 'type' => 'email', 'value' => $email, 'href' => 'mailto:' . $email ];
		}
		if ( '' !== $address ) {
			$items[] = [ 'type' => 'address', 'value' => $address, 'href' => '' ];
		}

		return $items;
	}
}
