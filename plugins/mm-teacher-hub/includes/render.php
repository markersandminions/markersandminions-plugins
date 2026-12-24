<?php
/**
 * Markup for the hub page and the My Tools tab.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmth_first_name() {
	$u = wp_get_current_user();
	if ( ! $u || ! $u->ID ) {
		return '';
	}
	$n = $u->first_name ? $u->first_name : $u->display_name;
	return strlen( $n ) > 2 && $n === strtoupper( $n ) ? ucwords( strtolower( $n ) ) : $n;
}

function mmth_render_hub( $view ) {
	$rooms   = mmth_rooms();
	$is_sub  = 'subscriber' === $view;
	$visitor = 'visitor' === $view;
	$name    = mmth_first_name();
	$trial   = mmth_link( 'url_trial' );
	$tiles   = mmth_tiles();
	$data   = array();
	$joined = mmth_joined_rooms( get_current_user_id() );
	foreach ( $rooms as $k => $r ) {
		$data[ $k ] = array(
			'k'      => $r['label'],
			't'      => $r['title'],
			'd'      => $r['desc'],
			'li'     => $r['items'],
			'cta'    => $r['cta'],
			'link'   => $r['link'],
			'demo'   => $r['demo'],
			'img'    => isset( $r['image'] ) ? $r['image'] : '',
			'tier'   => $r['tier'],
			'locked' => ! $is_sub && 'sub' === $r['tier'],
			'days'   => isset( $r['days'] ) ? $r['days'] : array(),
			'form'   => $visitor && 'ts' !== $r['tier'],
			'join'   => ( ! $visitor && in_array( $k, array( 'fivebm', 'fivemath' ), true ) ),
			'joined' => ( ! $visitor && in_array( $k, $joined, true ) ),
		);
		if ( 'freebies' === $k ) {
			$data[ $k ]['pick'] = (string) mmth_opt( 'freebie_1_title' );
		}
		if ( ! $visitor && 'freebies' === $k ) {
			$data[ $k ]['files'] = mmth_freebies_for_page();
		}
		if ( ! $visitor && 'office' === $k && function_exists( 'mmth_daily_shelf' ) ) {
			$shelf = mmth_daily_shelf();
			if ( $shelf ) {
				$data[ $k ]['shelf'] = $shelf;
			}
		}
		if ( $visitor && 'office' === $k ) {
			$data[ $k ]['cta'] = 'Make my account';
		}
		if ( $visitor && 'sub' === $r['tier'] ) {
			$data[ $k ]['cta'] = 'Make my account';
		}
		if ( $visitor && 'freebies' === $k ) {
			$data[ $k ]['cta'] = 'Send me the freebie';
		}
		if ( $visitor && 'office' === $k ) {
			$data[ $k ]['cta']  = 'Make my account';
			$data[ $k ]['desc'] = 'Sign in, or make an account to keep your grade and downloads in one place.';
		}
	}
	ob_start();
	?>
	<div class="mmth" data-trial="<?php echo esc_url( $trial ); ?>" data-visitor="<?php echo $visitor ? '1' : '0'; ?>" data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-login="<?php echo esc_url( mmth_link( 'url_account' ) ); ?>" data-sub="<?php echo $is_sub ? '1' : '0'; ?>" data-grade="<?php echo esc_attr( (string) get_user_meta( get_current_user_id(), 'mmth_grade', true ) ); ?>" data-preview="<?php echo ( $visitor && current_user_can( 'manage_woocommerce' ) ) ? '1' : '0'; ?>">
		<?php if ( current_user_can( 'manage_woocommerce' ) ) : ?>
			<div class="mmth-admin">
				Admin preview<?php echo mmth_opt( 'live' ) ? '' : ' (not live yet, only admins can see this)'; ?>.
				Seeing it as: <strong><?php echo $visitor ? 'a visitor who is not logged in' : ( $is_sub ? 'a subscriber' : 'a free account' ); ?></strong>.
				Switch to:
				<?php foreach ( array( 'visitor' => 'visitor', 'free' => 'free account', 'subscriber' => 'subscriber' ) as $vk => $vl ) : if ( $vk === $view ) { continue; } ?>
					<a href="<?php echo esc_url( add_query_arg( 'mmth_view', $vk ) ); ?>"><?php echo esc_html( $vl ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<section class="mmth-hero">
			<h1>Come on in<?php echo $name && ! $visitor ? ', ' . esc_html( $name ) : ''; ?>. What do you need today?</h1>
			<div class="mmth-sub"><p>Step into any room and try something out.</p>
			<div class="mmth-pass" aria-live="polite"><b>Hall pass: <em>0</em> of <?php echo count( array_intersect_key( $tiles, $rooms ) ); ?> rooms</b><span aria-hidden="true"><?php foreach ( $tiles as $rk => $rv ) { echo empty( $rooms[ $rk ] ) ? '' : '<i data-p="' . esc_attr( $rk ) . '"></i>'; } ?></span></div></div>
		</section>

		<section class="mmth-rooms" aria-label="Rooms">
			<?php foreach ( $tiles as $rk => $t ) : if ( empty( $rooms[ $rk ] ) ) { continue; } $locked = $data[ $rk ]['locked']; ?>
				<button type="button" class="mmth-tile<?php echo $locked ? ' is-locked' : ''; ?>" data-open="<?php echo esc_attr( $rk ); ?>">
					<span class="art"><?php echo mmth_tile_svg( $rk, $t ); // phpcs:ignore -- static drawing. ?><span class="star" aria-hidden="true">&#9733;</span></span>
					<span class="n"><?php echo esc_html( $rooms[ $rk ]['label'] ); ?></span>
					<span class="s"><?php echo $t[1]; // phpcs:ignore -- static text in building.php. ?></span>
					<span class="tag"><?php echo $locked ? 'Try a sample' : ( 'ts' === $rooms[ $rk ]['tier'] ? 'Membership' : 'Open' ); ?></span>
				</button>
			<?php endforeach; ?>
		</section>

		<section>
			<div class="mmth-modal" id="mmth-modal" hidden>
				<div class="mmth-modal-bg" data-close></div>
				<aside class="mmth-panel" id="mmth-panel" role="dialog" aria-modal="true" aria-label="Room details" tabindex="-1"></aside>
			</div>
		</section>

		<?php if ( ! $is_sub ) : ?>
		<section class="mmth-row mmth-keys">
			<div class="mmth-key">
				<h3>Open with an account</h3>
				<p>Give me your email and these are yours, no card needed.</p>
				<div><?php foreach ( $tiles as $rk => $rv ) { if ( ! empty( $rooms[ $rk ] ) && 'free' === $rooms[ $rk ]['tier'] ) { echo '<button type="button" data-open="' . esc_attr( $rk ) . '">' . esc_html( $rooms[ $rk ]['label'] ) . '</button>'; } } ?></div>
				<?php if ( $visitor ) : ?><button type="button" class="mmth-btn" data-open="freebies">Make my account</button><?php endif; ?>
			</div>
			<div class="mmth-key s">
				<h3>Open with the subscription</h3>
				<p>Everything for your grade, plus the planner, centers and board tools.</p>
				<div><?php foreach ( $tiles as $rk => $rv ) { if ( ! empty( $rooms[ $rk ] ) && 'sub' === $rooms[ $rk ]['tier'] ) { echo '<button type="button" data-open="' . esc_attr( $rk ) . '">' . esc_html( $rooms[ $rk ]['label'] ) . '</button>'; } } ?></div>
				<?php if ( $trial ) : ?><a class="mmth-btn" href="<?php echo esc_url( $trial ); ?>">Try it free for 3 days</a><?php endif; ?>
			</div>
		</section>
		<?php endif; ?>

		<style>.mmth button.mmth-btn,.mmth .mmth-btn{border-radius:999px;cursor:pointer}.mmth .mmth-hero p{max-width:none}</style>
        <script type="application/json" id="mmth-data"><?php echo wp_json_encode( $data ); ?></script>
	</div>
	<?php
	return ob_get_clean();
}

/** Small line icons for the My Tools cards. */
function mmth_icon( $name ) {
	$p = array(
		'Member Library'    => '<path d="M5 4h4v16H5zM10 4h4v16h-4zM15.5 5l3.6-.9 3.4 15.5-3.6.9z"/>',
		'Center Builder'    => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><path d="M16.5 13v7M13 16.5h7"/>',
		'Editing Practice'  => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M13 7l4 4"/>',
		'Weekly Planner'    => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'Pacing Planner'    => '<circle cx="12" cy="13" r="7.5"/><path d="M12 9v4l3 2M9 2.5h6"/>',
		'Classroom Display' => '<rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M8 20h8M12 16v4"/>',
		'Freebie Table'     => '<rect x="4" y="9" width="16" height="11" rx="1.5"/><path d="M3 9h18v-3H3zM12 6v14M12 6c-2-3.5-6-3-5 0M12 6c2-3.5 6-3 5 0"/>',
	);
	$d = isset( $p[ $name ] ) ? $p[ $name ] : '<circle cx="12" cy="12" r="8"/>';
	return '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
}

