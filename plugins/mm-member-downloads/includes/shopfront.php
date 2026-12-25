<?php
/**
 * The top of the shop and of every category page (Dec 24, 2026).
 *
 * The store header is a shortcode inside the Elementor shop template (promo.php swaps its banner). On these pages this
 * module replaces that whole header: the shop opens with the unit finder, a category opens with its own name, a line
 * about it, grade buttons and a photo. The big subscription banner becomes a strip after the first two rows of resources.
 *
 * Live pages: mmsf2_live(). Anything else only shows with ?mm_new=1 on the address.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** What is live: 'shop' and the slug of each category Toluca has said yes to. Use 'cats' for every category. */
function mmsf2_live() {
	return array_merge( array( 'shop' ), mmsf2_cats_live() ); // Toluca's yes, Dec 24 2026.
}

/** Categories whose "what's inside" and questions below the resources are live. */
function mmsf2_words_live() {
	return mmsf2_cats_live();
}

function mmsf2_on() {
	if ( ! function_exists( 'is_shop' ) || is_search() || is_admin() ) {
		return '';
	}
	$which = is_product_category() ? 'cats' : ( is_shop() ? 'shop' : '' );
	if ( ! $which || isset( $_GET['mm_new'] ) ) { // phpcs:ignore
		return $which;
	}
	$live = mmsf2_live();
	if ( 'cats' === $which ) {
		$t = get_queried_object();
		return in_array( 'cats', $live, true ) || ( $t && in_array( $t->slug, $live, true ) ) ? 'cats' : '';
	}
	return in_array( 'shop', $live, true ) ? 'shop' : '';
}

function mmsf2_grades() {
	return array(
		'kindergarten'                       => 'K',
		'first-grade'                        => '1',
		'second-grade-shop-by-grade-level'   => '2',
		'third-grade-shop-by-grade-level'    => '3',
		'fourth-grade-shop-by-grade-level'   => '4',
		'fifth-grade-shop-by-grade-level'    => '5',
		'sixth-grade'                        => '6',
	);
}

/** Only the grades this category really has something for. Kept for a day. */
function mmsf2_cat_grades( $term ) {
	$key = 'mmsf2_g_' . $term->term_id;
	$out = get_transient( $key );
	if ( is_array( $out ) ) {
		return $out;
	}
	$out = array();
	foreach ( mmsf2_grades() as $slug => $label ) {
		$q = get_posts( array(
			'post_type'        => 'product',
			'post_status'      => 'publish',
			'fields'           => 'ids',
			'numberposts'      => 1,
			'suppress_filters' => true,
			'tax_query'        => array( // phpcs:ignore
				'relation' => 'AND',
				array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $term->term_id ),
				array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $slug ),
			),
		) );
		if ( $q ) {
			$out[ $slug ] = $label;
		}
	}
	set_transient( $key, $out, DAY_IN_SECONDS );
	return $out;
}

/** "Grades 1 to 5" for the grades in stock. */
function mmsf2_range( $term ) {
	$g = array_values( mmsf2_cat_grades( $term ) );
	if ( ! $g ) {
		return 'Elementary';
	}
	return count( $g ) > 1 ? 'Grades ' . $g[0] . ' to ' . end( $g ) : ( 'K' === $g[0] ? 'Kindergarten' : 'Grade ' . $g[0] );
}

/** The category being looked at: a category page, or the shop opened with one category filter in the link. */
function mmsf2_term() {
	if ( is_product_category() ) {
		return get_queried_object();
	}
	$cat = '';
	foreach ( $_GET as $k => $v ) { // phpcs:ignore
		if ( 0 !== strpos( $k, '_' ) || ! is_string( $v ) || '' === $v ) {
			continue;
		}
		if ( in_array( $k, array( '_grade_dd', '_grade_level' ), true ) ) {
			continue;
		}
		if ( $cat || false !== strpos( $v, ',' ) ) {
			return null;
		}
		$cat = sanitize_title( wp_unslash( $v ) );
	}
	$all = mmsf2_cats();
	return $cat && isset( $all[ $cat ] ) ? get_term_by( 'slug', $cat, 'product_cat' ) : null;
}

/** True when this category's own words can show: live, or a preview. */
function mmsf2_term_on( $term ) {
	return $term && ( isset( $_GET['mm_new'] ) || in_array( 'cats', mmsf2_live(), true ) || in_array( $term->slug, mmsf2_live(), true ) ); // phpcs:ignore
}

