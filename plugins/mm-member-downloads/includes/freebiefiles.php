<?php
/**
 * Email freebies (Toluca's freebies handoff, Dec 21 2026).
 *
 * 1. [mm_unit_freebie set="hw-u6w1"]: a page where a teacher picks grade and edition and gets that one page.
 *    The edition list only shows editions that have a file. Downloads are logged in WooCommerce > Freebie Picks.
 *    Files live in assets/freebies/<set>/ as g<grade>-<file>.pdf (or .pptx). To update one, replace that file.
 *    A set with 'drive' is one file with nothing to pick: it only opens from its own email link.
 * 2. Free ($0) shop products whose file is on Google Drive download straight from the site instead of opening Drive.
 *    Paid products are not touched.
 * 3. All of these are published but unlisted: out of site search, the sitemap and Google, so teachers find them from the emails.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Every email freebie set. 'files': grade => array( edition code => file ). Set keys are 8 letters or fewer (log column). */
function mmmd_ff_sets() {
	$two   = array( 'ca' => 'ca', 'n21' => 'all', 'n22' => 'all', 'n26' => 'all', 'fl22' => 'all', 'fl26' => 'all' );
	$three = array( 'ca' => 'ca', 'n21' => 'n21fl', 'n22' => 'n22n26', 'n26' => 'n22n26', 'fl22' => 'n21fl', 'fl26' => 'n21fl' );
	$tdq   = array( 'ca' => 'ca', 'n21' => 'nat', 'n22' => 'nat', 'n26' => 'nat', 'fl22' => 'fl', 'fl26' => 'fl' );
	$fly12 = array( 'ca17' => 'ca17', 'nat18' => 'nat18', 'n21' => 'nat', 'n22' => 'nat', 'n26' => 'nat', 'fl22' => 'fl22', 'fl26' => 'fl26' );
	$fly35 = array( 'n22' => 'n2226', 'n26' => 'n2226' ) + $fly12; // the 2022 and 2026 spelling lists differ from 2021 in these grades
	return array(
		'hw-u6w1' => array(
			'name'  => 'Hands-On Word Work',
			'part'  => 'Unit 6 Week 1',
			'unit'  => 6,
			'week'  => 1,
			'intro' => 'Pick your grade and edition to get a cut and sort page that matches your Unit 6 Week 1 spelling words. First grade gets an onset and rime page.',
			'files' => array( '1' => $two, '2' => $two, '3' => $three, '4' => $three, '5' => $three ),
			'more'  => array( '1' => 24611, '2' => 25534, '3' => 19222, '4' => 33739, '5' => 33752 ), // the Unit 6 product for each grade
			'see'   => 'See all of Unit 6 for your grade',
		),
		'tdq-u1' => array(
			'name'  => 'Text Dependent Questions Bookmark',
			'part'  => 'Unit 1',
			'unit'  => 1,
			'week'  => 0,
			'intro' => 'Pick your grade and edition to get a bookmark page with text dependent questions for your first Unit 1 texts. Each page prints two bookmarks.',
			'files' => array( '2' => $tdq, '3' => $tdq, '4' => $tdq, '5' => array( 'fl22' => 'nat', 'fl26' => 'nat' ) + $tdq, '6' => array( 'ca' => 'ca' ) ), // no Grade 1 bookmarks; Grade 5 Florida uses the same questions
			'more'  => array( '2' => 1329, '3' => 1332, '4' => 1335, '5' => 1338, '6' => 1341 ),
			'see'   => 'See the bookmarks for the whole year',
		),
		'fly-u5w1' => array(
			'name'  => 'Weekly Focus Flyer',
			'part'  => 'Unit 5 Week 1',
			'unit'  => 5,
			'week'  => 1,
			'ext'   => 'pptx',
			'intro' => 'Pick your grade and edition to get a one page parent flyer for Unit 5 Week 1. It is a PowerPoint, so you can change the words to match your class.',
			'eds'   => array( 'ca17' => '2017 California Edition', 'nat18' => '2018 National Edition', 'n21' => '2021 Edition', 'n22' => '2022 Edition', 'n26' => '2026 Edition', 'fl22' => 'Florida 2022 Edition', 'fl26' => 'Florida 2026 Edition' ),
			'files' => array( '1' => $fly12, '2' => $fly12, '3' => $fly35, '4' => $fly35, '5' => $fly35 ),
			'more'  => array( '1' => 38606, '2' => 38607, '3' => 38604, '4' => 38608, '5' => 38609 ),
			'see'   => 'See the flyers for the whole year',
		),
		// A paid product, free only through the link in one email (Toluca, Dec 21 2026). No dates: that email isn't scheduled yet. The regular product stays paid.
		'red-dec' => array(
			'name'  => 'Little Red Riding Hood Read Aloud Companion',
			'part'  => '',
			'unit'  => 0,
			'week'  => 0,
			'intro' => 'Here is your free read aloud companion for Honestly, Little Red Riding Hood Was Rotten!',
			'files' => array(),
			'more'  => array(),
			'see'   => 'See the companion in the shop',
			'drive' => '1uzF07fdMjle3KOWJsW2OExQVCIBry9UV',
			'key'   => 'red-email',
			'shop'  => 33852,
		),
	);
}

