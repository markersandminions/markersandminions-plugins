<?php
/**
 * The rooms (v0.2.0): one small illustrated scene for each room, shown as tiles on the hub.
 * Everything here is drawn by hand in SVG, so there are no pictures to load.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The tiles in order: wall color, what the room is for, and how far to nudge the drawing to center it. */
function mmth_tiles() {
	return array(
		'planning'  => array( '#FBE1E8', 'Plan your week', 0 ),
		'library'   => array( '#D9EFEC', 'Find a resource for your unit', 0 ),
		'copy'      => array( '#FFF0C9', 'Print centers at three levels', 0 ),
		'classroom' => array( '#DCEBF7', 'Timers and a reward jar for the board', 0 ),
		'lounge'    => array( '#F0E4FA', 'Plan whole units alongside me', 0 ),
		'freebies'  => array( '#FFF0C9', 'See what&#8217;s new this month', 25 ),
		'dsr'       => array( '#E9E2F8', 'Play a few quick questions', 25 ),
		'fivebm'    => array( '#D9EFEC', 'Five Benchmark freebies', 25 ),
		'fivemath'  => array( '#FBE1E8', 'Five math freebies', 25 ),
		'office'    => array( '#FBE6D6', 'Your account, and help', 25 ),
	);
}

/** One room's drawing. */
function mmth_tile_svg( $key, $t ) {
	return '<svg viewBox="0 42 246 154" aria-hidden="true" focusable="false"><rect width="246" height="200" fill="' . $t[0] . '"/><rect y="172" width="246" height="30" fill="#D8B48A"/><path d="M0 172h246" stroke="#fff" stroke-width="4" opacity=".75"/><g transform="translate(' . (int) $t[2] . ' 0)">' . mmth_building_art( $key, $t[2] ? 196 : 246 ) . '</g></svg>';
}

/** A person with their feet at 0,0. */
function mmth_person( $x, $y, $o = array() ) {
	$o = $o + array( 's' => 1, 'skin' => '#F2CDB4', 'hair' => '#5B3A24', 'top' => '#397E83', 'leg' => '#2F4A47', 'cut' => 'bob', 'arm' => 'down', 'legs' => true );
	$k = $o['skin'];
	$h = $o['hair'];
	$b = array(
		'bun'   => '<circle cx="0" cy="-73" r="6" fill="' . $h . '"/><circle cx="0" cy="-60" r="12.5" fill="' . $h . '"/>',
		'bob'   => '<path d="M-13-62a13 13 0 0 1 26 0v12a4 4 0 0 1-8 0h-10a4 4 0 0 1-8 0Z" fill="' . $h . '"/>',
		'long'  => '<path d="M-13-62a13 13 0 0 1 26 0v24a5 5 0 0 1-8 0h-10a5 5 0 0 1-8 0Z" fill="' . $h . '"/>',
		'curly' => '<g fill="' . $h . '"><circle cx="-9" cy="-64" r="8"/><circle cx="0" cy="-69" r="8.5"/><circle cx="9" cy="-64" r="8"/><circle cx="-11" cy="-55" r="6"/><circle cx="11" cy="-55" r="6"/></g>',
		'tails' => '<circle cx="-14" cy="-58" r="6" fill="' . $h . '"/><circle cx="14" cy="-58" r="6" fill="' . $h . '"/><circle cx="0" cy="-60" r="12.5" fill="' . $h . '"/>',
		'short' => '<circle cx="0" cy="-60.500" r="12" fill="' . $h . '"/>',
	);
	$f = array(
		'curly' => '<path d="M-10-60c3-7 17-7 20 0c-5-3-15-3-20 0Z" fill="' . $h . '"/>',
		'short' => '<path d="M-10.500-58c0-12 21-12 21 0c-5-5-14-6-21 0Z" fill="' . $h . '"/>',
	);
	$a = array(
		'down' => '<path d="M-10-42l-3 17M10-42l3 17"/>',
		'up'   => '<path d="M-10-42l-3 17M10-42l8-15"/>',
		'fwd'  => '<path d="M-10-41l5 13M10-41l-5 13"/>',
	);
	return '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $o['s'] . ')">'
		. ( $o['legs'] ? '<g fill="' . $o['leg'] . '"><rect class="lg1" x="-7" y="-19" width="6" height="19" rx="3"/><rect class="lg2" x="1" y="-19" width="6" height="19" rx="3"/></g>' : '' )
		. '<g class="bd">' . $b[ $o['cut'] ] . '<rect x="-3" y="-51" width="6" height="8" fill="' . $k . '"/>'
		. '<path d="M-11-39a7 7 0 0 1 7-7h8a7 7 0 0 1 7 7v24h-22Z" fill="' . $o['top'] . '"/>'
		. '<g stroke="' . $o['top'] . '" stroke-width="5.500" stroke-linecap="round" fill="none">' . $a[ $o['arm'] ] . '</g>'
		. '<circle cx="0" cy="-58" r="9.500" fill="' . $k . '"/>' . ( isset( $f[ $o['cut'] ] ) ? $f[ $o['cut'] ] : '<path d="M-10-59c1-11 19-11 20 0c-4-4-8-5-11-5s-6 1-9 5Z" fill="' . $h . '"/>' )
		. '<circle cx="-3.500" cy="-57" r="1.200" fill="#22302F"/><circle cx="3.500" cy="-57" r="1.200" fill="#22302F"/><path d="M-2.800-53c1.500 1.800 4 1.800 5.600 0" fill="none" stroke="#A4505F" stroke-width="1.300" stroke-linecap="round"/></g></g>';
}

