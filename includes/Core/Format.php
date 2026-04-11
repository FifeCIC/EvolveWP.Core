<?php
/**
 * Shared formatting utilities.
 *
 * ROLE: utility
 *
 * Single responsibility: Format currency, numbers, and dates consistently
 * across the ecosystem using the site's configured preferences.
 *
 * DEPENDS ON:
 *   - EvolveWP\Core\Core\Settings (reads formatting preferences)
 *   - WordPress functions: wp_date, get_option
 *
 * CONSUMED BY:
 *   - Any plugin that displays money, numbers, or dates.
 *
 * @package  EvolveWP\Core\Core
 * @since    1.0.0
 */

namespace EvolveWP\Core\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Formatting utilities for the EvolveWP ecosystem.
 *
 * @since 1.0.0
 */
class Format {

	/**
	 * Format a monetary amount with currency symbol and separators.
	 *
	 * Uses Settings Manager for currency preferences. Falls back to GBP defaults.
	 *
	 * @since 1.0.0
	 *
	 * @param float  $amount   The amount to format.
	 * @param string $currency Optional. Currency code override (e.g. 'EUR').
	 *
	 * @return string Formatted currency string (e.g. '£1,234.56').
	 */
	public static function currency( float $amount, string $currency = '' ): string {
		$currency  = $currency ?: Settings::get( 'evolvewp-core', 'currency' ) ?: 'GBP';
		$position  = Settings::get( 'evolvewp-core', 'currency_position' ) ?: 'before';
		$thousand  = Settings::get( 'evolvewp-core', 'thousand_separator' ) ?: ',';
		$decimal   = Settings::get( 'evolvewp-core', 'decimal_separator' ) ?: '.';
		$symbol    = self::currency_symbol( $currency );
		$formatted = number_format( abs( $amount ), 2, $decimal, $thousand );

		// Negative amounts shown with minus before symbol.
		$prefix = $amount < 0 ? '-' : '';

		if ( 'before' === $position ) {
			return $prefix . $symbol . $formatted;
		}

		return $prefix . $formatted . $symbol;
	}

	/**
	 * Format a number with thousand and decimal separators.
	 *
	 * @since 1.0.0
	 *
	 * @param float $number   The number to format.
	 * @param int   $decimals Number of decimal places. Default 2.
	 *
	 * @return string Formatted number string.
	 */
	public static function number( float $number, int $decimals = 2 ): string {
		$thousand = Settings::get( 'evolvewp-core', 'thousand_separator' ) ?: ',';
		$decimal  = Settings::get( 'evolvewp-core', 'decimal_separator' ) ?: '.';

		return number_format( $number, $decimals, $decimal, $thousand );
	}

	/**
	 * Format a datetime string for display in the site's timezone.
	 *
	 * @since 1.0.0
	 *
	 * @param string $datetime MySQL datetime string (UTC).
	 *
	 * @return string Formatted date string using the site's date format.
	 */
	public static function date( string $datetime ): string {
		if ( empty( $datetime ) ) {
			return '';
		}

		return wp_date( get_option( 'date_format' ), strtotime( $datetime ) );
	}

	/**
	 * Format a datetime string with both date and time.
	 *
	 * @since 1.0.0
	 *
	 * @param string $datetime MySQL datetime string (UTC).
	 *
	 * @return string Formatted date and time string.
	 */
	public static function datetime( string $datetime ): string {
		if ( empty( $datetime ) ) {
			return '';
		}

		$format = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );

		return wp_date( $format, strtotime( $datetime ) );
	}

	/**
	 * Get the currency symbol for a currency code.
	 *
	 * @since 1.0.0
	 *
	 * @param string $code ISO 4217 currency code.
	 *
	 * @return string Currency symbol.
	 */
	private static function currency_symbol( string $code ): string {
		$symbols = array(
			'GBP' => '£',
			'USD' => '$',
			'EUR' => '€',
			'CAD' => 'CA$',
			'AUD' => 'A$',
			'JPY' => '¥',
			'CHF' => 'CHF',
			'SEK' => 'kr',
			'NOK' => 'kr',
			'DKK' => 'kr',
			'NZD' => 'NZ$',
			'ZAR' => 'R',
			'INR' => '₹',
			'BRL' => 'R$',
			'PLN' => 'zł',
			'CZK' => 'Kč',
			'HUF' => 'Ft',
		);

		return $symbols[ strtoupper( $code ) ] ?? $code;
	}
}
