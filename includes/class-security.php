<?php
declare( strict_types=1 );

namespace EvolvingSoon;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Security {

	public function verify_nonce( string $nonce, string $action ): bool {
		return (bool) wp_verify_nonce( $nonce, $action );
	}

	public function current_user_can_manage(): bool {
		return current_user_can( 'manage_options' );
	}

	public function get_current_ip(): string {
		$keys = [
			'HTTP_CF_CONNECTING_IP',
			'HTTP_X_FORWARDED_FOR',
			'HTTP_X_REAL_IP',
			'REMOTE_ADDR',
		];

		foreach ( $keys as $key ) {
			if ( empty( $_SERVER[ $key ] ) ) {
				continue;
			}

			$raw = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );

			// Take first IP when header contains a chain.
			if ( str_contains( $raw, ',' ) ) {
				$raw = trim( explode( ',', $raw )[0] );
			}

			if ( filter_var( $raw, FILTER_VALIDATE_IP ) ) {
				return $raw;
			}
		}

		return '';
	}

	public function is_ip_whitelisted( string $whitelist_raw ): bool {
		if ( '' === $whitelist_raw ) {
			return false;
		}

		$current = $this->get_current_ip();
		if ( '' === $current ) {
			return false;
		}

		foreach ( $this->parse_lines( $whitelist_raw ) as $entry ) {
			if ( $entry === $current ) {
				return true;
			}
			if ( str_contains( $entry, '/' ) && $this->ip_in_cidr( $current, $entry ) ) {
				return true;
			}
		}

		return false;
	}

	public function is_role_allowed( array $allowed_roles ): bool {
		if ( empty( $allowed_roles ) || ! is_user_logged_in() ) {
			return false;
		}

		$user = wp_get_current_user();
		foreach ( $allowed_roles as $role ) {
			if ( in_array( $role, (array) $user->roles, true ) ) {
				return true;
			}
		}

		return false;
	}

	private function ip_in_cidr( string $ip, string $cidr ): bool {
		[ $subnet, $bits ] = explode( '/', $cidr, 2 );
		if ( ! filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
			return false;
		}

		$ip_long     = ip2long( $ip );
		$subnet_long = ip2long( $subnet );
		$mask        = -1 << ( 32 - (int) $bits );

		return ( $ip_long & $mask ) === ( $subnet_long & $mask );
	}

	private function parse_lines( string $raw ): array {
		return array_filter( array_map( 'trim', explode( "\n", $raw ) ) );
	}
}