function mmsf2_shop_html( $old ) {
	// Toluca, Dec 24 2026: keep this short so the resources start on the first screen. No Featured row, no photo tiles.
	$finder = function_exists( 'mmmd_finder_here' ) && mmmd_finder_here() ? mmmd_finder_html() : '';
	$h      = '<style>.mm-store-wrap .mm-feat-h,.mm-store-wrap .mm-posts-container{display:none!important}</style>';
	if ( ! $finder ) { // Links that open the shop already filtered.
		$t = mmsf2_term();
		if ( $t && mmsf2_term_on( $t ) ) {
			return $h . mmsf2_cat_html( $t );
		}
		return $h . '<section class="hero shop slim"><div class="w"><h1>Shop all resources</h1></div></section>';
	}
	// Everything that isn't only for Benchmark (Toluca, Dec 24 2026). Photos show the real pages. The winter ones leave on March 1.
	$winter = in_array( (int) current_time( 'n' ), array( 11, 12, 1, 2 ), true );
	$cards  = array(
		array( 'math-groups-made-easy', 'mathgroups', 'Math Groups Made Easy', 'Leveled games and task cards by standard' ),
		array( 'word-of-the-day-slides', 'wotd', 'Word of the Day', 'Daily word study slides, Grades 2 to 5' ),
		$winter ? array( '/product/mentor-texts-writing-prompts-theme-winter/', 'mentor', 'Winter Mentor Text Prompts', 'Writing prompts for snowy picture books' )
			: array( 'mentor-text-writing-prompts', 'mentor', 'Mentor Text Writing Prompts', 'Writing prompts for picture books' ),
		array( 'targeted-phonics-booklets', 'phonics', 'Targeted Phonics Booklets', 'Small group phonics for bigger kids' ),
		array( '/product/multi-paragraph-graphic-organizers-self-editing-checklist-bookmark/', 'organizers', 'Writing Organizers', 'Three ways to plan a longer piece' ),
		array( 'diagnostic-reading-assessments', 'readingtests', 'Diagnostic Reading Assessments', 'Find out which skill to teach next' ),
		array( 'interactive-math-practice-quizzes', 'mathslides', 'Interactive Math Practice', 'Digital slides and quizzes by standard' ),
		$winter ? array( '/?s=winter+writing+workshop&post_type=product', 'winter', 'Winter Writing Workshop', 'Free five day writing units, K to 6' ) : null,
		array( 'morpheme-workshop-morphology-routine', 'morpheme', 'Morpheme Workshop', 'Prefixes, suffixes and roots, step by step' ),
		array( 'comprehension-checkpoints', 'checkpoints', 'Comprehension Checkpoints', 'Quick reading checks, one skill at a time' ),
		array( 'fractured-fairytales-read-aloud-companion-packs', 'fairytales', 'Fractured Fairy Tales', 'Pages for eight funny read alouds' ),
		array( 'writing-rubrics-publishing-pages', 'rubrics', 'Writing Rubrics', 'With publishing pages, Grades 1 to 5' ),
		array( 'benchmark-comprehension-passages-questions', 'passages', 'Comprehension Passages', 'Print and go practice for any ELA curriculum' ),
		array( 'digital-reading-response-notebooks', 'notebook', 'Reading Response Notebooks', 'Digital prompts for each reading standard' ),
		array( 'benchmark-hands-on-word-work', 'handson', 'Hands-On Word Work', 'Sorts, riddles and word building for centers' ),
		array( '/product/famous-inventor-research-project-presentation-unit-2nd-5th/', 'inventor', 'Famous Inventor Project', 'Research, build and present, Grades 2 to 5' ),
		array( 'benchmark-word-work-pamphlets', 'pamphlets', 'Word Work Pamphlets', 'Weekly spelling, vocabulary and grammar' ),
		array( '/homeschool/', 'https://markersandminions.com/wp-content/uploads/2026/12/support-your-reasons-pages.jpg', 'Homeschool', 'What I&#8217;m teaching at home with my girls' ),
		array( '/math-freebies/', 'free', 'Free math resources', 'A new one in your inbox each day for five days' ),
	);
	$row = '';
	foreach ( array_filter( $cards ) as $c ) {
		$u = '/' === $c[0][0] ? home_url( $c[0] ) : get_term_link( $c[0], 'product_cat' );
		if ( is_wp_error( $u ) ) {
			continue;
		}
		$pic  = 0 === strpos( $c[1], 'http' ) ? $c[1] : plugins_url( 'assets/shop/' . ( 'free' === $c[1] ? 'free' : 'row-' . $c[1] ) . '.jpg', __DIR__ );
		$row .= '<li><a href="' . esc_url( $u ) . '"><img src="' . esc_url( $pic ) . '" alt="" width="480" height="320" loading="lazy"><span><b>' . $c[2] . '</b>' . $c[3] . '</span></a></li>';
	}
	return $h . '<section class="hero shop slim"><div class="w"><h1>What are you teaching?</h1>' . $finder . '</div></section>'
		. mmsf2_sub_banner()
		. '<div class="w nb"><div class="nbh"><b>Not using Benchmark? Start here.</b><span class="nbq">Ordering for a school? <a href="' . mmrd_utm( '/school-orders/', 'shop', 'school_orders' ) . '">Request a quote</a></span><span class="nbb"><button type="button" class="nba" data-d="-1" aria-label="Earlier resources"></button><button type="button" class="nbp" aria-label="Pause the moving pictures" aria-pressed="false"></button><button type="button" class="nba" data-d="1" aria-label="More resources"></button></span></div><div class="nbv"><ul>' . $row . '</ul></div></div>'
		. mmsf2_shop_js();
}

/**
 * Shorter version of the subscription banner, back near the top of the shop (Toluca, Dec 25 2026).
 * The old one at the top brought in 17 paid subscribers and 1 trial from Oct 1 to Dec 24. Its clicks are tagged
 * shop_banner; this one is shop_top. Compare the share of shop visitors who join around Feb 1.
 * Anyone with a subscription running doesn't see it.
 */
