<?php
declare( strict_types=1 );

namespace EvolvingSoon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Settings {

	private const OPTION_KEY = 'evso_settings';
	private array $options;

	public function __construct() {
		$this->options = wp_parse_args(
			(array) get_option( self::OPTION_KEY, [] ),
			self::get_defaults()
		);
	}

	public function get( string $key, mixed $fallback = null ): mixed {
		return $this->options[ $key ] ?? $fallback;
	}

	public function all(): array {
		return $this->options;
	}

	public function save( array $data ): bool {
		$sanitized     = $this->sanitize( $data );
		$this->options = wp_parse_args( $sanitized, self::get_defaults() );
		return update_option( self::OPTION_KEY, $this->options );
	}

	// phpcs:disable Generic.Metrics.CyclomaticComplexity.MaxExceeded
	private function sanitize( array $data ): array {
		$s = [];

		// General.
		$s['enabled']       = ! empty( $data['enabled'] ) ? 1 : 0;
		$s['site_title']    = sanitize_text_field( $data['site_title'] ?? '' );
		$s['site_subtitle'] = sanitize_text_field( $data['site_subtitle'] ?? '' );
		$s['main_heading']  = sanitize_text_field( $data['main_heading'] ?? '' );
		$s['sub_heading']   = wp_kses_post( $data['sub_heading'] ?? '' );
		$s['footer_text']   = sanitize_text_field( $data['footer_text'] ?? '' );

		// Branding.
		$s['logo_id']            = absint( $data['logo_id'] ?? 0 );
		$s['favicon_id']         = absint( $data['favicon_id'] ?? 0 );
		$s['bg_image_id']        = absint( $data['bg_image_id'] ?? 0 );
		$s['bg_overlay_color']   = sanitize_hex_color( $data['bg_overlay_color'] ?? '' ) ?: '#000000';
		$s['bg_overlay_opacity'] = min( 100, max( 0, absint( $data['bg_overlay_opacity'] ?? 50 ) ) );
		$s['accent_color']       = sanitize_hex_color( $data['accent_color'] ?? '' ) ?: '#6366f1';
		$s['bg_gradient_from']   = sanitize_hex_color( $data['bg_gradient_from'] ?? '' ) ?: '#0f0f23';
		$s['bg_gradient_to']     = sanitize_hex_color( $data['bg_gradient_to'] ?? '' ) ?: '#1a1a3e';

		// Typography.
		$font_options      = [ 'Inter', 'Poppins', 'Playfair Display', 'Montserrat', 'Raleway', 'Lato', 'Roboto', 'Open Sans' ];
		$s['body_font']    = in_array( $data['body_font'] ?? 'Inter', $font_options, true ) ? $data['body_font'] : 'Inter';
		$s['heading_font'] = in_array( $data['heading_font'] ?? 'Poppins', $font_options, true ) ? $data['heading_font'] : 'Poppins';

		// Contact.
		$s['company_name']  = sanitize_text_field( $data['company_name'] ?? '' );
		$s['contact_phone'] = sanitize_text_field( $data['contact_phone'] ?? '' );
		$s['whatsapp']      = sanitize_text_field( $data['whatsapp'] ?? '' );
		$s['email']         = sanitize_email( $data['email'] ?? '' );
		$s['address']       = sanitize_textarea_field( $data['address'] ?? '' );

		// Social.
		foreach ( [ 'facebook', 'instagram', 'linkedin', 'tiktok', 'twitter', 'youtube' ] as $net ) {
			$s[ 'social_' . $net ] = esc_url_raw( $data[ 'social_' . $net ] ?? '' );
		}

		// Content.
		$s['content_text'] = sanitize_textarea_field( $data['content_text'] ?? '' );
		$s['cta_text']     = sanitize_text_field( $data['cta_text'] ?? '' );
		$s['cta_url']      = esc_url_raw( $data['cta_url'] ?? '' );

		// Countdown.
		$s['show_countdown'] = ! empty( $data['show_countdown'] ) ? 1 : 0;
		$s['launch_date']    = sanitize_text_field( $data['launch_date'] ?? '' );

		// SEO.
		$s['meta_title']       = sanitize_text_field( $data['meta_title'] ?? '' );
		$s['meta_description'] = sanitize_textarea_field( $data['meta_description'] ?? '' );
		$s['og_image_id']      = absint( $data['og_image_id'] ?? 0 );

		// Advanced.
		$s['custom_css']      = wp_strip_all_tags( $data['custom_css'] ?? '' );
		$s['custom_js']       = wp_unslash( $data['custom_js'] ?? '' ); // Admin-only, trust cap check.
		$s['excluded_urls']   = sanitize_textarea_field( $data['excluded_urls'] ?? '' );
		$s['whitelisted_ips'] = sanitize_textarea_field( $data['whitelisted_ips'] ?? '' );
		$s['allowed_roles']   = array_map( 'sanitize_text_field', (array) ( $data['allowed_roles'] ?? [] ) );
		$s['retry_after']     = absint( $data['retry_after'] ?? 3600 );

		// SEO.
		$s['seo_block_indexing'] = ! empty( $data['seo_block_indexing'] ) ? 1 : 0;

		// Template.
		$valid_templates = [ 'minimal', 'split', 'corporate', 'dark', 'agency', 'tech', 'workshop' ];
		$s['template']   = in_array( $data['template'] ?? 'minimal', $valid_templates, true ) ? $data['template'] : 'minimal';

		// Scheduled.
		$s['scheduled_enabled'] = ! empty( $data['scheduled_enabled'] ) ? 1 : 0;
		$s['scheduled_start']   = sanitize_text_field( $data['scheduled_start'] ?? '' );
		$s['scheduled_end']     = sanitize_text_field( $data['scheduled_end'] ?? '' );

		return $s;
	}
	// phpcs:enable

