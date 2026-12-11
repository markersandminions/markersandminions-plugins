<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Who can use Daily Quest: shop managers, pilot emails, and anyone with an
 * active subscription to (or a purchase of) one of Daily Quest products.
 */
class MMWL_Access {

	public static function has_access( $user_id = 0 ) {
		$user_id = $user_id ? $user_id : get_current_user_id();
		if ( ! $user_id ) {
			return false;
		}
		$ok = self::check( $user_id );
		return (bool) apply_filters( 'mmwl_has_access', $ok, $user_id );
	}

	/** The homeschool portfolio is a paid add-on with its own product IDs. */
	public static function has_portfolio( $user_id = 0 ) {
		$user_id = $user_id ? $user_id : get_current_user_id();
		if ( ! $user_id ) {
			return false;
		}
		$ok = self::check( $user_id, 'portfolio_product_ids' );
		return (bool) apply_filters( 'mmwl_has_portfolio', $ok, $user_id );
	}

	private static function check( $user_id, $key = 'product_ids' ) {
		if ( user_can( $user_id, 'manage_woocommerce' ) ) {
			return true;
		}
		$user = get_userdata( $user_id );
		if ( $user && in_array( strtolower( $user->user_email ), MMWL_Settings::email_list( 'pilot_emails' ), true ) ) {
			return true;
		}
		foreach ( MMWL_Settings::id_list( $key ) as $pid ) {
			if ( function_exists( 'wcs_user_has_subscription' ) ) {
				$product = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
				$is_sub  = $product && class_exists( 'WC_Subscriptions_Product' ) && WC_Subscriptions_Product::is_subscription( $product );
				if ( $is_sub ) {
					if ( wcs_user_has_subscription( $user_id, $pid, array( 'active', 'pending-cancel' ) ) ) {
						return true;
					}
					continue;
				}
			}
			if ( function_exists( 'wc_customer_bought_product' ) && $user && wc_customer_bought_product( $user->user_email, $user_id, $pid ) ) {
				return true;
			}
		}
		return false;
	}

	public static function has_consent( $user_id ) {
		$c = get_user_meta( $user_id, 'mmwl_consent', true );
		return is_array( $c ) && ! empty( $c['time'] );
	}

	public static function has_pin( $user_id ) {
		return (bool) get_user_meta( $user_id, 'mmwl_pin', true );
	}

	public static function check_pin( $user_id, $pin ) {
		$hash = get_user_meta( $user_id, 'mmwl_pin', true );
		if ( ! $hash ) {
			return true;
		}
		return wp_check_password( (string) $pin, $hash );
	}
}
