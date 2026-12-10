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
	return $u->first_name ? $u->first_name : $u->display_name;
}

/** One room on the floor plan: a clickable group with its furniture, plaque and badge. */
function mmth_room_svg( $key, $room, $locked, $x, $y, $w, $h, $floor, $furniture ) {
	$cx    = $x + $w / 2;
	$plq_y = $y + ( $y < 200 ? 116 : 98 );
	$badge = 'free' === $room['tier']
		? array( 'FREE', '#D6F0EC', '#145252', 54 )
		: array( $locked ? 'SUBSCRIBERS' : 'OPEN', $locked ? '#F8D3DD' : '#D6F0EC', $locked ? '#B4566F' : '#145252', $locked ? 94 : 54 );
	$pw = min( $w - 14, max( 140, strlen( $room['label'] ) * 11 + 30 ) );
	ob_start();
	?>
	<g class="mmth-room<?php echo $locked ? ' is-locked' : ''; ?>" data-room="<?php echo esc_attr( $key ); ?>" role="button" tabindex="0" aria-label="<?php echo esc_attr( $room['label'] . ( $locked ? ', for subscribers' : '' ) ); ?>">
		<rect class="fl" x="<?php echo $x; ?>" y="<?php echo $y; ?>" width="<?php echo $w; ?>" height="<?php echo $h; ?>" fill="url(#mmth-<?php echo esc_attr( $floor ); ?>)"/>
		<?php echo $furniture; // Static SVG written in this file. ?>
		<rect class="hl" x="<?php echo $x + 1.5; ?>" y="<?php echo $y + 1.5; ?>" width="<?php echo $w - 3; ?>" height="<?php echo $h - 3; ?>"/>
		<g filter="url(#mmth-sh)"><rect x="<?php echo $cx - $pw / 2; ?>" y="<?php echo $plq_y; ?>" width="<?php echo $pw; ?>" height="30" rx="6" fill="#fff" stroke="#145252" stroke-width="2"/></g>
		<text x="<?php echo $cx; ?>" y="<?php echo $plq_y + 20; ?>" text-anchor="middle" class="plq"><?php echo esc_html( strtoupper( $room['label'] ) ); ?></text>
		<text x="<?php echo $cx; ?>" y="<?php echo $plq_y + 46; ?>" text-anchor="middle" class="sub"><?php echo esc_html( $room['sub'] ); ?></text>
		<g class="lk"><rect x="<?php echo $cx - $badge[3] / 2; ?>" y="<?php echo $plq_y + 56; ?>" width="<?php echo $badge[3]; ?>" height="20" rx="10" fill="<?php echo $badge[1]; ?>"/><text x="<?php echo $cx; ?>" y="<?php echo $plq_y + 70; ?>" text-anchor="middle" fill="<?php echo $badge[2]; ?>"><?php echo esc_html( $badge[0] ); ?></text></g>
	</g>
	<?php
	return ob_get_clean();
}