function mmsf2_sub_banner() {
	if ( ! function_exists( 'mmmd_promo_sub_url' ) || ! mmmd_promo_live()
		|| ( is_user_logged_in() && function_exists( 'mmmd_user_memberships' ) && mmmd_user_memberships( get_current_user_id() ) ) ) {
		return '';
	}
	$up = content_url( '/uploads/2026/10/' );
	$t  = '';
	foreach ( mmmd_promo_icons() as $name => $svg ) {
		$t .= '<span>' . $svg . esc_html( $name ) . '</span>';
	}
	return '<style>.mxs .mmst a{display:grid;grid-template-columns:1fr 210px auto;gap:18px;align-items:center;margin:18px 0 0;padding:0 24px 0 26px;border-radius:18px;overflow:hidden;color:#fff!important;text-decoration:none!important;background:radial-gradient(circle at 85% 20%,rgba(255,255,255,.18),transparent 40%),linear-gradient(120deg,#1d6f6f 0%,#2a8f8f 55%,#e9799a 130%)}'
		. '.mxs .mmst .t{padding:18px 0}.mxs .mmst h2{font-size:25px!important;line-height:1.2!important;font-weight:700!important;color:#fff!important;margin:0 0 4px!important;letter-spacing:-.01em;text-align:left}.mxs .mmst h2 em{font-style:normal;color:#ffe08a}.mxs .mmst p{font-size:15.5px;line-height:1.45;color:#fff;margin:0 0 10px!important;max-width:none}'
		. '.mxs .mmst .k{display:flex;flex-wrap:wrap;gap:6px}.mxs .mmst .k span{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);border-radius:999px;padding:5px 11px 5px 9px;font-size:13px;font-weight:600}.mxs .mmst svg{width:15px;height:15px;color:#ffe08a}'
		. '.mxs .mmst .a{position:relative;align-self:stretch}.mxs .mmst .a img{position:absolute;width:104px!important;height:auto!important;max-width:none;border-radius:5px;background:#fff;box-shadow:0 10px 22px rgba(0,0,0,.22)}.mxs .mmst .a img:first-child{right:92px;top:16px;transform:rotate(-7deg)}.mxs .mmst .a img:last-child{right:4px;top:24px;transform:rotate(6deg)}'
		. '.mxs .mmst .go{text-align:center;font-size:14px;font-weight:500}.mxs .mmst .go b{display:block;background:#fff;color:#1d6f6f;font-size:15px;font-weight:700;padding:12px 20px;margin:0 0 7px;border-radius:999px;white-space:nowrap}.mxs .mmst a:hover .go b{background:#ffe08a;color:#3a3410}.mxs .mmst a:focus-visible{outline:3px solid #ffe08a;outline-offset:3px}'
		. '@media(max-width:1000px){.mxs .mmst a{grid-template-columns:1fr auto}.mxs .mmst .a{display:none}}@media(max-width:760px){.mxs .mmst a{grid-template-columns:1fr;gap:12px;margin-top:14px;padding:16px}.mxs .mmst .t{padding:0}.mxs .mmst h2{font-size:20px!important}.mxs .mmst p{font-size:14.5px;margin:0!important}.mxs .mmst .k{display:none}.mxs .mmst .go{display:flex;align-items:center;gap:12px}.mxs .mmst .go b{margin:0}}</style>'
		. '<div class="w mmst"><a href="' . esc_url( mmmd_promo_sub_url( 'shop_top', 'shorter_banner' ) ) . '"><div class="t"><h2>Love it all? Get the <em>whole library</em> for your grade.</h2><p>Every resource for your grade, 1 to 5, plus tools to plan your week, build centers and run your day.</p><div class="k">' . $t . '</div></div>'
		. '<div class="a" aria-hidden="true"><img src="' . esc_url( $up . 'hero-paper-passage.webp' ) . '" alt=""><img src="' . esc_url( $up . 'hero-paper-pamphlet.webp' ) . '" alt=""></div>'
		. '<div class="go"><b>See the subscription</b>from $' . esc_html( number_format( mmmd_promo_price( 'essentials' ) ) ) . ' a month</div></a></div>';
}