function mmmd_ff_line_name( $key ) {
	$sets = mmmd_ff_sets();
	return isset( $sets[ $key ] ) ? trim( $sets[ $key ]['part'] . ' ' . $sets[ $key ]['name'] ) : (string) $key;
}

/** Edition names for a set, in the order to list them. */
function mmmd_ff_eds( $set ) {
	return mmmd_ff_sets()[ $set ]['eds'] ?? mmmd_edition_list();
}

/** Is an email-only set open right now for this link? The owner can always look. */
function mmmd_ff_open( $set, $from ) {
	$S = mmmd_ff_sets()[ $set ];
	if ( empty( $S['drive'] ) || current_user_can( 'manage_woocommerce' ) ) {
		return true;
	}
	return hash_equals( $S['key'], (string) $from );
}

/** Path of a pick's file, or '' when there isn't one. */
function mmmd_ff_path( $set, $grade, $ed ) {
	$sets = mmmd_ff_sets();
	$slug = $sets[ $set ]['files'][ $grade ][ $ed ] ?? '';
	if ( '' === $slug ) {
		return '';
	}
	$p = dirname( __DIR__ ) . '/assets/freebies/' . $set . '/g' . $grade . '-' . $slug . '.' . ( $sets[ $set ]['ext'] ?? 'pdf' );
	return is_file( $p ) ? $p : '';
}

/** Editions to offer, by grade: only the ones with a file. */
function mmmd_ff_choices( $set ) {
	$out = array();
	foreach ( mmmd_ff_sets()[ $set ]['files'] as $grade => $eds ) {
		foreach ( mmmd_ff_eds( $set ) as $code => $label ) {
			if ( isset( $eds[ $code ] ) && mmmd_ff_path( $set, (string) $grade, $code ) ) {
				$out[ $grade ][] = array( $code, $label );
			}
		}
	}
	return $out;
}

function mmmd_ff_link( $id ) {
	$payload = 'ff|' . (int) $id . '|' . ( time() + 2 * HOUR_IN_SECONDS );
	return add_query_arg( array( 'mm_ff' => mmmd_b64e( $payload ), 'sig' => mmmd_sign( $payload ) ), home_url( '/' ) );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'mm/v1', '/ff/get', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'mmmd_ff_rest_get',
	) );
} );

