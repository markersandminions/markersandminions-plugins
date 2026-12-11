<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All Daily Quest settings live in one option, mmwl_settings.
 */
class MMWL_Settings {

	const OPTION = 'mmwl_settings';

	public static function defaults() {
		return array(
			'api_key'         => '',
			'pexels_key'      => '',
			'model_main'      => 'claude-sonnet-5-5',
			'model_quick'     => 'claude-haiku-5-5',
			'price_main_in'   => 3,
			'price_main_out'  => 15,
			'price_quick_in'  => 1,
			'price_quick_out' => 5,
			'product_ids'     => '',
			'pilot_emails'    => '',
			'sales_url'       => '',
			'portfolio_product_ids' => '',
			'portfolio_sales_url'   => '',
			'daily_calls'     => 120,
			'max_children'    => 4,
			'retention_days'  => 365,
			'slug'            => 'daily-quest',
		);
	}

	public static function all() {
		$saved = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return array_merge( self::defaults(), $saved );
	}

	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	public static function update( $values ) {
		$current = self::all();
		foreach ( $values as $k => $v ) {
			if ( array_key_exists( $k, $current ) ) {
				$current[ $k ] = $v;
			}
		}
		update_option( self::OPTION, $current, false );
	}

	public static function id_list( $key ) {
		$raw = (string) self::get( $key );
		return array_values( array_filter( array_map( 'absint', preg_split( '/[\s,]+/', $raw ) ) ) );
	}

	public static function email_list( $key ) {
		$raw = (string) self::get( $key );
		$out = array();
		foreach ( preg_split( '/[\s,]+/', strtolower( $raw ) ) as $e ) {
			$e = sanitize_email( $e );
			if ( $e ) {
				$out[] = $e;
			}
		}
		return $out;
	}
}