/** Turns the grade and unit buttons into two dropdowns, and moves the picture row. */
function mmsf2_shop_js() {
	return <<<'JS'
<script>document.addEventListener('DOMContentLoaded',function(){
var F=document.querySelector('.mxs .slim .mmf');if(F){
 var row=document.createElement('div');row.className='mmf-dd';
 [['g','Grade','Choose your grade','Grade'],['u','Unit','Choose your Benchmark Advance unit','Benchmark unit']].forEach(function(k){
  var s=document.createElement('select'),bs=F.querySelectorAll('.mmf-'+k[0]+' button');
  s.setAttribute('aria-label',k[2]);s.add(new Option(k[3],''));s.options[0].disabled=true;
  bs.forEach(function(b){s.add(new Option(k[1]+' '+b.textContent.trim(),b.dataset[k[0]]))});
  function set(el,x){if(el.disabled!==x)el.disabled=x}
  function sync(){var on='';bs.forEach(function(b,i){set(s.options[i+1],b.disabled);if(b.classList.contains('on'))on=b.dataset[k[0]]});s.value=on;set(s,k[0]==='u'&&!F.querySelector('.mmf-g .on'))}
  s.addEventListener('change',function(){bs.forEach(function(b){if(b.dataset[k[0]]===s.value)b.click()})});
  new MutationObserver(sync).observe(F,{subtree:true,attributes:true,attributeFilter:['class','disabled']});sync();row.appendChild(s);
 });
 F.insertBefore(row,F.firstChild);F.classList.add('dd');
}
var N=document.querySelector('.mxs .nb');if(!N)return;
var v=N.querySelector('.nbv'),u=v.firstElementChild,p=N.querySelector('.nbp'),still=matchMedia('(prefers-reduced-motion:reduce)').matches,off=still,hold=false,x=0,t=0,half;
var c=u.cloneNode(true);c.setAttribute('aria-hidden','true');c.querySelectorAll('a').forEach(function(a){a.tabIndex=-1});
if(still){p.hidden=true;return}
v.appendChild(c);
function step(n){if(t&&!off&&!hold){half=c.offsetLeft-u.offsetLeft;if(Math.abs(v.scrollLeft-x)>2)x=v.scrollLeft;x+=Math.min(n-t,60)*.036;if(x>=half)x-=half;v.scrollLeft=x}t=n;requestAnimationFrame(step)}
requestAnimationFrame(step);
['mouseenter','focusin','touchstart'].forEach(function(e){v.addEventListener(e,function(){hold=true},{passive:true})});
['mouseleave','focusout'].forEach(function(e){v.addEventListener(e,function(){hold=false;x=v.scrollLeft})});
v.addEventListener('touchend',function(){setTimeout(function(){hold=false;x=v.scrollLeft},2500)},{passive:true});
N.querySelectorAll('.nba').forEach(function(b){b.addEventListener('click',function(){half=c.offsetLeft-u.offsetLeft;var d=+b.dataset.d*(u.firstElementChild.offsetWidth+12)*(innerWidth>700?3:1);if(d<0&&v.scrollLeft+d<0)v.scrollLeft+=half;off=true;p.classList.add('off');p.setAttribute('aria-pressed',true);v.scrollTo({left:v.scrollLeft+d,behavior:'smooth'});setTimeout(function(){if(v.scrollLeft>=half)v.scrollLeft-=half;x=v.scrollLeft},700)})});
p.addEventListener('click',function(){off=!off;x=v.scrollLeft;p.classList.toggle('off',off);p.setAttribute('aria-pressed',off)});
});</script>
JS;
}

function mmsf2_cat_html( $term = null ) {
	$term = $term ? $term : get_queried_object();
	$all  = mmsf2_cats();
	$c    = isset( $all[ $term->slug ] ) ? $all[ $term->slug ] : array();
	$text = isset( $c['p'] ) ? $c['p'] : wp_trim_words( wp_strip_all_tags( $term->description ), 34 );
	$h    = '<section class="hero cat' . ( empty( $c['img'] ) ? ' plain' : '' ) . '"><div class="w"><div><nav class="crumb" aria-label="Breadcrumb"><a href="' . esc_url( home_url( '/shop/' ) ) . '">Shop</a>';
	foreach ( array_reverse( get_ancestors( $term->term_id, 'product_cat' ) ) as $a ) {
		$p = get_term( $a, 'product_cat' );
		$h .= ' <i>/</i> <a href="' . esc_url( get_term_link( $p ) ) . '">' . esc_html( $p->name ) . '</a>';
	}
	$h .= '</nav><h1>' . ( isset( $c['h'] ) ? $c['h'] : esc_html( $term->name ) ) . '</h1>' . ( $text ? '<p class="lede">' . wp_kses_post( $text ) . '</p>' : '' );
	$gr = empty( $c['grade'] ) ? mmsf2_cat_grades( $term ) : array();
	if ( ! empty( $c['grade'] ) ) { // A grade page asks for the subject instead.
		$now  = isset( $_GET['_subject_dd'] ) ? sanitize_title( wp_unslash( $_GET['_subject_dd'] ) ) : ''; // phpcs:ignore
		$base = add_query_arg( array_intersect_key( $_GET, array( 'mm_new' => 1 ) ), get_term_link( $term ) ); // phpcs:ignore
		$h   .= '<p class="q">What are you looking for?</p><div class="g subj">';
		foreach ( array( 'Benchmark Advance', 'Literacy', 'Math', 'Writing' ) as $n ) {
			$t = get_term_by( 'name', $n, 'product_cat' );
			if ( $t ) {
				$h .= '<a href="' . esc_url( add_query_arg( '_subject_dd', $t->slug, $base ) ) . '"' . ( $now === $t->slug ? ' class="on" aria-current="true"' : '' ) . '>' . esc_html( $n ) . '</a>';
			}
		}
		$h .= '</div>';
	}
	if ( count( $gr ) > 1 ) {
		$h .= '<p class="q">What grade do you teach?</p><div class="g" role="group" aria-label="Show one grade">';
		foreach ( $gr as $slug => $label ) {
			$h .= '<a href="' . esc_url( add_query_arg( '_grade_dd', $slug ) ) . '" data-grade="' . esc_attr( $slug ) . '" aria-label="' . esc_attr( 'K' === $label ? 'Kindergarten' : 'Grade ' . $label ) . '">' . esc_html( $label ) . '</a>';
		}
		$h .= '</div>';
	}
	if ( ! empty( $c['more'] ) ) {
		$h .= '<p class="more"><a href="' . mmrd_utm( $c['more'][0], 'category_page', 'typical_day' ) . '">' . esc_html( $c['more'][1] ) . ' &rarr;</a></p>';
	}
	$h .= '</div>';
	if ( ! empty( $c['img'] ) ) {
		$h .= '<div class="ph"><img src="' . esc_url( mmrd_photo( $c['img'] ) ) . '" alt="' . esc_attr( $c['alt'] ) . '" width="1600" height="900" fetchpriority="high"></div>';
	}
	$h .= '</div></section>';
	return $h;
}

