<?php
/**
 * Teacher Tools: one page that lists every subscriber tool. Add a new tool to mmmd_tools_list() and it shows up here.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmmd_tools_page_url() {
	$p = get_page_by_path( 'teacher-tools' );
	return $p ? get_permalink( $p ) : '';
}

function mmmd_tools_list() {
	$tools = array();
	$planner = function_exists( 'mmmd_planner_page_url' ) ? mmmd_planner_page_url() : '';
	if ( $planner ) {
		$tools[] = array(
			'name' => 'Weekly Planner',
			'desc' => 'Map out your week with drag and drop tiles and the resources from your library ready to go.',
			'url'  => $planner,
			'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 18h6"/></svg>',
			'tone' => 'pink',
		);
	}
	if ( function_exists( 'mmmd_centers_url' ) ) {
		$tools[] = array(
			'name' => 'Differentiated Center Builder',
			'desc' => 'Pick a spelling pattern or paste your list and print one center at three levels of support that all look the same.',
			'url'  => mmmd_centers_url(),
			'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>',
			'tone' => 'teal',
		);
	}
	if ( function_exists( 'mmmd_display_url' ) ) {
		$tools[] = array(
			'name' => 'Classroom Display',
			'desc' => 'Put your slides up next to timers, a name picker, points and more. Save your boards and open them on any computer.',
			'url'  => mmmd_display_url(),
			'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><circle cx="17" cy="8" r="2"/></svg>',
			'tone' => 'pink',
		);
	}
	return apply_filters( 'mmmd_tools', $tools );
}

add_shortcode( 'mmmd_tools', function () {
	$uid = get_current_user_id();
	$can = $uid && ( user_can( $uid, 'manage_woocommerce' ) || ! empty( mmmd_user_memberships( $uid ) ) );
	$sub = (string) mmmd_get( 'membership_url' );
	ob_start();
	?>
	<div class="mmt">
	<style>
	.mmt{--teal:#397E83;--aqua:#77CDD0;--pink:#F297AE;--ink:#3f4a4b;--line:#e8ecec;max-width:1100px;margin:0 auto 40px;font-family:Outfit,sans-serif;color:var(--ink)}
	.mmt *{box-sizing:border-box}
	.mmt-head{text-align:center;margin:10px 0 28px}
	.mmt-head h1{font-family:Outfit,sans-serif!important;font-weight:600!important;font-size:clamp(28px,4vw,40px)!important;color:var(--teal)!important;margin:0 0 6px!important;line-height:1.15!important}
	.mmt-head p{font-size:17px;color:#6b7b7b;margin:0 auto;max-width:560px}
	.mmt-note{background:#EEF8F8;border-radius:16px;padding:18px 20px;text-align:center;margin:0 auto 26px;max-width:680px;font-size:16px}
	.mmt-note a{display:inline-block;margin-top:10px;background:var(--pink);color:#fff!important;font-weight:600;padding:10px 20px;border-radius:999px;text-decoration:none!important}
	.mmt-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px}
	.mmt-card{position:relative;display:flex;flex-direction:column;gap:14px;background:#fff;border:1px solid var(--line);border-radius:16px;padding:26px 24px 22px;text-decoration:none!important;color:var(--ink)!important;transition:border-color .2s,box-shadow .2s,transform .2s}
	.mmt-card:hover{border-color:var(--teal);box-shadow:0 10px 26px rgba(47,143,148,.14);transform:translateY(-3px)}
	.mmt-card.pink:hover{border-color:var(--pink);box-shadow:0 10px 26px rgba(228,138,163,.18)}
	.mmt-ic{width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#eaf7f7;color:#2f8f94}
	.mmt-card.pink .mmt-ic{background:#fdeff3;color:#e48aa3}
	.mmt-ic svg{width:30px;height:30px}
	.mmt-card b{font-size:21px;font-weight:600;color:var(--ink);line-height:1.2}
	.mmt-card .d{font-size:15.5px;color:#6b7b7b;line-height:1.45;flex:1}
	.mmt-go{align-self:flex-start;font-weight:600;font-size:15px;color:var(--teal);border:2px solid var(--aqua);border-radius:999px;padding:7px 16px;transition:background .2s,color .2s}
	.mmt-card:hover .mmt-go{background:var(--teal);border-color:var(--teal);color:#fff}
	.mmt-card.pink .mmt-go{color:#d9708c;border-color:#f6c3d0}
	.mmt-card.pink:hover .mmt-go{background:var(--pink);border-color:var(--pink);color:#fff}
	.mmt-lock{position:absolute;top:18px;right:18px;font-size:13px;font-weight:600;color:#6b7b7b;background:#f3f5f5;border-radius:999px;padding:4px 10px}
	@media (max-width:560px){.mmt-grid{grid-template-columns:1fr}}
	@media (prefers-reduced-motion:reduce){.mmt-card,.mmt-card:hover{transition:none;transform:none}}
	</style>
	<div class="mmt-head">
		<p>Tools that build things for your classroom. Click one to open it.</p>
	</div>
	<?php if ( ! $can ) : ?>
		<div class="mmt-note">These tools come with the Markers and Minions subscription.<?php if ( ! $uid ) : ?> Already a subscriber? <a style="background:none;color:var(--teal)!important;padding:0;margin:0" href="<?php echo esc_url( add_query_arg( 'redirect_to', rawurlencode( (string) mmmd_tools_page_url() ), wc_get_page_permalink( 'myaccount' ) ) ); ?>">Log in</a>.<?php endif; ?><br><?php if ( $sub ) : ?><a href="<?php echo esc_url( $sub ); ?>">See the subscription</a><?php endif; ?></div>
	<?php endif; ?>
	<div class="mmt-grid">
		<?php foreach ( mmmd_tools_list() as $t ) : ?>
		<a class="mmt-card <?php echo esc_attr( $t['tone'] ); ?>" href="<?php echo esc_url( $can ? $t['url'] : ( $sub ? $sub : mmsf_try_url( 'teacher_tools' ) ) ); ?>">
			<?php if ( ! $can ) : ?><span class="mmt-lock">Subscribers</span><?php endif; ?>
			<span class="mmt-ic"><?php echo $t['icon']; // phpcs:ignore ?></span>
			<b><?php echo esc_html( $t['name'] ); ?></b>
			<span class="d"><?php echo esc_html( $t['desc'] ); ?></span>
			<span class="mmt-go"><?php echo $can ? 'Open' : ( $sub ? 'Learn more' : 'Try it free' ); ?> &rarr;</span>
		</a>
		<?php endforeach; ?>
	</div>
	</div>
	<?php
	return ob_get_clean();
} );

add_filter( 'wp_robots', function ( $robots ) {
	if ( is_page( 'teacher-tools' ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );

/* ---- Account menu: one Teacher Tools link in place of the separate tool links ---- */
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$uid = get_current_user_id();
	if ( ! mmmd_tools_page_url() || ! ( $uid && ( user_can( $uid, 'manage_woocommerce' ) || ! empty( mmmd_user_memberships( $uid ) ) ) ) ) {
		return $items;
	}
	$new = array();
	$put = false;
	foreach ( $items as $key => $label ) {
		if ( 'mmmd-planner' === $key || 'mmmd-centers' === $key ) {
			if ( ! $put ) {
				$new['mmmd-tools'] = 'Teacher Tools';
				$put               = true;
			}
			continue;
		}
		$new[ $key ] = $label;
		if ( 'my-membership' === $key && ! $put ) {
			$new['mmmd-tools'] = 'Teacher Tools';
			$put               = true;
		}
	}
	if ( ! $put ) {
		$new['mmmd-tools'] = 'Teacher Tools';
	}
	return $new;
}, 40 );

add_filter( 'woocommerce_get_endpoint_url', function ( $url, $endpoint ) {
	if ( 'mmmd-tools' === $endpoint ) {
		$p = mmmd_tools_page_url();
		return $p ? $p : $url;
	}
	return $url;
}, 10, 2 );