function mmmd_ff_rest_get( $req ) {
	global $wpdb;
	$set   = sanitize_key( $req->get_param( 'set' ) );
	$grade = (string) (int) $req->get_param( 'grade' );
	$ed    = sanitize_key( $req->get_param( 'ed' ) );
	$only  = ! empty( mmmd_ff_sets()[ $set ]['drive'] );
	if ( $only ) {
		$grade = '';
		$ed    = '';
	}
	if ( ! isset( mmmd_ff_sets()[ $set ] ) || ( ! $only && ! mmmd_ff_path( $set, $grade, $ed ) ) ) {
		return new WP_Error( 'bad', 'That grade and edition is not available.', array( 'status' => 400 ) );
	}
	$who = mmmd_fb_who( $req->get_param( 'k' ) ); // Kit subscriber number from the email link
	if ( ! $who && is_user_logged_in() ) {
		$who = 'u' . get_current_user_id();
	}
	if ( $only && ( ! $who || ! mmmd_ff_open( $set, sanitize_key( $req->get_param( 'from' ) ) ) ) ) {
		return array( 'closed' => true );
	}
	$email = sanitize_email( (string) $req->get_param( 'email' ) );
	if ( ! $who && is_email( $email ) ) {
		$who = 'm' . md5( strtolower( $email ) ); // just signed up on this page: Kit has the address, the log keeps only a code
	}
	if ( ! $who ) {
		return array( 'signup' => true );
	}
	$S    = mmmd_ff_sets()[ $set ];
	$t    = mmmd_fb_table();
	$same = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE who = %s AND line = %s AND grade = %s AND ed = %s AND status = 'ok' ORDER BY id DESC LIMIT 1", $who, $set, $grade, $ed ) ); // phpcs:ignore
	if ( ! $same ) {
		$ip  = 'ffip_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
		$ipn = (int) get_transient( $ip );
		if ( $ipn >= 60 && ! current_user_can( 'manage_woocommerce' ) ) { // a whole school can share one address
			return array( 'limit' => true );
		}
		set_transient( $ip, $ipn + 1, DAY_IN_SECONDS );
		$wpdb->insert( $t, array( // phpcs:ignore
			'created' => current_time( 'mysql', true ),
			'line'    => $set,
			'who'     => $who,
			'grade'   => $grade,
			'ed'      => $ed,
			'unit'    => $S['unit'],
			'week'    => $S['week'],
			'status'  => 'ok',
			'pages'   => 1,
		) );
		$same = (int) $wpdb->insert_id;
	}
	if ( ! $same ) {
		return new WP_Error( 'save', 'Something went wrong. Please try again.', array( 'status' => 500 ) );
	}
	$pid = (int) ( $S['more'][ $grade ] ?? 0 );
	return array( 'link' => mmmd_ff_link( $same ), 'more' => $pid && 'publish' === get_post_status( $pid ) ? get_permalink( $pid ) : '' );
}

/* The download. */
add_action( 'template_redirect', function () {
	if ( empty( $_GET['mm_ff'] ) || empty( $_GET['sig'] ) ) { // phpcs:ignore
		return;
	}
	$payload = (string) mmmd_b64d( sanitize_text_field( wp_unslash( $_GET['mm_ff'] ) ) ); // phpcs:ignore
	$sig     = sanitize_text_field( wp_unslash( $_GET['sig'] ) ); // phpcs:ignore
	$parts   = explode( '|', $payload );
	if ( 3 !== count( $parts ) || 'ff' !== $parts[0] || ! hash_equals( mmmd_sign( $payload ), $sig ) ) {
		mmmd_stop( 'This freebie link is not valid.', 'Freebie' );
	}
	if ( time() > (int) $parts[2] ) {
		mmmd_stop( 'This freebie link has expired. Go back to the email and click the link again to get a fresh one.', 'Freebie' );
	}
	global $wpdb;
	$row  = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . mmmd_fb_table() . ' WHERE id = %d', (int) $parts[1] ) ); // phpcs:ignore
	if ( $row && ! empty( mmmd_ff_sets()[ $row->line ]['drive'] ) ) {
		$got  = mmmd_fb_fetch( array( 'type' => 'file', 'id' => mmmd_ff_sets()[ $row->line ]['drive'], 'name' => 'freebie.pdf' ) );
		$path = is_wp_error( $got ) ? '' : $got;
		if ( ! $path ) {
			mmmd_stop( 'Sorry, this file could not be downloaded right now. Please try again in a few minutes.', 'Freebie' );
		}
	} else {
	$path = $row && isset( mmmd_ff_sets()[ $row->line ] ) ? mmmd_ff_path( $row->line, (string) $row->grade, $row->ed ) : '';
	}
	if ( ! $path ) {
		mmmd_stop( 'This freebie link is not valid.', 'Freebie' );
	}
	$wpdb->query( $wpdb->prepare( 'UPDATE ' . mmmd_fb_table() . ' SET downloads = downloads + 1 WHERE id = %d', (int) $row->id ) ); // phpcs:ignore
	$S    = mmmd_ff_sets()[ $row->line ];
	$ext  = $S['ext'] ?? 'pdf';
	$name = '' === (string) $row->grade ? $S['name'] . '.' . $ext : 'Grade ' . $row->grade . ' ' . $S['part'] . ' ' . $S['name'] . ' Freebie - ' . ( mmmd_ff_eds( $row->line )[ $row->ed ] ?? '' ) . '.' . $ext;
	while ( ob_get_level() ) {
		ob_end_clean();
	}
	nocache_headers();
	header( 'Content-Type: ' . ( 'pptx' === $ext ? 'application/vnd.openxmlformats-officedocument.presentationml.presentation' : 'application/pdf' ) );
	header( 'Content-Disposition: attachment; filename="' . str_replace( '"', '', $name ) . '"' );
	header( 'Content-Length: ' . filesize( $path ) );
	header( 'X-Robots-Tag: noindex, nofollow' );
	readfile( $path ); // phpcs:ignore
	exit;
}, 1 );