function mmth_furniture() {
	return array(
		'library'   => '<rect x="48" y="54" width="234" height="16" rx="2" fill="#8E6A43"/><rect x="51" y="56" width="228" height="12" fill="url(#mmth-books)"/>
			<rect x="48" y="80" width="150" height="16" rx="2" fill="#8E6A43"/><rect x="51" y="82" width="144" height="12" fill="url(#mmth-books)"/>
			<ellipse cx="230" cy="122" rx="44" ry="20" fill="#F8D3DD" stroke="#DE8199" stroke-width="2"/><ellipse cx="230" cy="122" rx="28" ry="11" fill="none" stroke="#fff" stroke-width="2"/>
			<rect x="62" y="108" width="34" height="30" rx="9" fill="#397E83" filter="url(#mmth-sh)"/><rect x="68" y="114" width="22" height="18" rx="5" fill="#5A9A9E"/>
			<circle cx="132" cy="124" r="11" fill="#7FB77E"/><circle cx="132" cy="124" r="5" fill="#5E9A5D"/>',
		'copy'      => '<g filter="url(#mmth-sh)"><rect x="318" y="56" width="74" height="56" rx="6" fill="#E9EEEE" stroke="#8C9696" stroke-width="2"/></g>
			<rect x="326" y="62" width="58" height="14" rx="3" fill="#5F6E6E"/><rect x="330" y="65" width="22" height="8" rx="2" fill="#8FD0C7"/><circle cx="372" cy="69" r="3" fill="#DE8199"/>
			<rect x="330" y="84" width="50" height="8" rx="2" fill="#fff" stroke="#C9D1D1"/><rect x="330" y="96" width="50" height="8" rx="2" fill="#fff" stroke="#C9D1D1"/>
			<g filter="url(#mmth-sh)"><rect x="412" y="58" width="168" height="62" rx="6" fill="#D9C2A0"/></g>
			<rect x="424" y="68" width="38" height="44" rx="2" fill="#fff" stroke="#9BC9C3" stroke-width="1.5"/><path d="M430 78h26M430 86h26M430 94h18" stroke="#9BC9C3" stroke-width="2"/>
			<g transform="rotate(4 495 88)"><rect x="476" y="66" width="38" height="44" rx="2" fill="#fff" stroke="#DE8199" stroke-width="1.5"/><path d="M482 76h26M482 84h26M482 92h20" stroke="#F2B6C6" stroke-width="2"/></g>
			<g transform="rotate(-3 547 90)"><rect x="528" y="68" width="38" height="44" rx="2" fill="#fff" stroke="#E9A23B" stroke-width="1.5"/><path d="M534 78h26M534 86h26M534 94h14" stroke="#F4D08A" stroke-width="2"/></g>
			<text x="496" y="135" text-anchor="middle" class="tiny">3 SUPPORT LEVELS</text>',
		'planning'  => '<g fill="#397E83"><rect x="672" y="56" width="22" height="14" rx="5"/><rect x="672" y="122" width="22" height="14" rx="5"/><rect x="634" y="85" width="14" height="22" rx="5"/><rect x="718" y="85" width="14" height="22" rx="5"/></g>
			<g filter="url(#mmth-sh)"><circle cx="683" cy="96" r="32" fill="#D9C2A0"/></g>
			<rect x="668" y="86" width="30" height="20" rx="2" fill="#5F6E6E"/><rect x="671" y="89" width="24" height="14" fill="#BFE3DF"/>
			<rect x="702" y="76" width="16" height="20" rx="1" fill="#fff" stroke="#C9C1B3" transform="rotate(10 710 86)"/>
			<g filter="url(#mmth-sh)"><rect x="770" y="54" width="82" height="70" rx="4" fill="#fff" stroke="#145252" stroke-width="2"/></g>
			<rect x="770" y="54" width="82" height="14" rx="3" fill="#DE8199"/>
			<g fill="#EAF5F3"><rect x="776" y="74" width="12" height="10"/><rect x="792" y="74" width="12" height="10"/><rect x="808" y="74" width="12" height="10"/><rect x="824" y="74" width="12" height="10"/>
			<rect x="776" y="88" width="12" height="10"/><rect x="792" y="88" width="12" height="10" fill="#F6C95E"/><rect x="808" y="88" width="12" height="10"/><rect x="824" y="88" width="12" height="10"/>
			<rect x="776" y="102" width="12" height="10"/><rect x="792" y="102" width="12" height="10"/><rect x="808" y="102" width="12" height="10"/><rect x="824" y="102" width="12" height="10" fill="#F6C95E"/></g>',
		'office'    => '<g filter="url(#mmth-sh)"><path d="M56 330h126v20H76v42H56Z" fill="#D9C2A0"/></g>
			<path d="M120 340a7 7 0 0 1 14 0Z" fill="#F6C95E" stroke="#8A5A12" stroke-width="1.2"/>
			<rect x="90" y="334" width="16" height="12" rx="1" fill="#fff" stroke="#C9C1B3"/><rect x="150" y="333" width="22" height="13" rx="2" fill="#5F6E6E"/>
			<circle cx="104" cy="372" r="9" fill="#397E83"/>
			<rect x="222" y="326" width="58" height="40" rx="3" fill="#C99E6E" stroke="#8E6A43" stroke-width="3"/><rect x="230" y="333" width="16" height="14" fill="#FFF1A8" transform="rotate(-5 238 340)"/><rect x="254" y="336" width="16" height="14" fill="#D6F0EC" transform="rotate(4 262 343)"/>
			<circle cx="276" cy="476" r="12" fill="#7FB77E"/><circle cx="276" cy="476" r="5" fill="#5E9A5D"/>',
		'freebies'  => '<g filter="url(#mmth-sh)"><rect x="370" y="334" width="160" height="58" rx="8" fill="#D9C2A0"/></g>
			<rect x="384" y="342" width="24" height="30" rx="1" fill="#fff" stroke="#C9C1B3" transform="rotate(-12 396 357)"/>
			<rect x="402" y="344" width="24" height="30" rx="1" fill="#fff" stroke="#C9C1B3" transform="rotate(-2 414 359)"/>
			<rect x="420" y="342" width="24" height="30" rx="1" fill="#FDF0F2" stroke="#DE8199" transform="rotate(9 432 357)"/>
			<g filter="url(#mmth-sh)"><path d="M478 350h40v26h-40Z" fill="#DE8199"/></g>
			<text x="498" y="367" text-anchor="middle" class="tag">FREE</text>
			<circle cx="380" cy="404" r="5" fill="#F6C95E"/><circle cx="394" cy="404" r="5" fill="#DE8199"/><circle cx="408" cy="404" r="5" fill="#397E83"/>',
		'classroom' => '<rect x="614" y="318" width="150" height="10" rx="2" fill="#1F2A2A"/><rect x="618" y="320" width="142" height="6" fill="#2F4A47"/>
			<g fill="#fff" stroke="#8CBDB7" stroke-width="1.5" filter="url(#mmth-sh)">
			<rect x="624" y="344" width="28" height="18" rx="2"/><rect x="664" y="344" width="28" height="18" rx="2"/><rect x="704" y="344" width="28" height="18" rx="2"/><rect x="744" y="344" width="28" height="18" rx="2"/>
			<rect x="624" y="374" width="28" height="18" rx="2"/><rect x="664" y="374" width="28" height="18" rx="2"/><rect x="704" y="374" width="28" height="18" rx="2"/><rect x="744" y="374" width="28" height="18" rx="2"/></g>
			<g fill="#DE8199"><circle cx="638" cy="367" r="4"/><circle cx="678" cy="367" r="4"/><circle cx="718" cy="367" r="4"/><circle cx="758" cy="367" r="4"/><circle cx="638" cy="397" r="4"/><circle cx="678" cy="397" r="4"/><circle cx="718" cy="397" r="4"/><circle cx="758" cy="397" r="4"/></g>
			<g filter="url(#mmth-sh)"><rect x="800" y="372" width="44" height="24" rx="3" fill="#D9C2A0"/></g>',
	);
}

