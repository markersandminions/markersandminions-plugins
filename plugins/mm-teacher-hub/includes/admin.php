<?php
/**
 * MM Teacher Hub admin screen (v0.1.22): a calm, branded page instead of a plain settings form.
 * Same saved options as before (mmth_settings), so nothing already set is lost.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', function () {
	add_menu_page( 'MM Teacher Hub', 'Teacher Hub', 'manage_woocommerce', 'mmth', 'mmth_admin_page', 'dashicons-admin-home', 56 );
} );

/** Field groups: tab => card title => key => array( label, help ). */
function mmth_admin_fields() {
	return array(
		'rooms' => array(
			'Where each room goes' => array(
				'url_library'   => array( 'Library', 'The Member Library page.' ),
				'url_copy'      => array( 'Copy Room', 'Center Builder.' ),
				'url_editing'   => array( 'Editing Practice', 'Leave blank to hide this tool.' ),
				'url_planning'  => array( 'Planning Table', 'Weekly Planner.' ),
				'url_pacing'    => array( 'Pacing Planner', 'Leave blank to hide this tool.' ),
				'url_classroom' => array( 'Classroom', 'Classroom Display.' ),
				'url_account'   => array( 'Front Office', 'My Account.' ),
				'url_dsr'       => array( 'Daily Spiral Review free week', 'The page where teachers pick a grade, unit and week.' ),
				'url_trial'     => array( 'Free trial', 'Where the free trial buttons go.' ),
				'url_lounge'    => array( 'Teachers\' Lounge', 'The Thinking Space. Leave blank to keep the stairs hidden.' ),
			),
			'Backup links' => array(
				'url_freebies' => array( 'Freebie Table page', 'Only needed if this month\'s freebie has its own page. Leave blank otherwise.' ),
				'url_fivebm'   => array( 'Five Days of Benchmark sign up', 'Backup only. The rooms have their own form now.' ),
				'url_fivemath' => array( 'Five Days of Math sign up', 'Backup only. The rooms have their own form now.' ),
			),
		),
		'freebie' => array(
			'This month\'s freebie' => array(
				'freebie_1_title' => array( 'Freebie 1 name', 'For example: Thanksgiving crossword.' ),
				'freebie_1_link'  => array( 'Freebie 1 Google Drive link', 'Share it as "Anyone with the link." A file downloads the moment a teacher clicks, Slides and Docs show a Make a copy screen, and a folder opens the folder.' ),
				'freebie_2_title' => array( 'Freebie 2 name (optional)', '' ),
				'freebie_2_link'  => array( 'Freebie 2 Google Drive link (optional)', '' ),
				'freebie_3_title' => array( 'Freebie 3 name (optional)', '' ),
				'freebie_3_link'  => array( 'Freebie 3 Google Drive link (optional)', '' ),
			),
		),
		'media' => array(
			'Watch how videos' => array(
				'demo_library'   => array( 'Library video', 'YouTube, Loom or Google Drive link. The button stays hidden until there is one.' ),
				'demo_copy'      => array( 'Copy Room video', '' ),
				'demo_planning'  => array( 'Planning Table video', '' ),
				'demo_classroom' => array( 'Classroom video', '' ),
			),
			'Room pictures' => array(
				'img_library'           => array( 'Library', 'Leave blank to use the built in picture.' ),
				'img_center_builder'    => array( 'Center Builder', '' ),
				'img_editing_practice'  => array( 'Editing Practice', '' ),
				'img_weekly_planner'    => array( 'Weekly Planner', '' ),
				'img_pacing_planner'    => array( 'Pacing Planner', '' ),
				'img_classroom_display' => array( 'Classroom Display', '' ),
				'img_freebie_table'     => array( 'Freebie Table', 'Swap in this month\'s freebie cover.' ),
			),
		),
	);
}

function mmth_admin_count( $since = '' ) {
	$args = array(
		'meta_key'    => 'mmth_signup_room',
		'meta_compare' => 'EXISTS',
		'fields'      => 'ID',
		'number'      => 1,
		'count_total' => true,
	);
	if ( $since ) {
		$args['date_query'] = array( array( 'after' => $since ) );
	}
	$q = new WP_User_Query( $args );
	return (int) $q->get_total();
}