/** The page for an email-only freebie: one button, or a friendly note with the shop link when the link isn't good. */
function mmmd_ff_only_html( $set ) {
	$S   = mmmd_ff_sets()[ $set ];
	$cfg = array( 'set' => $set, 'get' => rest_url( 'mm/v1/ff/get' ), 'nonce' => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '' );
	ob_start();
	?>
	<div class="mmffo" id="mmffo-<?php echo esc_attr( $set ); ?>" style="max-width:560px;margin:24px auto 40px;padding:26px 18px;background:#F4FAFA;border-radius:18px;text-align:center;color:#3a4747">
		<p class="mmffo-t" style="margin:0 0 16px;font-size:18px"><?php echo esc_html( $S['intro'] ); ?></p>
		<button type="button" style="background:#397E83;color:#fff;font-weight:700;padding:14px 26px;border:0;border-radius:999px;cursor:pointer">Download my freebie</button>
		<p class="mmffo-s" style="display:none;margin:0"><a href="<?php echo esc_url( get_permalink( $S['shop'] ) ); ?>"><?php echo esc_html( $S['see'] ); ?></a></p>
	</div>
	<script>(function(){var C=<?php echo wp_json_encode( $cfg ); ?>,b=document.getElementById('mmffo-'+C.set),q=new URLSearchParams(location.search),t=b.querySelector('.mmffo-t'),go=b.querySelector('button');
	go.addEventListener('click',function(){go.disabled=true;var h={'Content-Type':'application/json'};if(C.nonce)h['X-WP-Nonce']=C.nonce;fetch(C.get,{method:'POST',credentials:'same-origin',headers:h,body:JSON.stringify({set:C.set,k:q.get('k')||'',from:q.get('from')||''})}).then(function(r){return r.json()}).then(function(d){go.disabled=false;if(d.link){location.href=d.link;return}go.style.display='none';t.textContent=d.closed?'This one is free only from the link in my email.':'Something went wrong. Please refresh the page and try again.';if(d.closed)b.querySelector('.mmffo-s').style.display='block'}).catch(function(){go.disabled=false;t.textContent='Something went wrong. Please try again.'})})})();</script>
	<?php
	return ob_get_clean();
}