function mmth_five_furniture( $x, $y, $w, $accent, $dark, $tint ) {
	$out = '';
	$cw  = 40;
	$gap = ( $w - 40 - 5 * $cw ) / 4;
	$rot = array( -4, 3, -2, 4, -3 );
	for ( $i = 0; $i < 5; $i++ ) {
		$cx   = $x + 20 + $i * ( $cw + $gap );
		$out .= '<g transform="rotate(' . $rot[ $i ] . ' ' . ( $cx + $cw / 2 ) . ' ' . ( $y + 52 ) . ')"><g filter="url(#mmth-sh)"><rect x="' . $cx . '" y="' . ( $y + 18 ) . '" width="' . $cw . '" height="68" rx="4" fill="#fff" stroke="' . $dark . '" stroke-width="2"/></g>'
			. '<rect x="' . $cx . '" y="' . ( $y + 18 ) . '" width="' . $cw . '" height="17" rx="3" fill="' . $accent . '"/>'
			. '<text x="' . ( $cx + $cw / 2 ) . '" y="' . ( $y + 30 ) . '" text-anchor="middle" class="tag" style="font-size:8px">DAY ' . ( $i + 1 ) . '</text>'
			. '<rect x="' . ( $cx + 7 ) . '" y="' . ( $y + 44 ) . '" width="26" height="4" rx="2" fill="' . $tint . '"/><rect x="' . ( $cx + 7 ) . '" y="' . ( $y + 54 ) . '" width="26" height="4" rx="2" fill="' . $tint . '"/><rect x="' . ( $cx + 7 ) . '" y="' . ( $y + 64 ) . '" width="16" height="4" rx="2" fill="' . $tint . '"/></g>';
	}
	return $out;
}

