<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Store items every kid starts with. Drawings live in the app script; prices live here so they can't be changed in the browser. */
function mmes_buddy_catalog() {
	return array(
		'crown'    => array( 'slot' => 'head', 'price' => 12 ),
		'party'    => array( 'slot' => 'head', 'price' => 6 ),
		'wizard'   => array( 'slot' => 'head', 'price' => 15 ),
		'bow'      => array( 'slot' => 'head', 'price' => 5 ),
		'glasses'  => array( 'slot' => 'face', 'price' => 6 ),
		'shades'   => array( 'slot' => 'face', 'price' => 9 ),
		'scarf'    => array( 'slot' => 'neck', 'price' => 8 ),
		'bowtie'   => array( 'slot' => 'neck', 'price' => 6 ),
		'wand'     => array( 'slot' => 'hand', 'price' => 10 ),
		'book'     => array( 'slot' => 'hand', 'price' => 6 ),
		'balloon'  => array( 'slot' => 'hand', 'price' => 8 ),
		'cape'     => array( 'slot' => 'back', 'price' => 14 ),
		'backpack' => array( 'slot' => 'back', 'price' => 9 ),
	);
}

function mmes_buddy_chars() {
	return array( 'dragon', 'unicorn', 'fairy', 'robot', 'phoenix', 'mermaid', 'alien', 'yeti' );
}

function mmes_buddy_get( $sid ) {
	$b = get_user_meta( $sid, 'mmes_buddy', true );
	return wp_parse_args( is_array( $b ) ? $b : array(), array(
		'char'   => '',
		'name'   => '',
		'color'  => '#8f5bff',
		'owned'  => array(),
		'on'     => array(),
		'custom' => array(),
	) );
}

function mmes_buddy_payload( $sid ) {
	$b = mmes_buddy_get( $sid );
	return array(
		'buddy'      => $b,
		'stars'      => (int) get_user_meta( $sid, 'mmes_stars', true ),
		'catalog'    => mmes_buddy_catalog(),
		'wishesOn'   => mmes_wishes_allowed( $sid ),
		'wishesLeft' => max( 0, 3 - (int) get_transient( mmes_wish_key( $sid ) ) ),
	);
}

function mmes_wishes_allowed( $sid ) {
	if ( ! get_option( 'mmes_wishes_on', 1 ) || ! mmes_ai_available() ) {
		return false;
	}
	return '0' !== (string) get_user_meta( $sid, 'mmes_wishes', true );
}

function mmes_wish_key( $sid ) {
	return 'mmes_wish_' . $sid . '_' . current_time( 'Ymd' );
}

add_action( 'rest_api_init', function () {
	$ns   = 'mmes/v1';
	$perm = function () {
		return mmes_is_parent() || mmes_is_student();
	};
	register_rest_route( $ns, '/buddy', array(
		array( 'methods' => 'GET', 'permission_callback' => $perm, 'callback' => 'mmes_rest_buddy_get' ),
		array( 'methods' => 'POST', 'permission_callback' => $perm, 'callback' => 'mmes_rest_buddy_save' ),
	) );
	register_rest_route( $ns, '/buddy/buy', array( 'methods' => 'POST', 'permission_callback' => $perm, 'callback' => 'mmes_rest_buddy_buy' ) );
	register_rest_route( $ns, '/buddy/wish', array( 'methods' => 'POST', 'permission_callback' => $perm, 'callback' => 'mmes_rest_buddy_wish' ) );
} );

function mmes_rest_buddy_get( WP_REST_Request $r ) {
	$sid = mmes_req_student( $r );
	return $sid ? mmes_buddy_payload( $sid ) : mmes_err( 'Not your student.', 403 );
}