function mmth_render_my_tools( $view ) {
	$is_sub = 'subscriber' === $view;
	$trial  = mmth_link( 'url_trial' );
	$page   = (int) get_option( 'mmth_page_id' );
	ob_start();
	?>
	<div class="mmth mmth-tools">
		<?php if ( current_user_can( 'manage_woocommerce' ) && ! mmth_opt( 'live' ) ) : ?>
			<div class="mmth-admin">Admin preview. Teachers can't see this tab until you tick Go live.
				<a href="<?php echo esc_url( add_query_arg( 'mmth_view', $is_sub ? 'free' : 'subscriber' ) ); ?>">Switch to <?php echo $is_sub ? 'free account' : 'subscriber'; ?> view</a></div>
		<?php endif; ?>
		<p class="mmth-intro">Every tool that comes with your account, in one place.</p>
		<?php if ( ! $is_sub && $trial ) : ?>
			<div class="mmth-trialbar">
				<div><strong>These tools come with the subscription.</strong> Try them all free for 3 days.</div>
				<a class="mmth-btn" href="<?php echo esc_url( $trial ); ?>">Start a free trial</a>
			</div>
		<?php endif; ?>
		<div class="mmth-cards">
			<?php foreach ( mmth_tools() as $t ) :
				$locked = ! $is_sub && 'sub' === $t['tier'];
				$href   = $locked ? '' : $t['link']; ?>
				<div class="mmth-card<?php echo $locked ? ' is-locked' : ''; ?>">
					<?php if ( $href ) : ?><a class="mmth-shot" href="<?php echo esc_url( $href ); ?>"><?php else : ?><div class="mmth-shot"><?php endif; ?>
						<?php if ( $t['image'] ) : ?>
							<img src="<?php echo esc_url( $t['image'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" loading="lazy">
						<?php else : ?>
							<span class="mmth-shot-icon" aria-hidden="true"><?php echo mmth_icon( $t['name'] ); // Static SVG. ?></span>
						<?php endif; ?>
						<span class="mmth-chip <?php echo ( 'free' === $t['tier'] || 'daily' === $t['tier'] ) ? 'c-free' : ( $locked ? 'c-sub' : 'c-open' ); ?>"><?php
							if ( 'daily' === $t['tier'] ) {
								echo 'Daily tool';
							} elseif ( 'free' === $t['tier'] ) {
								echo 'Free';
							} elseif ( $locked ) {
								echo '<svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg> Subscribers';
							} else {
								echo 'Included';
							}
						?></span>
					<?php echo $href ? '</a>' : '</div>'; ?>
					<div class="mmth-card-body">
						<h3><?php if ( $href ) : ?><a href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $t['name'] ); ?></a><?php else : echo esc_html( $t['name'] ); endif; ?></h3>
						<p><?php echo esc_html( $t['desc'] ); ?></p>
						<?php if ( $href || $t['demo'] ) : ?>
						<div class="mmth-actions">
							<?php if ( $href ) : ?><a class="mmth-link" href="<?php echo esc_url( $href ); ?>">Open <?php echo esc_html( $t['name'] ); ?> &rarr;</a><?php endif; ?>
							<?php if ( $t['demo'] ) : ?><a class="mmth-link soft" href="<?php echo esc_url( $t['demo'] ); ?>" target="_blank" rel="noopener">&#9654; Watch how</a><?php endif; ?>
						</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( $page && ( 'publish' === get_post_status( $page ) || current_user_can( 'manage_woocommerce' ) ) ) : ?>
			<p class="mmth-hublink"><a href="<?php echo esc_url( get_permalink( $page ) ); ?>">Walk through the MM Teacher Hub</a></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