function mmth_admin_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$o      = mmth_opt();
	$page   = (int) get_option( 'mmth_page_id' );
	$hub    = $page && get_post( $page ) ? get_permalink( $page ) : '';
	$live   = ! empty( $o['live'] );
	$daily  = ! empty( $o['daily_live'] );
	$fields = mmth_admin_fields();
	$files  = ( $o['freebie_1_link'] || $o['freebie_file'] );
	$checks = array(
		array( $live, 'The hub is open to teachers', 'Switch it on from the Dashboard.' ),
		array( (bool) $files, 'This month\'s freebie is added', 'Add the Drive link on the Freebie Table tab.' ),
		array( $daily, 'The Daily tools shelf is on', 'Switch it on from the Dashboard.' ),
		array( (bool) $o['url_lounge'], 'The Teachers\' Lounge stairs are showing', 'Optional. Add The Thinking Space link when you are ready.' ),
	);
	$todo = 0;
	foreach ( $checks as $c ) { if ( ! $c[0] ) { $todo++; } }
	$tabs = array( 'dash' => 'Dashboard', 'rooms' => 'Rooms and links', 'freebie' => 'Freebie Table', 'media' => 'Pictures and videos' );
	?>
	<div class="mmad" id="mmad">
		<style>
			#wpcontent{padding-left:0}#wpbody-content{padding-bottom:30px}
			.mmad{--teal:#397E83;--dk:#145252;--mint:#E3F2EF;--pink:#ED758A;--line:#E3E8EE;--ink:#1F2A37;--muted:#5F6E6E;font-family:Poppins,-apple-system,"Segoe UI",sans-serif;color:var(--ink)}
			.mmad *{box-sizing:border-box}
			.mmad-top{background:linear-gradient(180deg,#DDF0EC 0%,#F1F7F6 100%);padding:22px 32px 0;border-bottom:1px solid var(--line)}
			.mmad-top h1{display:inline-block;margin:0 12px 0 0;padding:0;font:700 28px/1.2 Outfit,Poppins,sans-serif;color:var(--ink)}
			.mmad-pill{display:inline-block;vertical-align:middle;font:600 12.5px/1 Poppins,sans-serif;padding:7px 14px;border-radius:999px;background:var(--teal);color:#fff}
			.mmad-pill.off{background:#fff;color:var(--muted);border:1px solid var(--line)}
			.mmad-tabs{display:flex;flex-wrap:wrap;gap:4px;margin-top:16px}
			.mmad-tabs button{appearance:none;border:0;background:transparent;font:500 15px/1 Poppins,sans-serif;color:var(--teal);padding:14px 18px;border-radius:14px 14px 0 0;cursor:pointer}
			.mmad-tabs button:hover{background:rgba(255,255,255,.6)}
			.mmad-tabs button.on{background:#fff;color:var(--ink);font-weight:600;box-shadow:0 -1px 0 var(--line) inset}
			.mmad-body{max-width:960px;margin:0 auto;padding:30px 24px 90px}
			.mmad-tab{display:none}.mmad-tab.on{display:block}
			.mmad h2.hello{font:700 34px/1.15 Outfit,Poppins,sans-serif;margin:0 0 18px}
			.mmad-card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:20px 22px;margin:0 0 18px;box-shadow:0 2px 10px rgba(31,64,66,.04)}
			.mmad-card h3{margin:0 0 4px;font:700 18px/1.3 Outfit,Poppins,sans-serif;color:var(--ink)}
			.mmad-sub{margin:0 0 14px;color:var(--muted);font-size:14px;line-height:1.5}
			.mmad-row{display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap}
			.mmad-row+.mmad-row{margin-top:16px;padding-top:16px;border-top:1px solid #EEF1F4}
			.mmad-btns{display:flex;gap:8px;flex-wrap:wrap}
			.mmad a.btn,.mmad button.btn{display:inline-block;text-decoration:none;border:1px solid var(--teal);color:var(--teal);background:#fff;border-radius:999px;padding:9px 18px;font:500 14px/1.2 Poppins,sans-serif;cursor:pointer}
			.mmad a.btn:hover,.mmad button.btn:hover{background:var(--mint)}
			.mmad button.save{background:var(--pink);border-color:var(--pink);color:#fff;font-weight:600;padding:12px 26px}
			.mmad button.save:hover{background:#e0607a}
			.mmad-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:0 0 18px}
			.mmad-stat{background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px 18px}
			.mmad-stat b{display:block;font:700 34px/1 Outfit,Poppins,sans-serif;color:var(--teal)}
			.mmad-stat span{display:block;margin-top:6px;font-size:14px;color:var(--muted)}
			.mmad-check{display:flex;gap:12px;align-items:flex-start;padding:11px 0;border-top:1px solid #EEF1F4}
			.mmad-check:first-of-type{border-top:0}
			.mmad-dot{flex:0 0 26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font:700 14px/1 Poppins;background:#FFF1C9;color:#8A6200}
			.mmad-dot.ok{background:var(--teal);color:#fff}
			.mmad-check small{display:block;color:var(--muted);font-size:13px;margin-top:2px}
			.mmad-badge{display:inline-block;margin-left:8px;font:600 12px/1 Poppins;background:#FFF1C9;color:#8A6200;padding:5px 10px;border-radius:999px;vertical-align:middle}
			.mmad-field{margin:0 0 16px}.mmad-field:last-child{margin-bottom:0}
			.mmad-field label{display:block;font:600 14px/1.3 Poppins,sans-serif;margin:0 0 5px}
			.mmad-field input[type=text],.mmad-field input[type=url],.mmad-field input:not([type]){width:100%;max-width:none;border:1px solid #D5DCE3;border-radius:12px;padding:10px 14px;font:400 14px Poppins,sans-serif;background:#fff;box-shadow:none;min-height:0}
			.mmad-field input:focus{border-color:var(--teal);outline:0;box-shadow:0 0 0 3px rgba(57,126,131,.15)}
			.mmad-field small{display:block;color:var(--muted);font-size:13px;line-height:1.45;margin-top:5px}
			.mmad-sw{position:relative;display:inline-block;width:52px;height:30px;flex:0 0 52px}
			.mmad-sw input{position:absolute;opacity:0;inset:0;width:100%;height:100%;margin:0;cursor:pointer;z-index:2}
			.mmad-sw i{position:absolute;inset:0;background:#CBD3DA;border-radius:999px;transition:.2s}
			.mmad-sw i:after{content:"";position:absolute;left:3px;top:3px;width:24px;height:24px;border-radius:50%;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.25);transition:.2s}
			.mmad-sw input:checked+i{background:var(--teal)}
			.mmad-sw input:checked+i:after{transform:translateX(22px)}
			.mmad-sw input:focus-visible+i{box-shadow:0 0 0 3px rgba(57,126,131,.3)}
			.mmad-save{position:sticky;bottom:0;margin:26px -24px -90px;padding:14px 24px;background:rgba(255,255,255,.94);backdrop-filter:blur(6px);border-top:1px solid var(--line);display:flex;gap:14px;align-items:center}
			.mmad-save span{color:var(--muted);font-size:13.5px}
			@media(max-width:782px){.mmad-top{padding:16px 16px 0}.mmad-stats{grid-template-columns:1fr 1fr}.mmad-body{padding:20px 14px 90px}}
			.mmad .notice,.mmad+.notice{margin:12px 0}
		</style>

		<div class="mmad-top">
			<h1>MM Teacher Hub</h1>
			<span class="mmad-pill <?php echo $live ? '' : 'off'; ?>"><?php echo $live ? 'Open to teachers' : 'Private, only you can see it'; ?></span>
			<div class="mmad-tabs" role="tablist">
				<?php foreach ( $tabs as $tk => $tl ) : ?>
					<button type="button" role="tab" data-tab="<?php echo esc_attr( $tk ); ?>"><?php echo esc_html( $tl ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="mmad-body">
			<?php settings_errors(); ?>
			<form method="post" action="options.php">
				<?php settings_fields( 'mmth' ); ?>

				<section class="mmad-tab" data-pane="dash">
					<h2 class="hello">Welcome back</h2>

					<div class="mmad-card">
						<div class="mmad-row">
							<div>
								<h3><?php echo $live ? 'The hub is open' : 'The hub is private'; ?></h3>
								<p class="mmad-sub" style="margin:0"><?php echo $live ? 'Teachers can walk in right now.' : 'Only you can see it until you switch it on.'; ?></p>
							</div>
							<span class="mmad-sw"><input type="checkbox" name="mmth_settings[live]" value="1" <?php checked( $live ); ?> aria-label="Open the hub to teachers"><i></i></span>
						</div>
						<div class="mmad-row">
							<div>
								<h3>Daily tools shelf</h3>
								<p class="mmad-sub" style="margin:0">Daily Spiral Review in the Front Office and My Tools. You always see it, teachers see it when this is on.</p>
							</div>
							<span class="mmad-sw"><input type="checkbox" name="mmth_settings[daily_live]" value="1" <?php checked( $daily ); ?> aria-label="Show the Daily tools shelf to teachers"><i></i></span>
						</div>
						<?php if ( $hub ) : ?>
						<div class="mmad-row">
							<div><h3>Take a look</h3><p class="mmad-sub" style="margin:0">See exactly what each kind of visitor sees.</p></div>
							<div class="mmad-btns">
								<a class="btn" href="<?php echo esc_url( $hub ); ?>" target="_blank" rel="noopener">Open the hub</a>
								<a class="btn" href="<?php echo esc_url( add_query_arg( 'mmth_view', 'visitor', $hub ) ); ?>" target="_blank" rel="noopener">As a visitor</a>
								<a class="btn" href="<?php echo esc_url( add_query_arg( 'mmth_view', 'free', $hub ) ); ?>" target="_blank" rel="noopener">As a free account</a>
								<a class="btn" href="<?php echo esc_url( add_query_arg( 'mmth_view', 'subscriber', $hub ) ); ?>" target="_blank" rel="noopener">As a subscriber</a>
							</div>
						</div>
						<?php endif; ?>
					</div>

					<div class="mmad-stats">
						<div class="mmad-stat"><b><?php echo (int) mmth_admin_count(); ?></b><span>accounts made through the hub</span></div>
						<div class="mmad-stat"><b><?php echo (int) mmth_admin_count( '7 days ago' ); ?></b><span>new this week</span></div>
						<div class="mmad-stat"><b><?php echo count( mmth_rooms() ); ?></b><span>rooms in the building</span></div>
						<div class="mmad-stat"><b><?php echo $daily ? 'On' : 'Off'; ?></b><span>Daily tools shelf for teachers</span></div>
					</div>

					<div class="mmad-card">
						<h3>Setup checklist <?php if ( $todo ) : ?><span class="mmad-badge"><?php echo (int) $todo; ?> to do</span><?php endif; ?></h3>
						<div style="margin-top:8px">
						<?php foreach ( $checks as $c ) : ?>
							<div class="mmad-check">
								<span class="mmad-dot <?php echo $c[0] ? 'ok' : ''; ?>"><?php echo $c[0] ? '&#10003;' : '!'; ?></span>
								<div><?php echo esc_html( $c[1] ); ?><?php if ( ! $c[0] ) : ?><small><?php echo esc_html( $c[2] ); ?></small><?php endif; ?></div>
							</div>
						<?php endforeach; ?>
						</div>
					</div>
				</section>

				<?php foreach ( $fields as $tab => $groups ) : ?>
				<section class="mmad-tab" data-pane="<?php echo esc_attr( $tab ); ?>">
					<?php if ( 'freebie' === $tab ) : ?><h2 class="hello">Freebie Table</h2><?php elseif ( 'rooms' === $tab ) : ?><h2 class="hello">Rooms and links</h2><?php else : ?><h2 class="hello">Pictures and videos</h2><?php endif; ?>
					<?php foreach ( $groups as $title => $items ) : ?>
					<div class="mmad-card">
						<h3><?php echo esc_html( $title ); ?></h3>
						<?php if ( 'freebie' === $tab ) : ?><p class="mmad-sub">Paste a Google Drive link. Teachers need a free account to download, and the real Drive link never shows on the page.</p><?php endif; ?>
						<?php foreach ( $items as $k => $meta ) : ?>
							<div class="mmad-field">
								<label for="mmth_<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $meta[0] ); ?></label>
								<input type="text" id="mmth_<?php echo esc_attr( $k ); ?>" name="mmth_settings[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( isset( $o[ $k ] ) ? $o[ $k ] : '' ); ?>">
								<?php if ( $meta[1] ) : ?><small><?php echo esc_html( $meta[1] ); ?></small><?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
					<?php endforeach; ?>
				</section>
				<?php endforeach; ?>

				<?php
				// Keep any saved value that has no field on this screen, so saving never wipes it.
				$shown = array( 'live', 'daily_live' );
				foreach ( $fields as $groups ) { foreach ( $groups as $items ) { $shown = array_merge( $shown, array_keys( $items ) ); } }
				foreach ( mmth_defaults() as $k => $d ) {
					if ( ! in_array( $k, $shown, true ) ) {
						echo '<input type="hidden" name="mmth_settings[' . esc_attr( $k ) . ']" value="' . esc_attr( isset( $o[ $k ] ) ? $o[ $k ] : '' ) . '">';
					}
				}
				?>

				<div class="mmad-save">
					<button type="submit" class="btn save">Save changes</button>
					<span>Changes show on the site right away. If something looks old, use Purge SG Cache in the top bar.</span>
				</div>
			</form>
		</div>

		<script>
		(function () {
			var root = document.getElementById('mmad');
			var tabs = root.querySelectorAll('.mmad-tabs button');
			var panes = root.querySelectorAll('.mmad-tab');
			function open(k) {
				var found = false;
				tabs.forEach(function (b) { var on = b.getAttribute('data-tab') === k; b.classList.toggle('on', on); if (on) found = true; });
				if (!found) { k = 'dash'; tabs[0].classList.add('on'); }
				panes.forEach(function (p) { p.classList.toggle('on', p.getAttribute('data-pane') === k); });
				try { history.replaceState(null, '', '#' + k); } catch (e) {}
			}
			tabs.forEach(function (b) { b.addEventListener('click', function () { open(b.getAttribute('data-tab')); }); });
			open((location.hash || '#dash').slice(1));
		})();
		</script>
	</div>
	<?php
}
