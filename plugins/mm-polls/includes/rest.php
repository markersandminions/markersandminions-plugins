<?php
/**
 * Read-only results for Claude (or any admin): needs an admin login.
 *   GET /wp-json/mmpoll/v1/results          every poll: counts per answer, total voters, comments
 *   GET /wp-json/mmpoll/v1/results/<slug>   one poll
 * Other plugins (such as a Claude connector) can call mmpoll_results_all() directly.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmpoll_results_all() {
	$out = array();
	foreach ( mmpoll_all() as $p ) {
		$out[] = mmpoll_results( $p );
	}
	return $out;
}

add_action( 'rest_api_init', function () {
	$perm = function () {
		return current_user_can( 'manage_options' );
	};
	register_rest_route( 'mmpoll/v1', '/results', array(
		'methods'             => 'GET',
		'permission_callback' => $perm,
		'callback'            => function () {
			return rest_ensure_response( array( 'polls' => mmpoll_results_all() ) );
		},
	) );
	register_rest_route( 'mmpoll/v1', '/results/(?P<slug>[a-z0-9-]+)', array(
		'methods'             => 'GET',
		'permission_callback' => $perm,
		'callback'            => function ( $req ) {
			$p = mmpoll_by_slug( $req['slug'] );
			if ( ! $p ) {
				return new WP_Error( 'mmpoll_none', 'No poll with that slug.', array( 'status' => 404 ) );
			}
			return rest_ensure_response( mmpoll_results( $p ) );
		},
	) );
} );
