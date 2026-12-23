<?php
/**
 * Pop-up version of a poll, shown on pages and blog posts about the poll's topic.
 *
 * The pop-up markup has no per-visitor data in it, so it is safe inside SiteGround's page cache.
 * When the pop-up is about to open, its script asks admin-ajax for this visitor's form token,
 * and the vote is sent to admin-ajax with the same checks as the poll page (mmpoll_try_vote).
 *
 * Shows to visitors who haven't answered (from email or a pop-up) and haven't closed it in the last 14 days.
 * Admins can preview it on any page with ?mmpoll_preview=1, even while the pop-up is switched off.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmpoll_popup_words( $poll ) {
	$raw = isset( $poll['popup_words'] ) ? (string) $poll['popup_words'] : '';
	return array_values( array_filter( array_map( function ( $w ) {
		return strtolower( trim( str_replace( '-', ' ', $w ) ) );
	}, explode( ',', $raw ) ) ) );
}

function mmpoll_popup_extra_paths( $poll ) {
	$out = array();
	foreach ( preg_split( '/\R/', (string) ( $poll['popup_extra'] ?? '' ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$path = wp_parse_url( $line, PHP_URL_PATH );
		if ( $path ) {
			$out[] = '/' . trim( $path, '/' ) . '/';
		}
	}
	return $out;
}

/** Does this post's title or address mention one of the poll's words? */
function mmpoll_popup_post_matches( $poll, $post ) {
	$hay = strtolower( wp_strip_all_tags( get_the_title( $post ) ) . ' ' . str_replace( '-', ' ', $post->post_name ) );
	foreach ( mmpoll_popup_words( $poll ) as $w ) {
		if ( '' !== $w && false !== strpos( $hay, $w ) ) {
			return true;
		}
	}
	return false;
}

function mmpoll_popup_cats( $poll ) {
	return array_values( array_filter( array_map( 'intval', (array) ( $poll['popup_cats'] ?? array() ) ) ) );
}

/**
 * How closely a poll fits this page, so the most specific poll wins when several match.
 * Its own address 300, a title or address word 200, a blog category 100 to 199 (a smaller category scores higher). 0 = no match.
 */
function mmpoll_popup_score( $poll, $post, $path ) {
	if ( in_array( $path, mmpoll_popup_extra_paths( $poll ), true ) ) {
		return 300;
	}
	if ( $post && mmpoll_popup_post_matches( $poll, $post ) ) {
		return 200;
	}
	$cats = mmpoll_popup_cats( $poll );
	if ( $post && $cats && 'post' === $post->post_type ) {
		$best = 0;
		foreach ( wp_get_post_categories( $post->ID ) as $cid ) {
			if ( in_array( (int) $cid, $cats, true ) ) {
				$term = get_term( (int) $cid, 'category' );
				$n    = ( $term && ! is_wp_error( $term ) ) ? (int) $term->count : 99;
				$best = max( $best, 100 + ( 99 - min( 99, $n ) ) );
			}
		}
		return $best;
	}
	return 0;
}

/** Published posts and pages the pop-up shows on (for the admin list). */
function mmpoll_popup_pages( $poll ) {
	$out = array();
	if ( mmpoll_popup_words( $poll ) ) {
		$q = get_posts( array(
			'post_type'      => array( 'post', 'page' ),
			'post_status'    => 'publish',
			'posts_per_page' => 1000,
			'no_found_rows'  => true,
		) );
		foreach ( $q as $p ) {
			if ( mmpoll_popup_post_matches( $poll, $p ) ) {
				$out[] = array( 'title' => get_the_title( $p ), 'url' => get_permalink( $p ) );
			}
		}
	}
	$seen = wp_list_pluck( $out, 'url' );
	if ( mmpoll_popup_cats( $poll ) ) {
		foreach ( get_posts( array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 1000,
			'no_found_rows'  => true,
			'category__in'   => mmpoll_popup_cats( $poll ),
		) ) as $p ) {
			$u = get_permalink( $p );
			if ( ! in_array( $u, $seen, true ) ) {
				$out[]  = array( 'title' => get_the_title( $p ), 'url' => $u );
				$seen[] = $u;
			}
		}
	}
	foreach ( mmpoll_popup_extra_paths( $poll ) as $path ) {
		$out[] = array( 'title' => $path, 'url' => home_url( $path ) );
	}
	return $out;
}

/** The poll whose pop-up belongs on this page, or null. */
function mmpoll_popup_for_request() {
	static $found = false;
	if ( false !== $found ) {
		return $found;
	}
	$found = null;
	if ( is_admin() || wp_doing_ajax() || '' !== (string) get_query_var( 'mmpoll' ) || is_feed() ) {
		return $found;
	}
	if ( function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return $found;
	}
	$preview = ! empty( $_GET['mmpoll_preview'] ) && current_user_can( 'manage_options' ); // phpcs:ignore
	$path    = '/' . trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ) . '/'; // phpcs:ignore
	$post    = is_singular( array( 'post', 'page' ) ) ? get_queried_object() : null;
	$want = $preview ? sanitize_key( $_GET['mmpoll_preview'] ) : ''; // phpcs:ignore
	$best = 0;
	foreach ( mmpoll_all() as $poll ) {
		if ( empty( $poll['open'] ) ) {
			continue;
		}
		// Admin preview: ?mmpoll_preview=1 shows the best match (pop-up on or off), ?mmpoll_preview=<poll id> forces that poll.
		if ( $preview && $want === $poll['id'] ) {
			$found = $poll;
			return $found;
		}
		if ( empty( $poll['popup'] ) && ! $preview ) {
			continue;
		}
		$score = mmpoll_popup_score( $poll, $post, $path );
		if ( $score > $best ) {
			$best  = $score;
			$found = $poll;
		}
	}
	if ( ! $found && $preview && '1' === $want ) {
		foreach ( mmpoll_all() as $poll ) {
			if ( ! empty( $poll['open'] ) ) {
				$found = $poll;
				break;
			}
		}
	}
	return $found;
}