	public static function get_defaults(): array {
		return [
			'enabled'           => 0,
			'site_title'        => get_bloginfo( 'name' ),
			'site_subtitle'     => 'Something amazing is coming',
			'main_heading'      => 'Under Construction',
			'sub_heading'       => 'Our team is working hard to bring you something exceptional. Stay tuned.',
			'footer_text'       => '&copy; ' . gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) . '. All rights reserved.',
			'logo_id'           => 0,
			'favicon_id'        => 0,
			'bg_image_id'       => 0,
			'bg_overlay_color'  => '#000000',
			'bg_overlay_opacity'=> 55,
			'accent_color'      => '#6366f1',
			'bg_gradient_from'  => '#0f0f23',
			'bg_gradient_to'    => '#1a1a3e',
			'body_font'         => 'Inter',
			'heading_font'      => 'Poppins',
			'company_name'      => get_bloginfo( 'name' ),
			'contact_phone'     => '',
			'whatsapp'          => '',
			'email'             => get_option( 'admin_email' ),
			'address'           => '',
			'social_facebook'   => '',
			'social_instagram'  => '',
			'social_linkedin'   => '',
			'social_tiktok'     => '',
			'social_twitter'    => '',
			'social_youtube'    => '',
			'content_text'      => "Our team is crafting something remarkable.\nWe'll be back with a fresh new experience very soon.",
			'cta_text'          => 'Notify Me',
			'cta_url'           => '',
			'show_countdown'    => 0,
			'launch_date'       => '',
			'meta_title'        => 'Under Construction — Coming Soon',
			'meta_description'  => 'Our website is currently under construction. We will be back soon!',
			'og_image_id'       => 0,
			'seo_block_indexing'=> 1,
			'custom_css'        => '',
			'custom_js'         => '',
			'excluded_urls'     => '',
			'whitelisted_ips'   => '',
			'allowed_roles'     => [],
			'retry_after'       => 3600,
			'template'          => 'minimal',
			'scheduled_enabled' => 0,
			'scheduled_start'   => '',
			'scheduled_end'     => '',
		];
	}
}