add_filter( 'do_shortcode_tag', function ( $out ) {
	if ( ! is_string( $out ) || false === strpos( $out, 'class="mm-store' ) || false === strpos( $out, 'mm-store-row' ) || ! empty( $GLOBALS['mmsf2_done'] ) ) {
		return $out;
	}
	$which = mmsf2_on();
	if ( ! $which ) {
		return $out;
	}
	$GLOBALS['mmsf2_done'] = $which;
	return mmrd_css() . mmsf2_css() . '<div class="mx mxs">' . ( 'shop' === $which ? mmsf2_shop_html( $out ) : mmsf2_cat_html() ) . '</div>';
}, 60 );

function mmsf2_css() {
	return '<style>
.mxs{background:#fff;margin-top:-20px!important}.mxs .hero{background:var(--paper);padding:22px 0 24px}.mxs .hero>.w{display:grid;grid-template-columns:1.1fr 1fr;gap:20px 56px;align-items:center}.mxs .hero.plain>.w{grid-template-columns:1fr}
.mxs .hero h1{font-size:clamp(28px,2.9vw,37px)!important;text-wrap:balance}.mxs .hero .lede{margin-top:8px;font-size:17.5px;max-width:640px}.mxs .hero .g a{padding:10px 14px;min-width:48px}.mxs .hero .ph{height:226px}.mxs .hero .ph img{object-position:50% 8%}
.mxs .crumb{font-size:15px;margin-bottom:10px;color:var(--soft)}.mxs .crumb a{color:var(--mid)!important;font-weight:600}.mxs .crumb i{font-style:normal;opacity:.5;margin:0 3px}
.mxs .q{font-weight:700;margin:13px 0 7px!important}.mxs .hero .g a.on{background:var(--teal);border-color:var(--teal);color:#fff!important}
.mxs .rate{margin-top:16px!important;color:var(--soft);font-size:16px}.mxs .rate span{color:#c98a00}.mxs .rate b{color:var(--ink)}
.mxs .ways{padding:28px 0 6px}.mxs .ways h2{font-size:24px!important;margin-bottom:14px!important}
.mxs .tiles{display:grid;grid-template-columns:repeat(6,1fr);gap:14px}.mxs .shop~.ways .tiles{grid-template-columns:repeat(4,1fr)}
.mxs .tiles a{display:block;overflow:hidden;background:#fff;border:1.5px solid var(--line);border-radius:16px;color:var(--soft)!important;font-size:15.5px;line-height:1.38;transition:border-color .15s}.mxs .tiles em{font-style:normal;display:block;margin-top:2px}.mxs .cat~.ways .tiles em{display:none}.mxs .tiles a:hover{border-color:var(--mid)}
.mxs .tiles img{width:100%;height:auto;aspect-ratio:16/8.6;object-fit:cover}.mxs .tiles span{display:block;padding:9px 12px 11px}.mxs .tiles b{display:block;color:var(--teal);font-size:16px;line-height:1.25}
.mxs .shop~.ways .tiles b{font-size:18px}.mxs .shop~.ways .tiles span{padding:11px 15px 14px}
.mxs .po{margin-top:18px!important;color:var(--soft)}.mxs .po b{color:var(--ink)}.mxs .po a{color:var(--mid)!important;font-weight:700}.mxs .more{margin-top:14px!important}.mxs .more a{color:var(--mid)!important;font-weight:700;text-decoration:underline!important;text-underline-offset:3px}
.mxs .mmf{margin:0!important;padding:24px 24px 18px;width:100%}.mxs .mmf-head{display:none}.mxs .hero>.w:has(.mmf-grp){grid-template-columns:1fr!important}.mxs .slim .mmf:not(:has(.mmf-grp)) .mmf-out,.mxs .slim .mmf:not(:has(.mmf-grp)) .mmf-edrow{display:none!important}
.mxs .shop>.w{grid-template-columns:1fr 1.05fr}.mxs .mmf-row{justify-content:flex-start}.mxs .mmf-lab{width:52px;text-align:left}.mxs .mmf-chips{display:grid;grid-template-columns:repeat(5,1fr);flex:1;gap:8px}.mxs .mmf-chips button{min-width:0!important;width:100%;height:48px!important;font-size:16.5px!important}.mxs .mmf-chips button:disabled{opacity:.55}.mxs .mmf-u{align-self:stretch}.mxs .mmf.ready .mmf-ed{max-width:none;flex:1}
.mm-store-wrap .mm-store-name{display:none}.tax-product_cat .mm-store-wrap .mm-feat-h,.tax-product_cat .mm-store-wrap .mm-posts-container{display:none!important}
.mmsf-strip{grid-column:1/-1!important;width:100%!important;max-width:none!important;float:none!important;list-style:none;margin:0!important;padding:0!important;border:0!important;box-shadow:none!important;background:none!important}
.mmsf-strip div{display:flex;align-items:center;justify-content:space-between;gap:14px 26px;flex-wrap:wrap;background:#E4F1EE;border-radius:18px;padding:20px 24px;font-family:Outfit,system-ui,sans-serif;color:#52605f;font-size:16.5px;line-height:1.45}
.mmsf-strip b{display:block;color:#145252;font-size:20px;line-height:1.25;margin-bottom:3px}.mmsf-strip p{margin:0!important;max-width:410px}.mmsf-strip span{white-space:nowrap}
.mmsf-strip a{font-weight:700;display:inline-block;border-radius:999px;padding:12px 22px;text-decoration:none!important;background:#145252;color:#fff!important}.mmsf-strip a+a{background:none;color:#145252!important;text-decoration:underline!important;padding:12px 8px;text-underline-offset:3px}
.mxs .slim{padding:13px 0}.mxs .slim h1{font-size:clamp(22px,2.1vw,27px)!important;white-space:nowrap}.mxs .slim>.w{grid-template-columns:auto minmax(0,1fr);gap:10px 26px;align-items:center}
.mxs .slim .mmf{background:none;border:0;box-shadow:none;padding:0;border-radius:0}.mxs .slim .mmf-g,.mxs .slim .mmf-u{display:none}.mxs .slim .mmf-row:has(.mmf-g),.mxs .slim .mmf-row:has(.mmf-u){display:none}html{overflow-x:clip}.mmf-dd{display:flex;gap:10px}.mxs .mmf-dd select{height:46px;width:200px;min-width:0;margin:0;padding:0 36px 0 18px;border:1.5px solid #cfe0dd;border-radius:999px;background:#fff url("data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2714%27 height=%279%27 fill=%27none%27 stroke=%27%23145252%27 stroke-width=%272.2%27 stroke-linecap=%27round%27%3E%3Cpath d=%27M1.5 1.5 7 7l5.5-5.5%27/%3E%3C/svg%3E") no-repeat right 17px center;-webkit-appearance:none;appearance:none;font:600 16.5px Outfit,system-ui,sans-serif;color:var(--ink);cursor:pointer}.mxs .mmf-dd select:disabled{opacity:.55;cursor:default}.mxs .mmf-dd select:focus-visible{outline:3px solid #9fd0ca;outline-offset:2px}.mxs .slim .mmf-out:not(:empty){background:#fff;border:1px solid var(--line);border-radius:18px;padding:18px;margin-top:14px}
.mxs .hero .g.subj{display:flex!important;flex-wrap:wrap}.mxs .hero .g.subj a{flex:none!important;width:auto!important;white-space:nowrap;padding:10px 15px!important}.mxs .nb{padding-top:14px}.mxs .nbh{display:flex;align-items:center;gap:6px 18px;font-size:16px;color:var(--soft)}.mxs .nbh>b{color:var(--ink);margin-right:auto}.mxs .nbq{font-size:15.5px}.mxs .nbq a{color:var(--mid)!important;font-weight:600;text-decoration:underline!important;text-underline-offset:3px}.mxs .nbb{display:flex;gap:6px}.mxs .nba{all:unset;box-sizing:border-box;width:30px;height:30px;border-radius:50%;border:1.5px solid #cfe0dd;cursor:pointer;display:grid;place-items:center}.mxs .nba:focus-visible{outline:3px solid #9fd0ca}.mxs .nba:hover,.mxs .nbp:hover{background:#E4F1EE}.mxs .nba:before{content:"";width:8px;height:8px;border:solid var(--mid);border-width:2.5px 2.5px 0 0;transform:rotate(45deg);margin-left:-3px}.mxs .nba[data-d="-1"]:before{transform:rotate(-135deg);margin:0 -3px 0 0}.mxs .nbp{all:unset;box-sizing:border-box;width:30px;height:30px;border-radius:50%;border:1.5px solid #cfe0dd;cursor:pointer;display:grid;place-items:center;flex:none}.mxs .nbp[hidden]{display:none}.mxs .nbp:focus-visible{outline:3px solid #9fd0ca}.mxs .nbp:before{content:"";width:9px;height:10px;box-sizing:border-box;border:solid var(--mid);border-width:0 3px;}.mxs .nbp.off:before{width:0;height:0;border:solid transparent;border-width:5px 0 5px 9px;border-left-color:var(--mid);margin-left:2px}.mxs .nbv{display:flex;gap:12px;overflow-x:auto;scrollbar-width:none;margin-top:10px;border-radius:14px}.mxs .nbv::-webkit-scrollbar{display:none}.mxs .nbv ul{display:flex;gap:12px;margin:0!important;padding:0!important;list-style:none;flex:none}.mxs .nbv li{margin:0;padding:0;flex:none}.mxs .nbv a{display:flex;align-items:center;width:334px;height:106px;border:1px solid var(--line);border-radius:14px;overflow:hidden;background:#fff;text-decoration:none!important;color:var(--soft)!important;font-size:14.5px;line-height:1.3}.mxs .nbv a:hover{border-color:var(--mid)}.mxs .nbv img{width:159px;height:106px!important;object-fit:cover;flex:none;border-radius:0}.mxs .nbv span{padding:0 12px}.mxs .nbv b{display:block;color:var(--deep,#145252);font-size:16px;line-height:1.2;margin-bottom:3px}
@media(max-width:600px){.mxs .slim{padding:12px 0!important}.mxs .slim>.w{grid-template-columns:1fr;gap:8px}.mxs .mmf-dd select{flex:1;width:auto}.mxs .nbh{flex-wrap:wrap}.mxs .nbq{order:3;width:100%;font-size:14.5px}.mxs .nbv a{width:286px;height:92px;font-size:13.5px}.mxs .nbv img{width:128px;height:92px!important}.mxs .nbv b{font-size:15px}}
@media(max-width:1000px){.mxs .shop~.ways .tiles,.mxs .tiles{grid-template-columns:repeat(3,1fr)}.mxs .shop~.ways .tiles{grid-template-columns:1fr 1fr}}
@media(max-width:860px){.mxs .hero>.w,.mxs .shop>.w{grid-template-columns:1fr}.mxs .hero .ph{order:-1;aspect-ratio:16/7}}
@media(max-width:600px){.mxs{margin-top:0!important}.mxs .hero{padding:26px 0 28px}.mxs .hero .ph{display:none}.mxs .hero .g{display:grid;grid-template-columns:repeat(7,1fr);gap:6px}.mxs .hero .g a{min-width:0;padding:13px 0}.mxs .tiles{gap:9px;grid-template-columns:repeat(3,1fr)}.mxs .tiles a{border-radius:12px}.mxs .tiles span{padding:7px 8px 9px}.mxs .cat~.ways .tiles b{font-size:12.6px;overflow-wrap:normal;word-break:normal;hyphens:none}.mxs .shop~.ways .tiles{grid-template-columns:1fr 1fr}.mxs .shop~.ways .tiles b{font-size:16px}.mxs .shop~.ways .tiles span{padding:9px 11px 12px;font-size:14px}.mxs .mmf{padding:18px 14px}.mxs .mmf-row{align-items:stretch}.mxs .mmf-u button{width:auto}.mmsf-strip div{padding:18px}}
</style>';
}

add_action( 'wp_footer', function () {
	if ( empty( $GLOBALS['mmsf2_done'] ) ) {
		return;
	}
	$strip = '';
	if ( function_exists( 'mmmd_promo_sub_url' ) && mmmd_promo_live() ) {
		$strip = '<div><p><b>Want everything for your grade?</b>The subscription starts at $' . esc_html( number_format( mmmd_promo_price( 'essentials' ) ) ) . ' a month and comes with the Weekly Planner, Center Builder and Classroom Display.</p><span><a href="' . esc_url( mmmd_promo_sub_url( 'shop_strip', $GLOBALS['mmsf2_done'] ) ) . '">See the subscription</a><a href="' . mmrd_utm( '/try/', 'shop_strip', 'free_trial' ) . '">Try it free</a></span></div>';
	}
	?>
<script>(function(){
var S=<?php echo wp_json_encode( $strip ); ?>;
function strip(){if(!S)return;var u=document.querySelector('.facetwp-template .elementor-loop-container');if(!u)return;var old=u.querySelector('.mmsf-strip');if(old)old.remove();var k=[].slice.call(u.querySelectorAll(':scope > .e-loop-item, :scope > .product')),c=getComputedStyle(u).gridTemplateColumns.split(' ').length,n=c<2?3:(c<3?4:c*2);if(k.length<n)return;var l=document.createElement('div');l.className='mmsf-strip';l.innerHTML=S;k[n-1].insertAdjacentElement('afterend',l)}
function sel(){return document.querySelector('.facetwp-facet-grade_dd select')}
function mark(){var s=sel(),v=s?s.value:(new URLSearchParams(location.search).get('_grade_dd')||'');document.querySelectorAll('.mxs [data-grade]').forEach(function(a){var on=!!v&&a.dataset.grade===v;a.classList.toggle('on',on);if(on)a.setAttribute('aria-current','true');else a.removeAttribute('aria-current')})}
function go(){strip();mark()}
document.addEventListener('facetwp-loaded',go);if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',go);else go();
document.addEventListener('click',function(e){if(e.target.closest('.mm-allhead-w'))setTimeout(strip,60)});
document.addEventListener('click',function(e){var a=e.target.closest('.mxs [data-grade]');if(!a)return;var s=sel();if(!s||![].some.call(s.options,function(o){return o.value===a.dataset.grade}))return;e.preventDefault();s.value=s.value===a.dataset.grade?'':a.dataset.grade;s.dispatchEvent(new Event('change',{bubbles:true}));if(window.jQuery)jQuery(s).trigger('change');mark();var t=document.querySelector('.mm-allhead-w')||document.querySelector('.facetwp-template');if(t)window.scrollTo({top:t.getBoundingClientRect().top+scrollY-110,behavior:'smooth'})});
})();</script>
	<?php
}, 40 );

/* ---- Below the resources: what's inside, questions, and the same questions for search engines and chatbots ---- */

function mmsf2_links( $html ) {
	return preg_replace_callback( '#href="([a-z0-9-]+)"#', function ( $m ) {
		$u = get_term_link( $m[1], 'product_cat' );
		$u = is_wp_error( $u ) ? home_url( '/shop/' ) : $u;
		return 'href="' . esc_url( isset( $_GET['mm_new'] ) ? add_query_arg( 'mm_new', 1, $u ) : $u ) . '"'; // phpcs:ignore
	}, $html );
}

add_action( 'wp_footer', function () {
	$term = mmsf2_on() ? mmsf2_term() : null;
	if ( ! $term || ! ( isset( $_GET['mm_new'] ) || in_array( $term->slug, mmsf2_words_live(), true ) ) ) { // phpcs:ignore
		return;
	}
	$all = mmsf2_cats();
	if ( empty( $all[ $term->slug ]['faq'] ) ) {
		return;
	}
	$c = $all[ $term->slug ];
	$h = '<div class="mx mxs mxs-more"><section><div class="w"><div><h2>' . ( empty( $c['broad'] ) && empty( $c['grade'] ) ? 'What you&#8217;ll get' : 'What you&#8217;ll find here' ) . '</h2><ul>';
	foreach ( $c['in'] as $li ) {
		$h .= '<li>' . mmsf2_links( $li ) . '</li>';
	}
	$h .= '</ul><p class="me">I&#8217;m Toluca Rivers. I taught second and third grade, I&#8217;ve been in education for 13 years, and I make these for teachers.' . ( preg_match( '/^(math|literacy|diagnostic|word-of|teacher-tools)/', $term->slug ) ? '' : ' Markers and Minions isn&#8217;t affiliated with Benchmark Education Company.' ) . '</p></div><div><h2>Questions teachers ask</h2>';
	$ld = array();
	foreach ( $c['faq'] as $k => $f ) {
		$h   .= '<details' . ( $k ? '' : ' open' ) . '><summary>' . $f[0] . '</summary><p>' . mmsf2_links( $f[1] ) . '</p></details>';
		$ld[] = array( '@type' => 'Question', 'name' => html_entity_decode( $f[0], ENT_QUOTES, 'UTF-8' ), 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => html_entity_decode( wp_strip_all_tags( $f[1] ), ENT_QUOTES, 'UTF-8' ) ) );
	}
	$h .= '</div></div></section></div>';
	echo $h . '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld ) ) . '</script>'; // phpcs:ignore
	echo '<style>.mxs-more{margin-top:44px!important}.mxs-more section{background:var(--paper);padding:46px 0 52px}.mxs-more .w{display:grid;grid-template-columns:1fr 1.15fr;gap:34px 64px;align-items:start}.mxs-more h2{font-size:28px!important;margin-bottom:12px!important}.mxs-more ul{margin:0;padding-left:20px}.mxs-more li{margin-bottom:9px}.mxs-more li a{color:var(--mid)!important;font-weight:600;text-decoration:underline!important;text-underline-offset:3px}.mxs-more details a{color:var(--mid)!important;font-weight:600;text-decoration:underline!important;text-underline-offset:3px}.mxs-more .me{margin-top:20px!important;color:var(--soft);font-size:15.5px}.mxs-more details:first-of-type{padding-top:0}@media(max-width:860px){.mxs-more .w{grid-template-columns:1fr}}</style>';
}, 3 );

/* ---- What Google shows ---- */

function mmsf2_seo( $k ) {
	$t = mmsf2_on() ? mmsf2_term() : null;
	if ( ! mmsf2_term_on( $t ) ) {
		return '';
	}
	$all = mmsf2_cats();
	return isset( $all[ $t->slug ][ $k ] ) ? str_replace( '{g}', mmsf2_range( $t ), $all[ $t->slug ][ $k ] ) : '';
}
foreach ( array( 'wpseo_title' => 'title', 'wpseo_opengraph_title' => 'title', 'wpseo_metadesc' => 'desc', 'wpseo_opengraph_desc' => 'desc' ) as $mmsf2_f => $mmsf2_k ) {
	add_filter( $mmsf2_f, function ( $v ) use ( $mmsf2_k ) {
		$n = mmsf2_seo( $mmsf2_k );
		return $n ? $n : $v;
	}, 99 );
}
// A shop link filtered to one category is the same page as that category, so tell Google which one to keep.
foreach ( array( 'wpseo_canonical', 'wpseo_opengraph_url' ) as $mmsf2_f ) {
	add_filter( $mmsf2_f, function ( $v ) {
		$t = is_shop() && mmsf2_on() ? mmsf2_term() : null;
		return mmsf2_term_on( $t ) ? get_term_link( $t ) : $v;
	}, 99 );
}

// Product names in the shop lists were all coded as the page's main heading. One main heading per page is clearer for Google.
add_filter( 'elementor/widget/render_content', function ( $html, $w ) {
	if ( 'woocommerce-product-title' !== $w->get_name() || get_the_ID() === get_queried_object_id() || ! ( isset( $_GET['mm_new'] ) || mmsf2_words_live() ) ) { // phpcs:ignore
		return $html;
	}
	return preg_replace( '#<(/?)h1\\b#', '<$1h2', $html );
}, 10, 2 );