add_action( 'wp_footer', function () {
	$poll = mmpoll_popup_for_request();
	if ( ! $poll ) {
		return;
	}
	$label = ! empty( $poll['comment_label'] ) ? $poll['comment_label'] : 'Want to tell me more? (optional)';
	// Styles and script are printed into the page (not as files) because the site's speed plugin re-serves
	// files at an address with no version number, so browsers would keep an old copy after an update.
	$cfg = array(
		'ajax'    => admin_url( 'admin-ajax.php' ),
		'poll'    => $poll['id'],
		'delay'   => max( 0, (int) ( $poll['popup_delay'] ?? 15 ) ),
		'when'    => 'leave' === ( $poll['popup_when'] ?? '' ) ? 'leave' : 'time',
		'preview' => ( ! empty( $_GET['mmpoll_preview'] ) && current_user_can( 'manage_options' ) ) ? 1 : 0, // phpcs:ignore
	);
	echo '<style id="mmpoll-popup-css">' . file_get_contents( MMPOLL_DIR . 'assets/popup.css' ) . '</style>'; // phpcs:ignore
	?>
	<div class="mmpp" id="mmpp" hidden>
	 <div class="mmpp-back" data-mmpp-close></div>
	 <div class="mmpp-box" role="dialog" aria-modal="true" aria-labelledby="mmpp-q">
	  <button type="button" class="mmpp-x" data-mmpp-close aria-label="Close">&times;</button>
	  <form class="mmpp-form" novalidate>
	   <p class="mmpp-eye">Quick question</p>
	   <h2 class="mmpp-q" id="mmpp-q"><?php echo esc_html( $poll['question'] ); ?></h2>
	   <div class="mmpp-opts" role="radiogroup" aria-labelledby="mmpp-q">
	    <?php foreach ( $poll['answers'] as $a ) : ?>
	     <label class="mmpp-opt"><input type="radio" name="answer" value="<?php echo esc_attr( $a['code'] ); ?>"><span class="mmpp-dot" aria-hidden="true"></span><span><?php echo esc_html( $a['label'] ); ?></span></label>
	    <?php endforeach; ?>
	   </div>
	   <?php if ( ! empty( $poll['comment_box'] ) ) : ?>
	    <label class="mmpp-more"><span><?php echo esc_html( $label ); ?></span><textarea name="comment" rows="2" maxlength="2000"></textarea></label>
	   <?php endif; ?>
	   <div class="mmpp-hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
	   <p class="mmpp-err" role="alert" hidden></p>
	   <button type="submit" class="mmpp-btn">Send my answer</button>
	  </form>
	  <div class="mmpp-thanks" hidden><span class="mmpp-check" aria-hidden="true">&#10003;</span><p><?php echo esc_html( $poll['thanks'] ); ?></p></div>
	 </div>
	</div>
	<script id="mmpoll-popup-js">window.mmpollPopup=<?php echo wp_json_encode( $cfg ); ?>;<?php echo file_get_contents( MMPOLL_DIR . 'assets/popup.js' ); // phpcs:ignore ?></script>
	<?php
}, 5 );

/** Fresh form token for this visitor. GET only hands out a token; it never saves anything. */
function mmpoll_ajax_token() {
	nocache_headers();
	$poll = mmpoll_get( sanitize_key( $_GET['poll'] ?? '' ) ); // phpcs:ignore
	if ( ! $poll || empty( $poll['open'] ) ) {
		wp_send_json_error( array( 'msg' => 'closed' ) );
	}
	$vid = mmpoll_visitor_id();
	$ts  = time();
	wp_send_json_success( array( 'vid' => $vid, 'ts' => $ts, 't' => mmpoll_token( $poll['id'], $vid, $ts ) ) );
}
add_action( 'wp_ajax_mmpoll_token', 'mmpoll_ajax_token' );
add_action( 'wp_ajax_nopriv_mmpoll_token', 'mmpoll_ajax_token' );

function mmpoll_ajax_vote() {
	nocache_headers();
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) { // phpcs:ignore
		wp_send_json_error( array( 'msg' => 'Please press Send my answer.' ) );
	}
	$in   = wp_unslash( $_POST ); // phpcs:ignore -- checked with the signed token in mmpoll_try_vote().
	$poll = mmpoll_get( sanitize_key( $in['poll'] ?? '' ) );
	if ( ! $poll ) {
		wp_send_json_error( array( 'msg' => 'This poll is closed, thank you!' ) );
	}
	$page = '/' . trim( (string) wp_parse_url( esc_url_raw( (string) ( $in['page'] ?? '' ) ), PHP_URL_PATH ), '/' ) . '/';
	$res  = mmpoll_try_vote( $poll, $in, 'popup', $page );
	if ( 'ok' === $res ) {
		wp_send_json_success();
	}
	$msgs = mmpoll_error_messages();
	wp_send_json_error( array( 'msg' => 'closed' === $res ? 'This poll is closed, thank you!' : ( $msgs[ $res ] ?? 'Please try again.' ) ) );
}
add_action( 'wp_ajax_mmpoll_vote', 'mmpoll_ajax_vote' );
add_action( 'wp_ajax_nopriv_mmpoll_vote', 'mmpoll_ajax_vote' );