/** A row of book spines. */
function mmth_spines( $x, $y, $w, $h, $seed ) {
	$c = array( '#ED758A', '#397E83', '#F6C95E', '#145252', '#77CDD0', '#E9A23B', '#B79BE0', '#F297AE' );
	$o = '';
	$p = $x;
	$i = $seed;
	while ( $p < $x + $w - 5 ) {
		$bw = 5 + ( $i * 7 ) % 5;
		$bh = $h - ( $i * 5 ) % 8;
		$o .= '<rect x="' . $p . '" y="' . ( $y + $h - $bh ) . '" width="' . $bw . '" height="' . $bh . '" rx="1" fill="' . $c[ $i % 8 ] . '"/>';
		$p += $bw + 1;
		$i += 3;
	}
	return $o;
}

function mmth_plant( $x, $y, $s = 1 ) {
	return '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $s . ')"><path d="M0-16c-4-14-16-15-17-12s8 9 17 12c-3-17-3-28 0-30s6 12 0 30c8-14 17-15 18-11s-9 9-18 11Z" fill="#5E9A5D"/><path d="M-10-17h20l-3 17h-14Z" fill="#E08E6D"/></g>';
}

function mmth_five_sheets( $w, $accent ) {
	$o  = '<path d="M8 78Q' . ( $w / 2 ) . ' 94 ' . ( $w - 8 ) . ' 78" fill="none" stroke="#8E6A43" stroke-width="2"/>';
	$st = ( $w - 16 ) / 5;
	for ( $i = 0; $i < 5; $i++ ) {
		$cx = 8 + $st * ( $i + .5 );
		$y  = 80 + 6 * sin( M_PI * ( $i + .5 ) / 5 );
		$o .= '<g class="fx fx-hop"><rect x="' . round( $cx - 15, 1 ) . '" y="' . round( $y, 1 ) . '" width="30" height="40" rx="2" fill="#fff" stroke="' . $accent . '" stroke-width="1.500"/><rect x="' . round( $cx - 2, 1 ) . '" y="' . round( $y - 5, 1 ) . '" width="4" height="10" rx="1" fill="#F6C95E"/><text x="' . round( $cx, 1 ) . '" y="' . round( $y + 28, 1 ) . '" text-anchor="middle" font-size="20" font-weight="800" fill="' . $accent . '">' . ( $i + 1 ) . '</text></g>';
	}
	return $o;
}