function mmth_dsr_furniture( $x, $y ) {
	$o = '<g filter="url(#mmth-sh)"><rect x="' . ( $x + 60 ) . '" y="' . ( $y + 16 ) . '" width="160" height="74" rx="6" fill="#fff" stroke="#145252" stroke-width="2"/></g>'
		. '<rect x="' . ( $x + 60 ) . '" y="' . ( $y + 16 ) . '" width="160" height="14" rx="3" fill="#397E83"/>';
	foreach ( array( 0, 1, 2 ) as $k ) {
		$o .= '<rect x="' . ( $x + 70 + $k * 48 ) . '" y="' . ( $y + 38 ) . '" width="42" height="16" rx="4" fill="#fff" stroke="#397E83" stroke-width="1.6"/><path d="M' . ( $x + 98 + $k * 48 ) . ' ' . ( $y + 44 ) . 'h8l-4 5z" fill="#397E83"/>';
	}
	$cols = array( '#397E83', '#ED758A', '#E9A23B', '#7FB77E', '#77CDD0' );
	foreach ( $cols as $k => $c ) {
		$o .= '<circle cx="' . ( $x + 78 + $k * 30 ) . '" cy="' . ( $y + 72 ) . '" r="7" fill="' . $c . '"/>';
	}
	return $o;
}