/** Pick the character, its name and color, and what it is wearing. */
function mmes_rest_buddy_save( WP_REST_Request $r ) {
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$b = mmes_buddy_get( $sid );
	if ( null !== $r->get_param( 'char' ) && in_array( $r->get_param( 'char' ), mmes_buddy_chars(), true ) ) {
		$b['char'] = $r->get_param( 'char' );
	}
	if ( null !== $r->get_param( 'name' ) ) {
		$b['name'] = mb_substr( sanitize_text_field( $r->get_param( 'name' ) ), 0, 20 );
	}
	if ( null !== $r->get_param( 'color' ) && preg_match( '/^#[0-9a-fA-F]{6}$/', $r->get_param( 'color' ) ) ) {
		$b['color'] = $r->get_param( 'color' );
	}
	if ( is_array( $r->get_param( 'on' ) ) ) {
		$on = array();
		foreach ( $r->get_param( 'on' ) as $slot => $item ) {
			$slot = sanitize_key( $slot );
			$item = sanitize_key( $item );
			if ( $item && in_array( $item, $b['owned'], true ) ) {
				$on[ $slot ] = $item;
			}
		}
		$b['on'] = $on;
	}
	update_user_meta( $sid, 'mmes_buddy', $b );
	return mmes_buddy_payload( $sid );
}

function mmes_rest_buddy_buy( WP_REST_Request $r ) {
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	$b    = mmes_buddy_get( $sid );
	$item = sanitize_key( $r->get_param( 'item' ) );
	$cat  = mmes_buddy_catalog();
	foreach ( $b['custom'] as $c ) {
		$cat[ $c['id'] ] = array( 'slot' => $c['slot'], 'price' => (int) $c['price'] );
	}
	if ( ! isset( $cat[ $item ] ) ) {
		return mmes_err( 'That item is not in the store.' );
	}
	if ( in_array( $item, $b['owned'], true ) ) {
		return mmes_buddy_payload( $sid );
	}
	$stars = (int) get_user_meta( $sid, 'mmes_stars', true );
	if ( $stars < $cat[ $item ]['price'] ) {
		return mmes_err( 'You need more stars for that one. Keep going!' );
	}
	update_user_meta( $sid, 'mmes_stars', $stars - $cat[ $item ]['price'] );
	$b['owned'][]                     = $item;
	$b['on'][ $cat[ $item ]['slot'] ] = $item;
	update_user_meta( $sid, 'mmes_buddy', $b );
	return mmes_buddy_payload( $sid );
}

/** A kid wishes for a new item. The AI checks it is kid safe, then draws it as simple shapes. */
function mmes_rest_buddy_wish( WP_REST_Request $r ) {
	$sid = mmes_req_student( $r );
	if ( ! $sid ) {
		return mmes_err( 'Not your student.', 403 );
	}
	if ( ! mmes_wishes_allowed( $sid ) ) {
		return mmes_err( 'Wishes are off right now.' );
	}
	$key  = mmes_wish_key( $sid );
	$used = (int) get_transient( $key );
	if ( $used >= 3 ) {
		return mmes_err( 'That is all the wishes for today. Come back tomorrow!' );
	}
	$wish = mb_substr( sanitize_text_field( (string) $r->get_param( 'wish' ) ), 0, 60 );
	if ( mb_strlen( $wish ) < 3 ) {
		return mmes_err( 'Tell me what to make.' );
	}
	$b = mmes_buddy_get( $sid );
	if ( count( $b['custom'] ) >= 40 ) {
		return mmes_err( 'Your wish shelf is full.' );
	}

	$system = "You make accessories for a child's cartoon buddy in a learning app for kids ages 6 to 11. "
		. "First decide if the wish is ok: it must be a wearable or holdable item, cute and kid friendly. Say no to weapons (swords and wands are ok as toys, no guns or knives), anything scary, gross, violent, romantic, branded, a real person, or any words or letters. "
		. "If ok, draw it as a simple flat cartoon SVG inside a 100 by 100 box, centered, using only path, circle, ellipse, rect, polygon, polyline and line elements with fill, stroke and stroke-width. Use 3 to 15 shapes, bold black outlines (stroke #1d2340, stroke-width 3), bright colors. "
		. "Pick the slot it belongs in: head (hats, crowns, bows), face (glasses, masks), neck (scarves, necklaces), hand (things held, bags, purses, toys), back (capes, wings, backpacks). "
		. "Reply with JSON only: {\"ok\":true,\"name\":\"Purple Purse\",\"slot\":\"hand\",\"price\":8,\"svg\":\"<g>...</g>\"} with price 5 to 15 stars, "
		. "or {\"ok\":false,\"say\":\"a short kind sentence for the child suggesting something else\"}.";
	$out = mmes_ai_call( $system, 'Wish: ' . $wish, 1500 );
	if ( is_wp_error( $out ) ) {
		return mmes_err( 'The wish maker is resting. Try again later.' );
	}
	set_transient( $key, $used + 1, DAY_IN_SECONDS );
	$j = mmes_ai_json( $out );
	if ( ! $j ) {
		return mmes_err( 'The wish got lost. Try a different wish.' );
	}
	if ( empty( $j['ok'] ) ) {
		return array( 'ok' => false, 'say' => sanitize_text_field( $j['say'] ?? 'Let\'s wish for something else.' ), 'left' => 2 - $used );
	}
	$svg  = mmes_clean_svg( (string) ( $j['svg'] ?? '' ) );
	$slot = in_array( $j['slot'] ?? '', array( 'head', 'face', 'neck', 'hand', 'back' ), true ) ? $j['slot'] : 'hand';
	if ( '' === $svg ) {
		return mmes_err( 'The drawing did not work. Try a different wish.' );
	}
	$item = array(
		'id'    => 'w' . strtolower( wp_generate_password( 8, false ) ),
		'name'  => mb_substr( sanitize_text_field( $j['name'] ?? $wish ), 0, 30 ),
		'slot'  => $slot,
		'price' => max( 5, min( 15, (int) ( $j['price'] ?? 8 ) ) ),
		'svg'   => $svg,
		'wish'  => $wish,
	);
	$b['custom'][] = $item;
	update_user_meta( $sid, 'mmes_buddy', $b );
	$p         = mmes_buddy_payload( $sid );
	$p['ok']   = true;
	$p['item'] = $item;
	return $p;
}