/** What is inside each room. 0,0 is the room's top left corner, and the floor line is at 188. */
function mmth_building_art( $key, $w ) {
	$desk = function ( $x, $wd ) {
		return '<rect x="' . $x . '" y="150" width="' . $wd . '" height="7" rx="2" fill="#C99E6E"/><path d="M' . ( $x + 5 ) . ' 157v33M' . ( $x + $wd - 5 ) . ' 157v33" stroke="#8C9696" stroke-width="3.500"/>';
	};
	switch ( $key ) {
		case 'library':
			$o = '<rect x="12" y="62" width="122" height="128" rx="3" fill="#A87B4C"/>';
			foreach ( array( 68, 108, 148 ) as $n => $y ) {
				$o .= '<rect x="18" y="' . $y . '" width="110" height="34" fill="#7C5632"/>' . mmth_spines( 20, $y + 5, 106, 29, 2 + $n * 5 );
			}
			return $o . '<g class="fx fx-up"><rect x="66" y="112" width="11" height="30" rx="1" fill="#fff" stroke="#ED758A" stroke-width="2"/></g>'
				. '<ellipse cx="190" cy="196" rx="46" ry="6" fill="#ED758A" opacity=".45"/>'
				. '<path d="M160 190c-4-34 12-42 30-42s36 8 30 42Z" fill="#397E83"/>' . mmth_person( 190, 184, array( 's' => .84, 'top' => '#F6C95E', 'hair' => '#2B1B12', 'skin' => '#B97F5C', 'cut' => 'tails', 'arm' => 'fwd', 'legs' => false ) )
				. '<path d="M176 158l14 4 14-4v13l-14 4-14-4Z" fill="#fff" stroke="#ED758A" stroke-width="2"/><path d="M190 162v13" stroke="#ED758A" stroke-width="1.500"/><path d="M178 190h9M193 190h9" stroke="#2F4A47" stroke-width="6" stroke-linecap="round"/>'
				. '<path d="M214 62v24" stroke="#8C9696" stroke-width="2"/><path d="M200 98c0-16 28-16 28 0Z" fill="#F6C95E"/><path class="fx fx-lit" d="M200 98h28l14 60h-56Z" fill="#FBEA81" opacity=".4"/>';
		case 'planning':
			$o = '<rect x="14" y="62" width="128" height="78" rx="4" fill="#fff" stroke="#145252" stroke-width="3"/><path d="M14 66a4 4 0 0 1 4-4h120a4 4 0 0 1 4 4v9H14Z" fill="#145252"/>';
			$c = array( '#77CDD0', '#F297AE', '#F6C95E', '#B79BE0' );
			$l = '';
			for ( $r = 0; $r < 4; $r++ ) {
				for ( $d = 0; $d < 5; $d++ ) {
					$q  = '<rect x="' . ( 20 + $d * 24 ) . '" y="' . ( 80 + $r * 14.5 ) . '" width="20" height="11" rx="2" fill="';
					$on = ( $r + $d * 2 ) % 3 !== 0;
					$o .= $q . ( $on ? $c[ $r ] : '#EDF3F2' ) . '"/>';
					$l .= $on ? '' : $q . $c[ $r ] . '"/>';
				}
			}
			return $o . '<g class="fx fx-lit">' . $l . '</g>' . mmth_person( 186, 188, array( 'top' => '#ED758A', 'hair' => '#8A4B22', 'cut' => 'long', 'arm' => 'fwd' ) )
				. '<rect x="104" y="150" width="128" height="8" rx="3" fill="#C99E6E"/><path d="M168 158v32M146 190h44" stroke="#8E6A43" stroke-width="5"/>'
				. '<path d="M166 129h38l4 21h-46Z" fill="#5F6E6E"/><circle cx="185" cy="140" r="3" fill="#8FD0C7"/><rect x="214" y="136" width="11" height="14" rx="2" fill="#77CDD0"/><path d="M217 136l-2-11M220 136v-13M223 136l3-10" stroke="#E9A23B" stroke-width="2.500"/>'
				. '<rect x="112" y="144" width="34" height="6" rx="1" fill="#ED758A"/><rect x="115" y="139" width="29" height="5" rx="1" fill="#397E83"/>' . mmth_plant( 40, 190, 1.05 );
		case 'copy':
			return '<rect x="122" y="66" width="112" height="6" rx="2" fill="#A87B4C"/><g><rect x="130" y="50" width="24" height="16" rx="1" fill="#F297AE"/><rect x="157" y="54" width="24" height="12" rx="1" fill="#77CDD0"/><rect x="184" y="47" width="24" height="19" rx="1" fill="#F6C95E"/></g>'
				. '<rect x="16" y="104" width="86" height="86" rx="6" fill="#E9EEEE" stroke="#8C9696" stroke-width="2"/><path d="M12 104l7-15h80l7 15Z" fill="#5F6E6E"/><rect x="24" y="112" width="34" height="15" rx="3" fill="#2F4A47"/><rect x="28" y="115.500" width="17" height="8" rx="1.500" fill="#8FD0C7"/><circle cx="70" cy="119" r="4" fill="#7FB77E"/><circle cx="83" cy="119" r="4" fill="#ED758A"/>'
				. '<rect x="22" y="136" width="74" height="8" rx="2" fill="#42504f"/><rect x="22" y="152" width="74" height="14" rx="2" fill="#fff" stroke="#C9D1D1"/><rect x="22" y="170" width="74" height="14" rx="2" fill="#fff" stroke="#C9D1D1"/>'
				. '<g class="fx fx-out"><rect x="32" y="140" width="54" height="40" rx="1" fill="#fff" stroke="#397E83" stroke-width="2"/><path d="M40 150h38M40 158h38M40 166h24" stroke="#8FD0C7" stroke-width="3"/></g>'
				. mmth_person( 136, 188, array( 'top' => '#397E83', 'hair' => '#22150E', 'skin' => '#8D5A3C', 'cut' => 'curly', 'arm' => 'fwd' ) )
				. $desk( 158, 78 ) . '<g stroke-width="1.500"><g transform="rotate(-6 174 138)"><rect x="162" y="120" width="23" height="30" fill="#fff" stroke="#397E83"/><circle cx="173.500" cy="133" r="5" fill="none" stroke="#397E83" stroke-width="2.500"/></g><g><rect x="186" y="118" width="23" height="31" fill="#fff" stroke="#ED758A"/><rect x="192.500" y="128" width="10" height="10" fill="none" stroke="#ED758A" stroke-width="2.500"/></g><g transform="rotate(6 221 138)"><rect x="210" y="120" width="23" height="30" fill="#fff" stroke="#E9A23B"/><path d="M221.500 128l6 10h-12Z" fill="none" stroke="#E9A23B" stroke-width="2.500"/></g></g>';
		case 'classroom':
			$o = '<rect x="40" y="58" width="166" height="80" rx="5" fill="#22302F"/><rect x="46" y="64" width="154" height="68" rx="2" fill="#FFFDF6"/><rect class="fx fx-lit" x="46" y="64" width="154" height="68" rx="2" fill="#FBEA81" opacity=".55"/>'
				. '<text x="86" y="103" text-anchor="middle" font-size="27" font-weight="800" fill="#145252">3:00</text><rect x="58" y="112" width="56" height="6" rx="3" fill="#E3ECEB"/><rect x="58" y="112" width="38" height="6" rx="3" fill="#ED758A"/>'
				. '<path d="M142 74h36v6h-3l5 8v30a6 6 0 0 1-6 6h-28a6 6 0 0 1-6-6V88l5-8h-3Z" fill="#EAF7F8" stroke="#77CDD0" stroke-width="2.500"/><g><circle cx="149" cy="118" r="5" fill="#ED758A"/><circle cx="160" cy="118" r="5" fill="#F6C95E"/><circle cx="171" cy="118" r="5" fill="#397E83"/><circle cx="155" cy="109" r="5" fill="#B79BE0"/><circle cx="166" cy="109" r="5" fill="#7FB77E"/></g><g class="fx fx-hop"><circle cx="160" cy="99" r="5" fill="#ED758A"/></g>';
			$kids = array( array( 50, '#F297AE', '#E3B23C', '#F6D7C3', 'long' ), array( 123, '#F6C95E', '#2B1B12', '#8D5A3C', 'short' ), array( 196, '#77CDD0', '#5B2E1A', '#E7B898', 'curly' ) );
			foreach ( $kids as $n => $q ) {
				$o .= mmth_person( $q[0], 190, array( 's' => .8, 'top' => $q[1], 'hair' => $q[2], 'skin' => $q[3], 'cut' => $q[4], 'arm' => 1 === $n ? 'up' : 'down', 'legs' => false ) )
					. '<rect x="' . ( $q[0] - 27 ) . '" y="164" width="54" height="7" rx="2" fill="#C99E6E"/><path d="M' . ( $q[0] - 21 ) . ' 171v19M' . ( $q[0] + 21 ) . ' 171v19" stroke="#8C9696" stroke-width="3.500"/>';
			}
			return $o;
		case 'office':
			return '<circle cx="36" cy="82" r="16" fill="#fff" stroke="#145252" stroke-width="3"/><path d="M36 72v10l7 5" fill="none" stroke="#ED758A" stroke-width="2.500" stroke-linecap="round"/>'
				. '<rect x="122" y="64" width="62" height="46" rx="3" fill="#D9A874" stroke="#8E6A43" stroke-width="3"/><rect x="129" y="71" width="19" height="15" fill="#FFF1A8" transform="rotate(-5 138 78)"/><rect x="156" y="70" width="19" height="17" fill="#D6F0EC" transform="rotate(4 165 78)"/><rect x="142" y="90" width="22" height="13" fill="#F9D3DD"/>'
				. mmth_person( 90, 188, array( 'top' => '#B79BE0', 'hair' => '#9B9B9B', 'cut' => 'bun', 'arm' => 'down', 'skin' => '#EFC7AB' ) )
				. '<path d="M18 144h162v8H18Z" fill="#A87B4C"/><path d="M24 152h150v38H24Z" fill="#397E83"/><path d="M32 160h38v22H32ZM80 160h38v22H80ZM128 160h38v22h-38Z" fill="none" stroke="#77CDD0" stroke-width="2"/>'
				. '<g class="fx fx-ring"><path d="M36 141a12 12 0 0 1 24 0Z" fill="#F6C95E"/><circle cx="48" cy="128" r="2.500" fill="#8A5A12"/></g><rect x="33" y="141" width="30" height="3" rx="1.500" fill="#8A5A12"/>'
				. '<path d="M126 120h38v22h-38Z" fill="#42504f"/><path d="M140 142h10v2h-10Z" fill="#42504f"/>';
		case 'freebies':
			$o = '';
			$c = array( '#ED758A', '#397E83', '#F6C95E', '#B79BE0' );
			for ( $i = 0; $i < 8; $i++ ) {
				$x  = 10 + $i * 22.4;
				$o .= '<path d="M' . $x . ' ' . ( 66 + 6 * sin( $i * .45 ) ) . 'h18l-9 17Z" fill="' . $c[ $i % 4 ] . '"/>';
			}
			return $o . mmth_person( 158, 188, array( 's' => .84, 'top' => '#77CDD0', 'hair' => '#C8742C', 'cut' => 'bob', 'arm' => 'up' ) )
				. '<path d="M14 142h124v48H14Z" fill="#fff"/><path d="M14 142h124v14q-10 9-20.700 0t-20.700 0t-20.700 0t-20.700 0t-20.700 0t-20.700 0Z" fill="#F297AE"/>'
				. '<g><rect x="26" y="112" width="38" height="30" rx="2" fill="#397E83"/><rect x="41" y="112" width="8" height="30" fill="#FBEA81"/></g><g class="fx fx-lid"><rect x="23" y="104" width="44" height="10" rx="2" fill="#145252"/><path d="M45 104c-15-14-20 1 0 0c15-14 20 1 0 0" fill="none" stroke="#FBEA81" stroke-width="4"/></g>'
				. '<path d="M82 124h46l-6 18h-34Z" fill="#D9A874" stroke="#8E6A43" stroke-width="2"/><g><rect x="87" y="104" width="14" height="21" rx="1" fill="#fff" stroke="#ED758A" stroke-width="1.500" transform="rotate(-8 94 114)"/><rect x="101" y="101" width="14" height="24" rx="1" fill="#fff" stroke="#397E83" stroke-width="1.500"/><rect x="112" y="105" width="14" height="20" rx="1" fill="#fff" stroke="#E9A23B" stroke-width="1.500" transform="rotate(9 119 115)"/></g>';
		case 'fivebm':
			return mmth_five_sheets( $w, '#397E83' ) . '<rect x="18" y="154" width="98" height="36" rx="3" fill="#A87B4C"/><rect x="24" y="160" width="86" height="25" fill="#7C5632"/>' . mmth_spines( 26, 162, 82, 23, 4 )
				. mmth_person( 156, 188, array( 's' => .84, 'top' => '#F6C95E', 'hair' => '#22150E', 'skin' => '#D9A27D', 'cut' => 'long', 'arm' => 'up' ) );
		case 'fivemath':
			return mmth_five_sheets( $w, '#C9527A' ) . mmth_person( 38, 188, array( 's' => .84, 'top' => '#397E83', 'hair' => '#3B2314', 'skin' => '#8D5A3C', 'cut' => 'short', 'arm' => 'down' ) )
				. '<rect x="66" y="152" width="118" height="8" rx="3" fill="#C99E6E"/><path d="M76 160v30M174 160v30" stroke="#8C9696" stroke-width="3.500"/>'
				. '<g class="fx fx-tilt"><rect x="74" y="133" width="19" height="19" rx="4" fill="#fff" stroke="#22302F" stroke-width="1.500"/><g fill="#22302F"><circle cx="79" cy="138" r="1.800"/><circle cx="88" cy="138" r="1.800"/><circle cx="83.500" cy="142.500" r="1.800"/><circle cx="79" cy="147" r="1.800"/><circle cx="88" cy="147" r="1.800"/></g></g>'
				. '<g><ellipse cx="108" cy="149" rx="9" ry="3" fill="#D8384A"/><ellipse cx="108" cy="146" rx="9" ry="3" fill="#F6D23C"/><ellipse cx="108" cy="143" rx="9" ry="3" fill="#D8384A"/></g><g fill="#77CDD0" stroke="#397E83" stroke-width="1"><path d="M126 124h8v28h-8ZM137 124h8v28h-8Z"/><path d="M126 131h8M126 138h8M126 145h8M137 131h8M137 138h8M137 145h8"/></g><rect x="153" y="144" width="8" height="8" fill="#F297AE" stroke="#C9527A"/><rect x="164" y="144" width="8" height="8" fill="#F297AE" stroke="#C9527A"/>';
		case 'dsr':
			$o = '<rect x="18" y="62" width="160" height="78" rx="5" fill="#22302F"/><rect x="24" y="68" width="148" height="66" rx="2" fill="#fff"/><rect x="34" y="75" width="92" height="7" rx="3.500" fill="#145252"/><rect x="34" y="86" width="60" height="5" rx="2.500" fill="#CFE0DE"/>';
			foreach ( array( '#9EDDE0', '#F7A9B8', '#FCEE9A', '#D6C9F5' ) as $n => $c ) {
				$o .= '<g class="fx fx-hop"><rect x="' . ( 32 + ( $n % 2 ) * 68 ) . '" y="' . ( 97 + (int) ( $n / 2 ) * 18 ) . '" width="62" height="14" rx="5" fill="' . $c . '"/></g>';
			}
			return $o . mmth_person( 46, 190, array( 's' => .62, 'top' => '#ED758A', 'hair' => '#5B3A24', 'cut' => 'tails', 'arm' => 'up' ) ) . mmth_person( 98, 190, array( 's' => .62, 'top' => '#F6C95E', 'hair' => '#22150E', 'skin' => '#8D5A3C', 'cut' => 'curly', 'arm' => 'down' ) ) . mmth_person( 150, 190, array( 's' => .62, 'top' => '#397E83', 'hair' => '#E3B23C', 'skin' => '#F6D7C3', 'cut' => 'short', 'arm' => 'up' ) );
		case 'lounge':
			$o = '';
			$l = '';
			for ( $i = 0; $i < 9; $i++ ) {
				$x  = 9 + $i * 28.500;
				$y  = round( 49 + 5 * sin( M_PI * $i / 8 ), 1 );
				$o .= '<circle cx="' . $x . '" cy="' . $y . '" r="3.500" fill="#F6C95E"/>';
				$l .= '<circle cx="' . $x . '" cy="' . $y . '" r="8" fill="#FBEA81" opacity=".7"/>';
			}
			return '<g class="fx fx-lit">' . $l . '</g><path d="M-4 47Q123 58 250 47" fill="none" stroke="#8E6A43" stroke-width="1.500"/>' . $o
				. '<rect x="12" y="66" width="104" height="62" rx="4" fill="#22302F"/><rect x="17" y="71" width="94" height="52" rx="2" fill="#397E83"/><rect x="22" y="77" width="34" height="30" rx="2" fill="#FFF9EE"/><path d="M27 85h24M27 92h24M27 99h15" stroke="#ED758A" stroke-width="2.500"/><g class="fx fx-tilt"><circle cx="83" cy="92" r="13" fill="#fff"/><path d="M79 85l12 7-12 7Z" fill="#ED758A"/></g><rect x="22" y="113" width="84" height="4" rx="2" fill="#77CDD0"/><rect x="22" y="113" width="40" height="4" rx="2" fill="#FBEA81"/>'
				. '<g transform="translate(92 8)"><rect x="8" y="124" width="132" height="38" rx="9" fill="#ED758A"/><rect x="-6" y="138" width="22" height="40" rx="9" fill="#C9527A"/><rect x="132" y="138" width="22" height="40" rx="9" fill="#C9527A"/><rect x="8" y="152" width="132" height="24" rx="6" fill="#D65F84"/><path d="M8 178v6M140 178v6" stroke="#8E6A43" stroke-width="5"/>'
				. mmth_person( 48, 164, array( 'top' => '#145252', 'hair' => '#22150E', 'skin' => '#8D5A3C', 'cut' => 'bun', 'arm' => 'fwd', 'legs' => false, 's' => .95 ) ) . mmth_person( 100, 164, array( 'top' => '#F6C95E', 'hair' => '#A35A28', 'cut' => 'long', 'arm' => 'fwd', 'legs' => false, 's' => .95 ) )
				. '<path d="M38 147h20v13h-20Z" fill="#fff" stroke="#77CDD0" stroke-width="2"/><path d="M43 176v8M53 176v8M95 176v8M105 176v8" stroke="#2F4A47" stroke-width="6" stroke-linecap="round"/></g>' . mmth_plant( 46, 190, 1.25 );
	}
	return '';
}
