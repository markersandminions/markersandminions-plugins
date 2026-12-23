<?php
/**
 * Admin: Polls menu. List, add/edit, results with Kit links, CSV, clear test votes.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MMPOLL_CAP = 'manage_options';

add_action( 'admin_menu', function () {
	add_menu_page( 'Polls', 'Polls', MMPOLL_CAP, 'mmpoll', 'mmpoll_admin_page', 'dashicons-chart-bar', 58 );
} );

function mmpoll_admin_url( $args = array() ) {
	return add_query_arg( $args, admin_url( 'admin.php?page=mmpoll' ) );
}

function mmpoll_blank() {
	return array(
		'id'            => '',
		'name'          => '',
		'slug'          => '',
		'question'      => '',
		'answers'       => array(),
		'comment_box'   => 1,
		'comment_label' => 'Want to tell me more? (optional)',
		'thanks'        => 'Thank you, that helps so much!',
		'open'          => 0,
		'popup'         => 0,
		'popup_words'   => '',
		'popup_cats'    => array(),
		'popup_extra'   => '',
		'popup_delay'   => 15,
		'popup_when'    => 'time',
		'created'       => '',
	);
}

function mmpoll_admin_page() {
	if ( ! current_user_can( MMPOLL_CAP ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$view = sanitize_key( $_GET['view'] ?? '' );
	$id   = sanitize_key( $_GET['id'] ?? '' );
	$msg  = sanitize_key( $_GET['msg'] ?? '' );
	// phpcs:enable
	echo '<div class="wrap mmpoll-admin">';
	mmpoll_admin_css();
	$notes = array(
		'saved'   => 'Poll saved.',
		'cleared' => 'All votes for this poll were cleared.',
	);
	if ( isset( $notes[ $msg ] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $notes[ $msg ] ) . '</p></div>';
	}
	$err = get_transient( 'mmpoll_err_' . get_current_user_id() );
	if ( $err ) {
		delete_transient( 'mmpoll_err_' . get_current_user_id() );
		echo '<div class="notice notice-error"><p>' . esc_html( $err ) . '</p></div>';
	}
	if ( 'edit' === $view ) {
		$poll = $id ? mmpoll_get( $id ) : null;
		$back = get_transient( 'mmpoll_draft_' . get_current_user_id() );
		if ( $back ) {
			delete_transient( 'mmpoll_draft_' . get_current_user_id() );
			$poll = $back;
		}
		mmpoll_admin_edit( $poll ? array_merge( mmpoll_blank(), $poll ) : mmpoll_blank() );
	} elseif ( 'results' === $view && $id && mmpoll_get( $id ) ) {
		mmpoll_admin_results( mmpoll_get( $id ) );
	} else {
		mmpoll_admin_list();
	}
	echo '</div>';
}

function mmpoll_admin_list() {
	$polls = mmpoll_all();
	echo '<h1 class="wp-heading-inline">Polls</h1> <a class="page-title-action" href="' . esc_url( mmpoll_admin_url( array( 'view' => 'edit' ) ) ) . '">Add poll</a><hr class="wp-header-end">';
	echo '<p>A vote only counts when someone presses <strong>Send my answer</strong> on the poll page, so school email link scanners never count.</p>';
	if ( ! $polls ) {
		echo '<p>No polls yet.</p>';
		return;
	}
	echo '<table class="widefat striped"><thead><tr><th>Name</th><th>Address</th><th>Status</th><th>Voters</th><th></th></tr></thead><tbody>';
	foreach ( $polls as $p ) {
		echo '<tr><td><strong><a href="' . esc_url( mmpoll_admin_url( array( 'view' => 'results', 'id' => $p['id'] ) ) ) . '">' . esc_html( $p['name'] ) . '</a></strong></td>';
		echo '<td><a href="' . esc_url( mmpoll_url( $p ) ) . '" target="_blank">/poll/' . esc_html( $p['slug'] ) . '/</a></td>';
		echo '<td>' . ( ! empty( $p['open'] ) ? '<span class="mmpoll-open">Open</span>' : '<span class="mmpoll-shut">Closed</span>' ) . '</td>';
		echo '<td>' . (int) mmpoll_voter_count( $p['id'] ) . '</td>';
		echo '<td><a class="button" href="' . esc_url( mmpoll_admin_url( array( 'view' => 'results', 'id' => $p['id'] ) ) ) . '">Results and links</a> <a class="button" href="' . esc_url( mmpoll_admin_url( array( 'view' => 'edit', 'id' => $p['id'] ) ) ) . '">Edit</a></td></tr>';
	}
	echo '</tbody></table>';
}

function mmpoll_admin_edit( $p ) {
	$is_new = '' === $p['id'];
	echo '<h1>' . ( $is_new ? 'Add poll' : 'Edit poll' ) . '</h1>';
	echo '<p><a href="' . esc_url( mmpoll_admin_url() ) . '">&larr; All polls</a></p>';
	if ( ! $is_new && mmpoll_voter_count( $p['id'] ) ) {
		echo '<div class="notice notice-warning inline"><p>This poll already has votes. Changing an answer&#8217;s label is fine, but changing its short code splits its votes off from the new code.</p></div>';
	}
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="mmpoll-edit">
		<input type="hidden" name="action" value="mmpoll_save">
		<input type="hidden" name="id" value="<?php echo esc_attr( $p['id'] ); ?>">
		<?php wp_nonce_field( 'mmpoll_save' ); ?>
		<table class="form-table">
			<tr><th><label for="mmp-name">Name</label></th><td><input id="mmp-name" name="name" class="regular-text" value="<?php echo esc_attr( $p['name'] ); ?>" required><p class="description">Only you see this.</p></td></tr>
			<tr><th><label for="mmp-slug">Slug</label></th><td><code><?php echo esc_html( home_url( '/poll/' ) ); ?></code><input id="mmp-slug" name="slug" value="<?php echo esc_attr( $p['slug'] ); ?>" required pattern="[a-z0-9-]+"><code>/</code><p class="description">Lowercase letters, numbers and hyphens.</p></td></tr>
			<tr><th><label for="mmp-q">Question</label></th><td><input id="mmp-q" name="question" class="large-text" value="<?php echo esc_attr( $p['question'] ); ?>" required></td></tr>
			<tr><th>Answers</th><td>
				<p class="description">Up to 8. The short code goes in the link (for example what-to-teach). Leave it blank and it is made from the answer.</p>
				<table class="mmpoll-ans"><thead><tr><th>#</th><th>Answer</th><th>Short code</th></tr></thead><tbody>
				<?php
				for ( $i = 0; $i < 8; $i++ ) {
					$a = $p['answers'][ $i ] ?? array( 'label' => '', 'code' => '' );
					echo '<tr><td>' . ( $i + 1 ) . '</td><td><input name="ans_label[]" class="large-text" value="' . esc_attr( $a['label'] ) . '"></td><td><input name="ans_code[]" value="' . esc_attr( $a['code'] ) . '" pattern="[a-z0-9-]*"></td></tr>';
				}
				?>
				</tbody></table>
			</td></tr>
			<tr><th>Tell me more box</th><td>
				<label><input type="checkbox" name="comment_box" value="1" <?php checked( ! empty( $p['comment_box'] ) ); ?>> Show the box</label><br>
				<input name="comment_label" class="large-text" value="<?php echo esc_attr( $p['comment_label'] ); ?>" placeholder="Want to tell me more? (optional)">
			</td></tr>
			<tr><th><label for="mmp-thanks">Thank-you message</label></th><td><textarea id="mmp-thanks" name="thanks" class="large-text" rows="3"><?php echo esc_textarea( $p['thanks'] ); ?></textarea></td></tr>
			<tr><th>Pop-up on the website</th><td>
				<label><input type="checkbox" name="popup" value="1" <?php checked( ! empty( $p['popup'] ) ); ?>> Also show this poll as a pop-up</label>
				<p style="margin:10px 0 4px">Show it on posts and pages whose title or address includes any of these words (separate with commas):</p>
				<input name="popup_words" class="large-text" value="<?php echo esc_attr( $p['popup_words'] ); ?>" placeholder="small group">
				<p style="margin:10px 0 4px">Also show it on every blog post in these categories:</p>
				<div style="columns:3;max-width:760px">
				<?php
				foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) {
					if ( 'uncategorized' === $cat->slug ) {
						continue;
					}
					echo '<label style="display:block"><input type="checkbox" name="popup_cats[]" value="' . (int) $cat->term_id . '" ' . checked( in_array( (int) $cat->term_id, array_map( 'intval', (array) $p['popup_cats'] ), true ), true, false ) . '> ' . esc_html( $cat->name ) . ' (' . (int) $cat->count . ')</label>';
				}
				?>
				</div>
				<p class="description">If a post fits more than one poll, the most specific one shows: a poll set to that exact address first, then one whose words are in the post title, then the poll for the smallest matching category.</p>
				<p style="margin:10px 0 4px">Also show it on these addresses (one per line, optional):</p>
				<textarea name="popup_extra" class="large-text" rows="2" placeholder="https://markersandminions.com/some-page/"><?php echo esc_textarea( $p['popup_extra'] ); ?></textarea>
				<p style="margin:10px 0 4px"><strong>When it opens</strong></p>
				<label style="display:block"><input type="radio" name="popup_when" value="time" <?php checked( 'leave' !== $p['popup_when'] ); ?>> While they read: after the seconds below, or once they scroll 40% of the way down, whichever comes first</label>
				<label style="display:block"><input type="radio" name="popup_when" value="leave" <?php checked( 'leave' === $p['popup_when'] ); ?>> When they go to leave: on a computer, when the mouse heads up to the tabs or address bar. On a phone, when they switch away and come back. It never opens before the seconds below.</label>
				<p style="margin:10px 0 4px">Seconds: <input type="number" name="popup_delay" min="0" max="120" style="width:70px" value="<?php echo esc_attr( (int) $p['popup_delay'] ); ?>"></p>
				<p class="description">It never shows to someone who already answered (from the email or a pop-up), and after someone closes it, it stays away for 14 days.</p>
			</td></tr>
			<tr><th>Status</th><td>
				<label><input type="radio" name="open" value="1" <?php checked( ! empty( $p['open'] ) ); ?>> Open</label>&nbsp;&nbsp;
				<label><input type="radio" name="open" value="0" <?php checked( empty( $p['open'] ) ); ?>> Closed</label>
				<p class="description">Closed polls show &#8220;This poll is closed, thank you!&#8221; instead of the form.</p>
			</td></tr>
		</table>
		<?php submit_button( $is_new ? 'Add poll' : 'Save poll' ); ?>
	</form>
	<?php
}

add_action( 'admin_post_mmpoll_save', function () {
	if ( ! current_user_can( MMPOLL_CAP ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'mmpoll_save' );
	$id     = sanitize_key( $_POST['id'] ?? '' );
	$old    = $id ? mmpoll_get( $id ) : null;
	$labels = array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['ans_label'] ?? array() ) );
	$codes  = (array) wp_unslash( $_POST['ans_code'] ?? array() );
	$ans    = array();
	$seen   = array();
	foreach ( array_slice( $labels, 0, 8 ) as $i => $label ) {
		$label = trim( $label );
		if ( '' === $label ) {
			continue;
		}
		$code = substr( sanitize_title( (string) ( $codes[ $i ] ?? '' ) ), 0, 60 );
		if ( '' === $code ) {
			$code = substr( sanitize_title( implode( ' ', array_slice( explode( ' ', $label ), 0, 4 ) ) ), 0, 60 );
		}
		$base = $code;
		$n    = 2;
		while ( isset( $seen[ $code ] ) ) {
			$code = $base . '-' . $n++;
		}
		$seen[ $code ] = 1;
		$ans[]         = array( 'code' => $code, 'label' => $label );
	}
	$poll = array(
		'id'            => $id ? $id : 'p' . strtolower( wp_generate_password( 8, false ) ),
		'name'          => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'slug'          => sanitize_title( wp_unslash( $_POST['slug'] ?? '' ) ),
		'question'      => sanitize_text_field( wp_unslash( $_POST['question'] ?? '' ) ),
		'answers'       => $ans,
		'comment_box'   => empty( $_POST['comment_box'] ) ? 0 : 1,
		'comment_label' => sanitize_text_field( wp_unslash( $_POST['comment_label'] ?? '' ) ),
		'thanks'        => sanitize_textarea_field( wp_unslash( $_POST['thanks'] ?? '' ) ),
		'open'          => empty( $_POST['open'] ) ? 0 : 1,
		'popup'         => empty( $_POST['popup'] ) ? 0 : 1,
		'popup_words'   => sanitize_text_field( wp_unslash( $_POST['popup_words'] ?? '' ) ),
		'popup_cats'    => array_values( array_filter( array_map( 'intval', (array) ( $_POST['popup_cats'] ?? array() ) ) ) ),
		'popup_extra'   => sanitize_textarea_field( wp_unslash( $_POST['popup_extra'] ?? '' ) ),
		'popup_when'    => 'leave' === ( $_POST['popup_when'] ?? '' ) ? 'leave' : 'time',
		'popup_delay'   => min( 120, max( 0, (int) ( $_POST['popup_delay'] ?? 15 ) ) ),
		'created'       => $old['created'] ?? current_time( 'mysql' ),
	);
	$err = '';
	if ( '' === $poll['name'] || '' === $poll['slug'] || '' === $poll['question'] ) {
		$err = 'Please fill in the name, slug and question.';
	} elseif ( count( $ans ) < 2 ) {
		$err = 'Please add at least two answers.';
	} else {
		$same = mmpoll_by_slug( $poll['slug'] );
		if ( $same && $same['id'] !== $poll['id'] ) {
			$err = 'Another poll already uses that slug.';
		}
	}
	if ( $err ) {
		set_transient( 'mmpoll_err_' . get_current_user_id(), $err, 120 );
		set_transient( 'mmpoll_draft_' . get_current_user_id(), $poll, 120 );
		wp_safe_redirect( mmpoll_admin_url( array( 'view' => 'edit', 'id' => $id ) ) );
		exit;
	}
	mmpoll_save( $poll );
	wp_safe_redirect( mmpoll_admin_url( array( 'view' => 'results', 'id' => $poll['id'], 'msg' => 'saved' ) ) );
	exit;
} );

function mmpoll_admin_results( $p ) {
	$r = mmpoll_results( $p );
	echo '<h1>' . esc_html( $p['name'] ) . ' ' . ( $r['open'] ? '<span class="mmpoll-open">Open</span>' : '<span class="mmpoll-shut">Closed</span>' ) . '</h1>';
	echo '<p><a href="' . esc_url( mmpoll_admin_url() ) . '">&larr; All polls</a> &nbsp;|&nbsp; <a href="' . esc_url( mmpoll_admin_url( array( 'view' => 'edit', 'id' => $p['id'] ) ) ) . '">Edit poll</a> &nbsp;|&nbsp; <a href="' . esc_url( mmpoll_url( $p ) ) . '" target="_blank">View poll page</a></p>';
	echo '<p class="mmpoll-question">' . esc_html( $p['question'] ) . '</p>';

	echo '<div class="mmpoll-box"><h2>Results <span class="mmpoll-total">' . (int) $r['total_voters'] . ' ' . ( 1 === $r['total_voters'] ? 'voter' : 'voters' ) . '</span></h2>';
	$max = 0;
	foreach ( $r['answers'] as $a ) {
		$max = max( $max, $a['votes'] );
	}
	foreach ( $r['answers'] as $a ) {
		$w = $max ? round( 100 * $a['votes'] / $max ) : 0;
		echo '<div class="mmpoll-row"><div class="mmpoll-rl">' . esc_html( $a['label'] ) . '</div><div class="mmpoll-bar"><span style="width:' . (int) $w . '%"></span></div><div class="mmpoll-rn"><strong>' . (int) $a['votes'] . '</strong> &middot; ' . esc_html( $a['percent'] ) . '%</div></div>';
	}
	$src = $r['sources'];
	echo '<p class="mmpoll-src">From the email: <strong>' . (int) $src['email'] . '</strong> &nbsp;&middot;&nbsp; From the website pop-up: <strong>' . (int) $src['popup'] . '</strong>' . ( $src['link'] ? ' &nbsp;&middot;&nbsp; Poll page with no email id: <strong>' . (int) $src['link'] . '</strong>' : '' ) . '</p>';
	echo '<p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmpoll_csv&id=' . $p['id'] ), 'mmpoll_csv_' . $p['id'] ) ) . '">Download CSV</a></p></div>';

	echo '<div class="mmpoll-box"><h2>Website pop-up ' . ( ! empty( $p['popup'] ) && $r['open'] ? '<span class="mmpoll-open">On</span>' : '<span class="mmpoll-shut">Off</span>' ) . '</h2>';
	$pages = mmpoll_popup_pages( $p );
	if ( ! $pages ) {
		echo '<p>No pages or posts match yet. Add words, categories or addresses under Edit poll.</p>';
	} else {
		echo '<p>' . ( ! empty( $p['popup'] ) ? 'Showing' : 'Would show' ) . ' on these ' . count( $pages ) . ' pages and posts. The Preview link opens the pop-up right away for you only.</p><table class="widefat striped"><tbody>';
		$by = array();
		foreach ( $r['popup_pages'] as $pp ) {
			$by[ $pp['page'] ] = $pp['votes'];
		}
		foreach ( $pages as $pg ) {
			$path = '/' . trim( (string) wp_parse_url( $pg['url'], PHP_URL_PATH ), '/' ) . '/';
			echo '<tr><td><a href="' . esc_url( $pg['url'] ) . '" target="_blank">' . esc_html( $pg['title'] ) . '</a></td><td style="width:120px">' . (int) ( $by[ $path ] ?? 0 ) . ' answers</td><td style="width:90px"><a href="' . esc_url( add_query_arg( 'mmpoll_preview', $p['id'], $pg['url'] ) ) . '" target="_blank">Preview</a></td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '</div>';

	echo '<div class="mmpoll-box"><h2>Links for your Kit email</h2><p class="description">One per answer. Each already has &amp;k={{subscriber.id}} on it. Opening a link only picks the answer; the vote counts when they press Send my answer.</p>';
	foreach ( $p['answers'] as $a ) {
		$link = mmpoll_kit_link( $p, $a['code'] );
		echo '<div class="mmpoll-link"><div><strong>' . esc_html( $a['label'] ) . '</strong><input type="text" readonly value="' . esc_attr( $link ) . '" onclick="this.select()"></div><button type="button" class="button mmpoll-copy" data-copy="' . esc_attr( $link ) . '">Copy</button></div>';
	}
	echo '</div>';

	echo '<div class="mmpoll-box"><h2>Tell me more (' . count( $r['comments'] ) . ')</h2>';
	if ( ! $r['comments'] ) {
		echo '<p>No comments yet.</p>';
	} else {
		echo '<table class="widefat striped"><thead><tr><th style="width:130px">Date</th><th style="width:28%">Answer</th><th>Comment</th><th style="width:150px">From</th></tr></thead><tbody>';
		foreach ( $r['comments'] as $c ) {
			echo '<tr><td>' . esc_html( mysql2date( 'M j, g:i a', $c['date'] ) ) . '</td><td>' . esc_html( $c['answer_label'] ) . '</td><td>' . nl2br( esc_html( $c['comment'] ) ) . '</td><td>' . esc_html( 'popup' === $c['source'] ? 'Pop-up on ' . $c['page'] : ( 'email' === $c['source'] ? 'Email' : 'Poll page' ) ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '</div>';

	echo '<div class="mmpoll-box mmpoll-danger"><h2>Clear test votes</h2><p>Deletes every vote and comment on this poll. Use it after testing, before the email goes out.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" onsubmit="return confirm(\'Delete every vote on this poll? This cannot be undone.\');"><input type="hidden" name="action" value="mmpoll_clear"><input type="hidden" name="id" value="' . esc_attr( $p['id'] ) . '">';
	wp_nonce_field( 'mmpoll_clear_' . $p['id'] );
	echo '<button class="button">Clear all votes</button></form></div>';
	?>
	<script>
	document.querySelectorAll('.mmpoll-copy').forEach(function(b){b.addEventListener('click',function(){
		var t=b.getAttribute('data-copy'),done=function(){b.textContent='Copied!';setTimeout(function(){b.textContent='Copy';},1500);};
		if(navigator.clipboard){navigator.clipboard.writeText(t).then(done);}else{var i=b.parentNode.querySelector('input');i.select();document.execCommand('copy');done();}
	});});
	</script>
	<?php
}

add_action( 'admin_post_mmpoll_csv', function () {
	$id = sanitize_key( $_GET['id'] ?? '' ); // phpcs:ignore
	if ( ! current_user_can( MMPOLL_CAP ) || ! wp_verify_nonce( $_GET['_wpnonce'] ?? '', 'mmpoll_csv_' . $id ) ) { // phpcs:ignore
		wp_die( 'Not allowed.' );
	}
	$p = mmpoll_get( $id );
	if ( ! $p ) {
		wp_die( 'No such poll.' );
	}
	global $wpdb;
	$t    = mmpoll_table();
	$r    = mmpoll_results( $p );
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT voter, answer, comment, created, updated, source, page FROM {$t} WHERE poll_id = %s ORDER BY created ASC", $p['id'] ) ); // phpcs:ignore
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="poll-' . $p['slug'] . '-' . gmdate( 'Y-m-d' ) . '.csv"' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array( $p['question'] ) );
	fputcsv( $out, array( 'Answer', 'Votes', 'Percent' ) );
	foreach ( $r['answers'] as $a ) {
		fputcsv( $out, array( $a['label'], $a['votes'], $a['percent'] . '%' ) );
	}
	fputcsv( $out, array( 'Total voters', $r['total_voters'] ) );
	fputcsv( $out, array() );
	fputcsv( $out, array( 'From the email', $r['sources']['email'] ) );
	fputcsv( $out, array( 'From the website pop-up', $r['sources']['popup'] ) );
	fputcsv( $out, array() );
	fputcsv( $out, array( 'Voted', 'Last changed', 'Answer', 'Tell me more', 'Kit subscriber id', 'From', 'Pop-up page' ) );
	foreach ( $rows as $v ) {
		fputcsv( $out, array( $v->created, $v->updated, mmpoll_answer_label( $p, $v->answer ), (string) $v->comment, 0 === strpos( $v->voter, 'k:' ) ? substr( $v->voter, 2 ) : '', 'popup' === $v->source ? 'Pop-up' : ( 'email' === $v->source ? 'Email' : 'Poll page' ), $v->page ) );
	}
	fclose( $out );
	exit;
} );

add_action( 'admin_post_mmpoll_clear', function () {
	$id = sanitize_key( $_POST['id'] ?? '' );
	if ( ! current_user_can( MMPOLL_CAP ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'mmpoll_clear_' . $id );
	global $wpdb;
	$wpdb->delete( mmpoll_table(), array( 'poll_id' => $id ) );
	wp_safe_redirect( mmpoll_admin_url( array( 'view' => 'results', 'id' => $id, 'msg' => 'cleared' ) ) );
	exit;
} );

function mmpoll_admin_css() {
	?>
	<style>
	.mmpoll-admin .mmpoll-open{background:#EAF5F3;color:#145252;border-radius:99px;padding:2px 10px;font-size:13px;font-weight:600;vertical-align:middle}
	.mmpoll-admin .mmpoll-shut{background:#f0f0f1;color:#50575e;border-radius:99px;padding:2px 10px;font-size:13px;font-weight:600;vertical-align:middle}
	.mmpoll-admin .mmpoll-question{font-size:16px;color:#145252;font-weight:600;max-width:900px}
	.mmpoll-admin .mmpoll-box{background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:6px 20px 16px;margin:16px 0;max-width:900px}
	.mmpoll-admin .mmpoll-total{font-weight:400;color:#50575e;font-size:14px;margin-left:8px}
	.mmpoll-admin .mmpoll-row{display:grid;grid-template-columns:minmax(180px,38%) 1fr 110px;gap:12px;align-items:center;margin:10px 0}
	.mmpoll-admin .mmpoll-bar{background:#f0f4f4;border-radius:99px;height:18px;overflow:hidden}
	.mmpoll-admin .mmpoll-bar span{display:block;height:100%;background:#397E83;border-radius:99px;min-width:2px}
	.mmpoll-admin .mmpoll-link{display:flex;gap:10px;align-items:flex-end;margin:10px 0}
	.mmpoll-admin .mmpoll-link>div{flex:1}
	.mmpoll-admin .mmpoll-link input{width:100%;font-family:monospace;font-size:12px;margin-top:4px}
	.mmpoll-admin .mmpoll-ans td{padding:3px 6px 3px 0}
	.mmpoll-admin .mmpoll-ans th{text-align:left;padding:0 6px 4px 0;font-weight:600}
	.mmpoll-admin .mmpoll-danger h2{color:#8a2a3b}
	.mmpoll-admin .mmpoll-src{color:#50575e;margin:14px 0 6px}
	</style>
	<?php
}