/** Keep only plain shapes and safe attributes from an AI drawing. */
function mmes_clean_svg( $svg ) {
	if ( ! class_exists( 'DOMDocument' ) || strlen( $svg ) > 20000 ) {
		return '';
	}
	$allowed_el   = array( 'g', 'path', 'circle', 'ellipse', 'rect', 'polygon', 'polyline', 'line' );
	$allowed_attr = array( 'd', 'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'width', 'height', 'points', 'x1', 'y1', 'x2', 'y2', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'opacity', 'fill-opacity', 'transform' );
	$doc          = new DOMDocument();
	$prev         = libxml_use_internal_errors( true );
	$ok           = $doc->loadXML( '<svg xmlns="http://www.w3.org/2000/svg">' . $svg . '</svg>', LIBXML_NONET );
	libxml_use_internal_errors( $prev );
	if ( ! $ok ) {
		return '';
	}
	$walk = function ( $node ) use ( &$walk, $allowed_el, $allowed_attr ) {
		$out = '';
		foreach ( $node->childNodes as $ch ) {
			if ( XML_ELEMENT_NODE !== $ch->nodeType ) {
				continue;
			}
			$tag = strtolower( $ch->localName );
			if ( ! in_array( $tag, $allowed_el, true ) ) {
				continue;
			}
			$attrs = '';
			foreach ( $ch->attributes as $a ) {
				$n = strtolower( $a->name );
				$v = $a->value;
				if ( ! in_array( $n, $allowed_attr, true ) ) {
					continue;
				}
				if ( in_array( $n, array( 'fill', 'stroke' ), true ) && ! preg_match( '/^(#[0-9a-fA-F]{3,8}|none|[a-zA-Z]{3,20})$/', $v ) ) {
					continue;
				}
				if ( 'transform' === $n && ! preg_match( '/^[\sa-zA-Z0-9\.,\-\(\)]+$/', $v ) ) {
					continue;
				}
				if ( preg_match( '/url|script|expression|javascript/i', $v ) ) {
					continue;
				}
				$attrs .= ' ' . $n . '="' . esc_attr( $v ) . '"';
			}
			$out .= '<' . $tag . $attrs . '>' . ( 'g' === $tag ? $walk( $ch ) : '' ) . '</' . $tag . '>';
		}
		return $out;
	};
	$clean = $walk( $doc->documentElement );
	return '' === $clean ? '' : '<g>' . $clean . '</g>';
}