function mmth_render_hub( $view ) {
	$rooms   = mmth_rooms();
	$is_sub  = 'subscriber' === $view;
	$visitor = 'visitor' === $view;
	$name    = mmth_first_name();
	$trial   = mmth_link( 'url_trial' );
	$lounge  = mmth_link( 'url_lounge' );
	$f       = mmth_furniture();
	$layout  = array(
		'library'   => array( 30, 40, 270, 210, 'wood' ),
		'copy'      => array( 300, 40, 300, 210, 'tile' ),
		'planning'  => array( 600, 40, 270, 210, 'carpetP' ),
		'office'    => array( 30, 310, 270, 190, 'carpetM' ),
		'freebies'  => array( 300, 310, 300, 190, 'carpetY' ),
		'classroom' => array( 600, 310, 270, 190, 'tile' ),
		'fivebm'    => array( 30, 560, 280, 180, 'carpetM' ),
		'dsr'       => array( 310, 560, 280, 180, 'carpetY' ),
		'fivemath'  => array( 590, 560, 280, 180, 'carpetP' ),
	);
	$f['fivebm']   = mmth_five_furniture( 30, 560, 280, '#397E83', '#145252', '#BFE3DF' );
	$f['dsr']      = mmth_dsr_furniture( 310, 560 );
	$f['fivemath'] = mmth_five_furniture( 590, 560, 280, '#DE8199', '#B4566F', '#F2C9D4' );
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
			'form'   => $visitor,
			'join'   => ( ! $visitor && in_array( $k, array( 'fivebm', 'fivemath' ), true ) ),
			'joined' => ( ! $visitor && in_array( $k, $joined, true ) ),
		);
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
			$data[ $k ]['cta'] = 'Create my free account';
		}
		if ( $visitor && 'sub' === $r['tier'] ) {
			$data[ $k ]['cta'] = 'Create my free account';
		}
		if ( $visitor && 'freebies' === $k ) {
			$data[ $k ]['cta'] = 'Send me the freebie';
		}
		if ( $visitor && 'office' === $k ) {
			$data[ $k ]['cta']  = 'Create my free account';
			$data[ $k ]['desc'] = 'Sign in, or create a free account to keep your grade and downloads in one place.';
		}
	}
	ob_start();
	?>
	<div class="mmth" data-trial="<?php echo esc_url( $trial ); ?>" data-visitor="<?php echo $visitor ? '1' : '0'; ?>" data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-login="<?php echo esc_url( mmth_link( 'url_account' ) ); ?>" data-preview="<?php echo ( $visitor && current_user_can( 'manage_woocommerce' ) ) ? '1' : '0'; ?>">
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

		<?php
        $first_file = '';
        if ( ! $visitor && function_exists( 'mmth_freebies_for_page' ) ) {
            $ff = mmth_freebies_for_page();
            if ( ! empty( $ff[0]['title'] ) ) { $first_file = $ff[0]['title']; }
        }
        ?>
        <section class="mmth-hero">
            <div>
                
                <h1>Come on in<?php echo $name ? ', ' . esc_html( $name ) : ''; ?>. Every tool has <span class="hi">its own room</span>.</h1>
                <?php if ( $is_sub ) : ?>
                    <p>Tap any room on the floor plan to see what is inside and step in. If you are not sure where to begin, the Planning Table is the quickest way to start your week.</p>
                <?php else : ?>
                    <p>Tap any room on the floor plan to see what is inside and step in. A free account opens the Front Office, the Freebie Table, both Five Days rooms and a free week of Daily Spiral Review, and the subscription opens the Library, Copy Room, Planning Table and Classroom.</p>
                <?php endif; ?>
                <div class="mmth-cta" data-startroom="<?php echo $is_sub ? 'planning' : 'freebies'; ?>">
                    <?php if ( $is_sub ) : ?>
                        <a class="mmth-btn" href="<?php echo esc_url( $rooms['planning']['link'] ); ?>">Plan my week</a>
                    <?php else : ?>
                        <button type="button" class="mmth-btn" data-open="freebies"><?php echo $visitor ? 'Create my free account' : "Grab this month's freebie"; ?></button>
                        <?php if ( $trial ) : ?><a class="mmth-btn line" href="<?php echo esc_url( $trial ); ?>">Start a free trial</a><?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <nav class="mmth-roomlist" aria-label="All rooms">
            <?php foreach ( $layout as $rk => $rv ) : if ( empty( $rooms[ $rk ] ) ) { continue; } $rr = $rooms[ $rk ]; $locked = ( 'sub' === $rr['tier'] && ! $is_sub ); ?>
                <button type="button" class="mmth-rl<?php echo $locked ? ' is-locked' : ''; ?>" data-open="<?php echo esc_attr( $rk ); ?>">
                    <span class="n"><?php echo esc_html( $rr['label'] ); ?></span>
                    <span class="s"><?php echo esc_html( $rr['sub'] ); ?></span>
                    <span class="b"><?php echo $is_sub ? 'Open to you' : ( 'sub' === $rr['tier'] ? 'Subscribers' : 'Free' ); ?></span>
                </button>
            <?php endforeach; ?>
        </nav>

		<section class="mmth-grid">
			<div class="mmth-plan" id="mmth-plan">
				<div class="mmth-planhead">
					<div class="o">First floor</div>
					<div class="mmth-legend"><span><i style="background:#D6F0EC"></i><?php echo $is_sub ? 'Open to you' : 'Free'; ?></span><?php if ( ! $is_sub ) : ?><span><i style="background:#F8D3DD"></i>Subscribers</span><?php endif; ?></div>
				</div>
				<p class="mmth-tap"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true"><path d="M5 3l14 8-6 1.8L10.4 19z"/></svg> <strong>Click any room</strong> to see what is inside and step in.</p>
				<svg class="mmth-map mmth-hint" viewBox="0 0 900 780" role="group" aria-label="Floor plan of the MM Teacher Hub, one room for each tool">
					<defs>
						<pattern id="mmth-wood" width="60" height="16" patternUnits="userSpaceOnUse"><rect width="60" height="16" fill="#F5E7D2"/><path d="M0 15.5H60M38 0V16" stroke="#E8D3B4" stroke-width="1.2"/></pattern>
						<pattern id="mmth-tile" width="22" height="22" patternUnits="userSpaceOnUse"><rect width="22" height="22" fill="#E6F4F1"/><path d="M22 0H0V22" fill="none" stroke="#CFE6E2" stroke-width="1.2"/></pattern>
						<pattern id="mmth-carpetP" width="10" height="10" patternUnits="userSpaceOnUse"><rect width="10" height="10" fill="#FBE4EA"/><circle cx="5" cy="5" r="1" fill="#F2C9D4"/></pattern>
						<pattern id="mmth-carpetY" width="10" height="10" patternUnits="userSpaceOnUse"><rect width="10" height="10" fill="#FFF3D3"/><circle cx="5" cy="5" r="1" fill="#F4DFA5"/></pattern>
						<pattern id="mmth-carpetM" width="12" height="12" patternUnits="userSpaceOnUse"><rect width="12" height="12" fill="#E3F2EF"/><path d="M0 12L12 0" stroke="#D1E8E3" stroke-width="1.2"/></pattern>
						<pattern id="mmth-hall" width="30" height="30" patternUnits="userSpaceOnUse"><rect width="30" height="30" fill="#F7F3EC"/><rect width="15" height="15" fill="#EFE8DC"/><rect x="15" y="15" width="15" height="15" fill="#EFE8DC"/></pattern>
						<pattern id="mmth-books" width="26" height="14" patternUnits="userSpaceOnUse"><rect width="5" height="14" fill="#DE8199"/><rect x="5" y="2" width="4" height="12" fill="#397E83"/><rect x="9" width="6" height="14" fill="#F6C95E"/><rect x="15" y="3" width="4" height="11" fill="#145252"/><rect x="19" y="1" width="5" height="13" fill="#E9A23B"/></pattern>
						<pattern id="mmth-lockers" width="16" height="12" patternUnits="userSpaceOnUse"><rect x=".5" y=".5" width="15" height="11" fill="#BFDCD8" stroke="#8CBDB7"/><path d="M4 3h8M4 5h8" stroke="#8CBDB7" stroke-width=".8"/></pattern>
						<filter id="mmth-sh" x="-10%" y="-10%" width="120%" height="130%"><feDropShadow dx="0" dy="2" stdDeviation="1.5" flood-color="#145252" flood-opacity=".25"/></filter>
					</defs>

					<rect x="30" y="250" width="840" height="60" fill="url(#mmth-hall)"/>
					<g fill="url(#mmth-lockers)">
						<rect x="40" y="252" width="192" height="12"/><rect x="296" y="252" width="236" height="12"/><rect x="596" y="252" width="200" height="12"/>
						<rect x="40" y="296" width="182" height="12"/><rect x="286" y="296" width="236" height="12"/><rect x="586" y="296" width="206" height="12"/>
					</g>
					<path d="M70 280H860" stroke="#E2D8C8" stroke-width="2" stroke-dasharray="10 10"/>
					<text x="470" y="285" text-anchor="middle" class="hallname">MAIN HALLWAY</text>
					<rect x="30" y="500" width="840" height="60" fill="url(#mmth-hall)"/>
					<path d="M70 530H860" stroke="#E2D8C8" stroke-width="2" stroke-dasharray="10 10"/>
					<text x="470" y="535" text-anchor="middle" class="hallname">FREE WING: OPEN TO EVERYONE</text>

					<?php
					foreach ( $layout as $k => $l ) {
						if ( isset( $rooms[ $k ] ) ) {
							echo mmth_room_svg( $k, $rooms[ $k ], $data[ $k ]['locked'], $l[0], $l[1], $l[2], $l[3], $l[4], isset( $f[ $k ] ) ? $f[ $k ] : '' ); // phpcs:ignore
						}
					}
					?>

					<g fill="none" stroke="#397E83" stroke-width="4.5" stroke-linecap="square">
						<rect x="30" y="40" width="840" height="460"/>
						<line x1="300" y1="40" x2="300" y2="250"/><line x1="600" y1="40" x2="600" y2="250"/>
						<line x1="300" y1="310" x2="300" y2="500"/><line x1="600" y1="310" x2="600" y2="500"/>
						<path d="M30 250H240M285 250H540M585 250H805M850 250H870"/>
						<path d="M30 310H230M275 310H530M575 310H800M845 310H870"/>
					</g>
					<g fill="none" stroke="#DE8199" stroke-width="2">
						<path d="M240 250A45 45 0 0 1 285 205" stroke-dasharray="4 4"/><line x1="240" y1="250" x2="240" y2="205"/>
						<path d="M540 250A45 45 0 0 1 585 205" stroke-dasharray="4 4"/><line x1="540" y1="250" x2="540" y2="205"/>
						<path d="M805 250A45 45 0 0 1 850 205" stroke-dasharray="4 4"/><line x1="805" y1="250" x2="805" y2="205"/>
						<path d="M275 310A45 45 0 0 1 230 355" stroke-dasharray="4 4"/><line x1="275" y1="310" x2="275" y2="355"/>
						<path d="M575 310A45 45 0 0 1 530 355" stroke-dasharray="4 4"/><line x1="575" y1="310" x2="575" y2="355"/>
						<path d="M845 310A45 45 0 0 1 800 355" stroke-dasharray="4 4"/><line x1="845" y1="310" x2="845" y2="355"/>
					</g>
					<g fill="none" stroke="#397E83" stroke-width="4.5" stroke-linecap="square">
						<path d="M30 560V740H870V560M30 560H215M260 560H480M525 560H735M780 560H870M310 560V740M590 560V740"/>
						<path d="M30 500H870M870 500V560M30 500V512M30 548V560"/>
					</g>
					<g fill="none" stroke="#DE8199" stroke-width="2">
						<path d="M215 560A45 45 0 0 1 260 515" stroke-dasharray="4 4"/><line x1="215" y1="560" x2="215" y2="515"/>
						<path d="M480 560A45 45 0 0 1 525 515" stroke-dasharray="4 4"/><line x1="480" y1="560" x2="480" y2="515"/>
						<path d="M735 560A45 45 0 0 1 780 515" stroke-dasharray="4 4"/><line x1="735" y1="560" x2="735" y2="515"/>
					</g>
					<rect x="26" y="512" width="10" height="36" fill="#F7F3EC"/>
					<rect x="38" y="514" width="24" height="32" rx="3" fill="#DE8199"/>
					<path d="M45 530h10M51 525l5 5-5 5" stroke="#fff" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					<text x="16" y="530" text-anchor="middle" transform="rotate(-90 16 530)" class="enter">ENTER</text>
					<rect x="26" y="262" width="10" height="36" fill="#F7F3EC"/>
					<rect x="38" y="264" width="24" height="32" rx="3" fill="#DE8199"/>
					<path d="M45 280h10M51 275l5 5-5 5" stroke="#fff" stroke-width="2.2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
					<text x="16" y="280" text-anchor="middle" transform="rotate(-90 16 280)" class="enter">ENTER</text>
					<?php if ( $lounge ) : ?>
						<a href="<?php echo esc_url( $lounge ); ?>" class="mmth-stairs">
							<g transform="translate(578 764)">
								<path d="M-26 14h6v-5h6v-5h6v-4" fill="none" stroke="#397E83" stroke-width="2"/>
								<text x="0" y="12" class="stairs">Upstairs: Teachers' Lounge (The Thinking Space)</text>
							</g>
						</a>
					<?php endif; ?>
				</svg>
			</div>

			<div class="mmth-modal" id="mmth-modal" hidden>
				<div class="mmth-modal-bg" data-close></div>
				<aside class="mmth-panel" id="mmth-panel" role="dialog" aria-modal="true" aria-label="Room details" tabindex="-1"></aside>
			</div>
		</section>

		<?php if ( ! $is_sub ) : ?>
		<section class="mmth-row">
			<div class="mmth-report">
				<span class="mmth-eye">What comes with each account</span>
				<h3>Free account vs subscriber</h3>
				<table>
					<tr><td>Front Office, Freebie Table, the two Five Days rooms and a free week of Daily Spiral Review</td><td>Everyone</td></tr>
					<tr><td>Library, Copy Room, Planning Table and Classroom</td><td>Subscribers</td></tr>
				</table>
				<?php if ( $trial ) : ?><a class="mmth-btn" href="<?php echo esc_url( $trial ); ?>">Start your free trial</a><?php endif; ?>
			</div>
		</section>
		<?php endif; ?>

		<style>
        .mmth button.mmth-btn,.mmth .mmth-btn{border-radius:999px;cursor:pointer}.mmth .mmth-hero{grid-template-columns:1fr}.mmth .mmth-hero>div,.mmth .mmth-hero p{max-width:none}
        .mmth button.mmth-pill:hover{box-shadow:0 8px 20px rgba(31,64,66,.12)}
        .mmth-cta{display:flex;flex-wrap:wrap;gap:6px 4px;margin-top:20px}
        .mmth-cta .mmth-btn{margin:0 8px 0 0}
        .mmth-roomlist{display:none}
        .mmth-start{animation:mmth-pulse 2.2s ease-in-out infinite}
        @keyframes mmth-pulse{0%,100%{opacity:1}50%{opacity:.7}}
        @media (prefers-reduced-motion:reduce){.mmth-start{animation:none}}
        @media (max-width:700px){
            .mmth-roomlist{display:grid;gap:10px;margin:0 0 24px}
            .mmth-rl{display:grid;grid-template-columns:1fr auto;gap:2px 12px;align-items:center;text-align:left;background:#fff;border:1px solid var(--line);border-radius:16px;padding:14px 16px;font-family:Outfit,sans-serif;cursor:pointer;box-shadow:0 4px 14px rgba(31,64,66,.06)}
            .mmth-rl .n{font-weight:700;font-size:17px;color:var(--ink)}
            .mmth-rl .s{grid-column:1;font-size:14px;color:var(--muted)}
            .mmth-rl .b{grid-row:1 / span 2;grid-column:2;font-size:12px;font-weight:700;padding:4px 11px;border-radius:999px;background:var(--mint2);color:var(--tealdk)}
            .mmth-rl.is-locked .b{background:var(--pinkbg);color:var(--pinkd)}
        }
        </style>
        <script>
        (function () {
            var root = document.querySelector('.mmth');
            var panel = document.getElementById('mmth-panel');
            if (!root || !panel) { return; }
            var visitor = root.getAttribute('data-visitor') === '1';
            function tweak() {
                var lb = panel.querySelector('.mmth-lockbox');
                if (lb && !visitor && !lb.getAttribute('data-t')) {
                    lb.setAttribute('data-t', '1');
                    lb.textContent = 'This room is part of the subscription. The picture and list above show what is inside, and a free 3 day trial opens it all.';
                    var tl = panel.querySelector('.mmth-btn.line');
                    if (tl) { tl.className = 'mmth-btn'; }
                }
            }
            new MutationObserver(tweak).observe(panel, { childList: true });
            var holder = root.querySelector('[data-startroom]');
            var sg = holder ? root.querySelector('.mmth-room[data-room="' + holder.getAttribute('data-startroom') + '"]') : null;
            var fl = sg ? sg.querySelector('.fl') : null;
            if (fl) {
                var NS = 'http://www.w3.org/2000/svg';
                var x = parseFloat(fl.getAttribute('x')), y = parseFloat(fl.getAttribute('y')), w = parseFloat(fl.getAttribute('width'));
                var g = document.createElementNS(NS, 'g');
                g.setAttribute('class', 'mmth-start');
                g.setAttribute('pointer-events', 'none');
                var rc = document.createElementNS(NS, 'rect');
                rc.setAttribute('x', x + w - 116); rc.setAttribute('y', y + 10); rc.setAttribute('width', 104); rc.setAttribute('height', 24); rc.setAttribute('rx', 12); rc.setAttribute('fill', '#ED758A');
                var tx = document.createElementNS(NS, 'text');
                tx.setAttribute('x', x + w - 64); tx.setAttribute('y', y + 26.5); tx.setAttribute('text-anchor', 'middle'); tx.setAttribute('fill', '#fff');
                tx.setAttribute('style', 'font-family:Outfit,sans-serif;font-weight:800;font-size:11.5px;letter-spacing:.1em');
                tx.textContent = 'START HERE';
                g.appendChild(rc); g.appendChild(tx); sg.appendChild(g);
            }
        })();
        </script>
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