/* The page. */
add_shortcode( 'mm_unit_freebie', function ( $atts ) {
	$a    = shortcode_atts( array( 'set' => '' ), $atts );
	$sets = mmmd_ff_sets();
	if ( empty( $sets[ $a['set'] ] ) ) {
		return '';
	}
	$S   = $sets[ $a['set'] ];
	if ( ! empty( $S['drive'] ) ) {
		return mmmd_ff_only_html( $a['set'] );
	}
	$cfg = array(
		'set'   => $a['set'],
		'eds'   => mmmd_ff_choices( $a['set'] ),
		'see'   => $S['see'],
		'get'   => rest_url( 'mm/v1/ff/get' ),
		'nonce' => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '', // visitors need none, and a cached one goes stale
	);
	ob_start();
	?>
	<div class="mmff" id="mmff-<?php echo esc_attr( $a['set'] ); ?>">
		<p class="mmff-h">Your <?php echo esc_html( $S['part'] . ' ' . $S['name'] ); ?> freebie</p>
		<p class="mmff-i"><?php echo esc_html( $S['intro'] ); ?></p>
		<div class="mmff-f">
			<label>Grade<select data-k="grade"><option value="">Choose</option>
			<?php foreach ( array_keys( $cfg['eds'] ) as $g ) : ?>
				<option value="<?php echo esc_attr( $g ); ?>">Grade <?php echo esc_html( $g ); ?></option>
			<?php endforeach; ?>
			</select></label>
			<label>Edition<select data-k="ed" disabled><option value="">Choose</option></select></label>
		</div>
		<button type="button" class="mmff-go" disabled>Get my freebie</button>
		<p class="mmff-msg" aria-live="polite"></p>
		<div class="mmff-out"></div>
		<form class="mmff-sign" action="<?php echo esc_url( 'https://app.kit.com/forms/' . MMMD_FB_KIT_FORM . '/subscriptions' ); ?>" method="post" target="mmff-kit" style="display:none">
			<p>Pop your name and email in to get this page right now. You'll also get my Five Days of Benchmark Freebies by email.</p>
			<input name="fields[first_name]" type="text" placeholder="First name" aria-label="First name" required>
			<input name="email_address" type="email" placeholder="Email" aria-label="Email" required>
			<button type="submit">Get my freebie</button>
		</form>
		<iframe name="mmff-kit" title="Sign up" style="display:none" tabindex="-1"></iframe>
	</div>
	<style>.mmff{max-width:560px;margin:24px auto 40px;padding:22px 18px;background:#F4FAFA;border-radius:18px;text-align:center;color:#3a4747}.mmff-h{font-size:20px;font-weight:800;margin:0 0 4px;color:#22302f}.mmff-i{margin:0 0 16px}.mmff-f{display:grid;grid-template-columns:1fr 1fr;gap:10px;text-align:left}.mmff label{display:flex;flex-direction:column;font-weight:700;font-size:14px;color:#22302f;gap:4px}.mmff select{padding:9px;border-radius:10px;border:1px solid #cfe3e3;font-size:16px;background:#fff;width:100%}.mmff .mmff-go,.mmff .mmff-dl{display:inline-block;margin-top:16px;background:#397E83;color:#fff;font-weight:700;padding:14px 26px;border:0;border-radius:999px;cursor:pointer;text-decoration:none}.mmff .mmff-go[disabled]{opacity:.5;cursor:default}.mmff-msg{margin:14px 0 0}.mmff-more{margin:14px 0 0}.mmff-sign{margin-top:14px}.mmff-sign input{margin:4px}.mmff .mmff-sign button{margin:4px;background:#ED758A;color:#fff;border:0;border-radius:999px;padding:10px 18px;font-weight:700}@media(max-width:480px){.mmff-f{grid-template-columns:1fr}}</style>
	<script>(function(){
	var C=<?php echo wp_json_encode( $cfg ); ?>,box=document.getElementById('mmff-'+C.set),q=new URLSearchParams(location.search);
	var g=box.querySelector('[data-k="grade"]'),e=box.querySelector('[data-k="ed"]'),go=box.querySelector('.mmff-go'),msg=box.querySelector('.mmff-msg'),out=box.querySelector('.mmff-out'),sign=box.querySelector('.mmff-sign');
	function clear(){msg.textContent='';out.innerHTML='';sign.style.display='none';go.disabled=!(g.value&&e.value)}
	function eds(){e.length=1;(C.eds[g.value]||[]).forEach(function(x){e.add(new Option(x[1],x[0]))});e.disabled=!g.value;clear()}
	g.addEventListener('change',eds);e.addEventListener('change',clear);
	function get(mail){go.disabled=true;msg.textContent='Getting your page ready...';out.innerHTML='';
		var h={'Content-Type':'application/json'};if(C.nonce)h['X-WP-Nonce']=C.nonce;
		fetch(C.get,{method:'POST',credentials:'same-origin',headers:h,body:JSON.stringify({set:C.set,k:q.get('k')||'',email:mail||'',grade:g.value,ed:e.value})}).then(function(r){return r.json()}).then(function(d){
			go.disabled=false;msg.textContent='';
			if(d.signup){sign.style.display='block';return}
			if(d.limit){msg.textContent='That\'s a lot of downloads for one day. Please try again tomorrow.';return}
			if(!d.link){msg.textContent=d.message||'Something went wrong. Please try again.';return}
			var a=document.createElement('a');a.className='mmff-dl';a.href=d.link;a.textContent='Download my freebie';out.appendChild(a);
			if(d.more){var p=document.createElement('p'),m=document.createElement('a');p.className='mmff-more';m.href=d.more;m.textContent=C.see;p.appendChild(m);out.appendChild(p)}
			location.href=d.link;
		}).catch(function(){go.disabled=false;msg.textContent='Something went wrong. Please try again.'})}
	go.addEventListener('click',function(){get('')});
	sign.addEventListener('submit',function(){var m=sign.querySelector('[type="email"]').value;setTimeout(function(){sign.style.display='none';get(m)},600)});
	if(C.eds[q.get('grade')]){g.value=q.get('grade');eds()}
	})();</script>
	<?php
	return ob_get_clean();
} );

/* -------------------------------------------------------------------------
 * Free products: hand over the Drive file from the site
 * WooCommerce has already checked the order, the account and the download count by the time this runs.
 * ---------------------------------------------------------------------- */

/** The one Drive item to send for a free product's file link, or null to let WooCommerce carry on as before. */
function mmmd_ff_drive_item( $url ) {
	$g = mmmd_parse_google_url( $url );
	if ( ! $g ) {
		return null;
	}
	if ( 'file' === $g['kind'] ) {
		return array( 'type' => 'file', 'id' => $g['id'], 'name' => 'freebie.pdf' );
	}
	if ( 'folder' === $g['kind'] ) {
		$list = mmmd_drive_list( $g['id'] );
		if ( is_array( $list ) && 1 === count( $list ) && 'file' === ( $list[0]['type'] ?? '' ) ) {
			return $list[0]; // a folder holding a single file
		}
	}
	return null; // Google Slides copies and bigger folders open the way they do today
}

add_action( 'woocommerce_download_file_redirect', function ( $file_path, $filename = '' ) {
	$product = isset( $_GET['download_file'] ) ? wc_get_product( absint( $_GET['download_file'] ) ) : null; // phpcs:ignore
	if ( ! $product || (float) $product->get_regular_price() > 0 || (float) $product->get_price() > 0 ) {
		return;
	}
	$item = mmmd_ff_drive_item( $file_path );
	if ( $item ) {
		mmmd_stream_google( $item );
	}
}, 5, 2 );

/* ------------------------------------------------------------------------
 * 3. Unlisted: live, but only found from the email links (Toluca, Dec 22 2026).
 *    To let one be found again, take its slug off this list.
 * ---------------------------------------------------------------------- */

function mmmd_ff_unlisted() {
	return array(
		'page'    => array( 'freebie-unit-6-hands-on-word-work', 'freebie-unit-1-tdq-bookmarks', 'freebie-unit-5-weekly-focus-flyers', 'freebie-little-red' ),
		'product' => array(
			'distributive-doctor-multiplication-freebie',
			'sel-reading-passage-empathy-freebie',
			'end-of-year-math-art-project-freebie',
			'benchmark-advance-unit-binder-covers-freebie',
			'back-to-school-bingo-icebreaker-freebie',
			'team-accountability-posters-freebie',
			'small-group-configuration-chart-freebie',
			'word-of-the-day-syllable-division-freebie',
		),
	);
}

/** Post ids of the unlisted pages and products. */
function mmmd_ff_unlisted_ids() {
	static $ids = null;
	if ( null === $ids ) {
		$ids = array();
		foreach ( mmmd_ff_unlisted() as $type => $slugs ) {
			foreach ( $slugs as $slug ) {
				$post = get_page_by_path( $slug, OBJECT, $type );
				if ( $post ) {
					$ids[] = (int) $post->ID;
				}
			}
		}
	}
	return $ids;
}

function mmmd_ff_is_unlisted() {
	$post = is_singular( array( 'page', 'product' ) ) ? get_queried_object() : null;
	return $post instanceof WP_Post && in_array( $post->post_name, mmmd_ff_unlisted()[ $post->post_type ] ?? array(), true );
}

add_filter( 'wp_robots', function ( $robots ) {
	if ( mmmd_ff_is_unlisted() ) {
		unset( $robots['index'], $robots['follow'] );
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
}, 99 );
add_filter( 'wpseo_robots_array', function ( $robots ) {
	if ( mmmd_ff_is_unlisted() ) {
		$robots['index']  = 'noindex';
		$robots['follow'] = 'nofollow';
	}
	return $robots;
}, 99 );
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	return array_merge( (array) $ids, mmmd_ff_unlisted_ids() );
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_search() ) {
		$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), mmmd_ff_unlisted_ids() ) );
	}
} );
