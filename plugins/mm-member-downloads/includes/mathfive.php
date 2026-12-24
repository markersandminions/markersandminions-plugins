<?php
/**
 * Five Days of Math Freebies, on the website (Dec 24, 2026).
 *
 * [mm_math_five]  the sign up page. The site adds the email to Kit form 10128724 (kitjoin.php), so nobody leaves the site.
 * [mm_math_files] the download page every email links to: ?freebie=1 to 5 (WordPress keeps "day" for itself) and, if known, &grade=1 to 5.
 * The grade is saved in Kit with her general grade tags (First Grade Teachers and so on), not the BA ones, since these teachers may not use Benchmark.
 * The files are in assets/freebies/math. One skill per grade runs through all five days.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMF5_FORM', 10128724 ); // Kit: MATH - 2026 Five Days of Math Freebies.

function mmf5_grades() {
	return array(
		'1' => array( 'tens and ones', '1.NBT.2', 'Tens and Ones Go Fish', 'first-grade-math-centers-and-groups-1-nbt-2-tens-and-ones-leveled-task-cards-games', 'first' ),
		'2' => array( 'adding and subtracting two-digit numbers', '2.NBT.5', 'Two-Digit Bump', 'second-grade-math-centers-and-groups-2-nbt-5-addition-and-subtraction-leveled-task-cards-games', 'second' ),
		'3' => array( 'area and multiplication', '3.MD.7', 'Area Bump', 'third-grade-math-centers-and-groups-3-md-7-area-and-multiplication-leveled-task-cards-games', 'third' ),
		'4' => array( 'equivalent fractions', '4.NF.1', 'Equivalent Fraction Go Fish', 'fourth-grade-math-centers-and-groups-4-nf-1-equivalent-fractions-leveled-task-cards-games', 'fourth' ),
		'5' => array( 'adding and subtracting unlike fractions', '5.NF.1', 'Fraction Race', 'fifth-grade-math-centers-and-groups-5-nf-1-add-and-subtract-unlike-fractions-leveled-task-cards-games', 'fifth' ),
	);
}

/** The words for each day. {skill} and {game} change with the grade. */
function mmf5_days() {
	return array(
		1 => array( 'A quick pre-assessment', 'Three questions on {skill} that show you who needs what, with a guide for sorting your groups.' ),
		2 => array( 'A math groups planner', 'Write in your three groups and map out the week. I started it for you with {skill}.' ),
		3 => array( '{game}', 'A partner game your students can run on their own while you teach a small group.' ),
		4 => array( 'Task cards at three levels', 'Eight cards on {skill} for your table, with a problem solving mat and an answer key.' ),
		5 => array( 'A week of Math Daily Spiral Review', 'Five days of quick warm-up questions to play on your board. There&#8217;s nothing to print.' ),
	);
}

function mmf5_page( $slug, $args = array() ) {
	return add_query_arg( $args, home_url( '/' . $slug . '/' ) );
}

/** Everything both pages need, by grade and day. */
function mmf5_data( $medium ) {
	$base = plugins_url( 'assets/freebies/math/', __DIR__ );
	$utm  = array( 'utm_source' => 'website', 'utm_medium' => $medium, 'utm_campaign' => 'math-five-days-2026' );
	$out  = array();
	foreach ( mmf5_grades() as $g => $v ) {
		foreach ( mmf5_days() as $d => $w ) {
			$swap = function ( $s ) use ( $v ) {
				return str_replace( array( '{skill}', '{game}' ), array( $v[0], $v[2] ), $s );
			};
			$more = 1 === $d ? array( 'See an assessment for every skill', '/product/diagnostic-math-assessments-' . $v[4] . '-grade/' )
				: ( 2 === $d ? array( 'See all the math games', '/math-groups-made-easy/' )
				: ( 5 === $d ? array( 'See the full year', '/product/math-daily-spiral-review-grade-' . $g . '/' )
				: array( 'See the full ' . $v[1] . ' pack', '/product/' . $v[3] . '/' ) ) );
			$out[ $g ][ $d ] = array(
				't'  => $swap( $w[0] ),
				'p'  => $swap( $w[1] ),
				'i'  => 5 === $d ? content_url( 'uploads/2026/12/math-daily-spiral-review-grade-' . $g . '.jpg' ) : $base . 'th-' . $d . '-' . $g . '.jpg?v=3',
				'f'  => 5 === $d ? home_url( '/math-daily-spiral-review/?grade=' . $g ) : $base . 'math-freebie-day-' . $d . '-grade-' . $g . '.pdf?v=3',
				'm'  => $more[0],
				'mu' => add_query_arg( $utm + array( 'utm_content' => 'g' . $g . '-day' . $d ), home_url( $more[1] ) ),
			);
		}
	}
	return $out;
}

function mmf5_css() {
	return '<style>
body.mm-home .mmf-news,body.mm-home .mmth-door{display:none!important}
.mxf .hero{padding:44px 0 58px}.mxf .hero .w{display:grid;grid-template-columns:1.05fr 1fr;gap:54px;align-items:center}
.mxf .hero h1{font-size:clamp(32px,4.1vw,50px)!important;text-wrap:balance}.mxf .hero .lede{margin:14px 0 24px}.mxf .hero .ph{aspect-ratio:16/9}
.mxf .card{background:#fff;border-radius:26px;padding:30px 28px;box-shadow:0 16px 44px rgba(20,60,60,.10)}
.mxf .card h2{font-size:27px!important;margin-bottom:16px!important}.mxf .q{font-weight:700;margin:0 0 9px!important}
.mxf .g button{flex:1 1 0;min-width:46px}.mxf .card .g{margin-bottom:18px}
.mxf label{display:block;font-weight:700;margin-bottom:14px}.mxf input[type=text],.mxf input[type=email]{display:block;width:100%;margin-top:6px;border:2px solid #d9d0c1!important;border-radius:14px!important;background:#fff!important;padding:13px 15px!important;font:400 17px/1.3 Outfit,sans-serif!important;color:var(--ink)!important;height:auto!important;box-shadow:none!important}.mxf input:focus{border-color:var(--teal)!important;outline:3px solid #cfe6e3!important}
.mxf .tip{font-weight:400;font-size:15px;color:var(--soft);display:block;margin-top:6px}.mxf form .b{width:100%}.mxf .need{min-height:22px;margin:0 0 8px!important;font-size:15.5px;color:#a3324f;font-weight:600}
.mxf .fine{font-size:15px;color:var(--soft);margin-top:12px!important;text-align:center}.mxf .hp{position:absolute!important;left:-9999px!important}
.mxf .done{text-align:left;outline:0!important}.mxf .done p{margin:10px 0 18px!important;color:var(--soft)}
.mxf .rowt{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:18px 30px;margin-bottom:26px}.mxf .rowt .g button{flex:0 0 auto}.mxf .rowt .lede{margin-top:8px}
.mxf .five{display:grid;grid-template-columns:repeat(6,1fr);gap:20px}.mxf .day{grid-column:span 2;background:#fff;border-radius:20px;overflow:hidden;border:1px solid var(--line)}.mxf .day:nth-child(n+4){grid-column:span 3;display:grid;grid-template-columns:1.05fr 1fr;align-items:center}
.mxf .day img{width:100%;aspect-ratio:7/5;object-fit:cover;object-position:top}.mxf .day:nth-child(n+4) img{height:100%}
.mxf .day>div{padding:18px 20px 22px}.mxf .day b{display:block;color:var(--pink);font-size:15.5px;margin-bottom:3px}.mxf .day p{color:var(--soft);font-size:16px;margin-top:6px}
.mxf .tabs{display:flex;flex-wrap:wrap;gap:8px;margin:22px 0 26px}.mxf .tabs button{all:unset;box-sizing:border-box;cursor:pointer;font-weight:700;padding:12px 22px;border-radius:999px;background:#fff;border:2px solid #d9d0c1;color:var(--teal)}.mxf .tabs button.on{background:var(--teal);border-color:var(--teal);color:#fff}
.mxf .get{display:grid;grid-template-columns:1.1fr 1fr;gap:44px;align-items:center;background:#fff;border-radius:26px;padding:26px}.mxf .get img{width:100%;border-radius:18px;aspect-ratio:7/5;object-fit:cover;object-position:top}.mxf .get b.d{color:var(--pink)}.mxf .get p{margin:10px 0 22px!important;color:var(--soft);font-size:18px}.mxf .get h2{margin-top:4px!important}.mxf .get .more{display:inline-block;margin-top:18px;font-weight:700;color:var(--teal)!important;text-decoration:underline!important;text-underline-offset:3px}
.mxf .fl{padding:40px 0 70px}.mxf .gr{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:18px}.mxf .gr .q{margin:0!important}.mxf .gr .g button{flex:0 0 auto}
@media(max-width:960px){.mxf .hero .w,.mxf .get{grid-template-columns:1fr;gap:26px}.mxf .day,.mxf .day:nth-child(n+4){grid-column:span 3;display:block}.mxf .day:last-child{grid-column:1/-1}}
@media(max-width:600px){.mxf .hero{padding:24px 0 40px}.mxf .hero .ph{display:none}.mxf .hero .lede{margin-bottom:0}.mxf .card{padding:22px 18px}.mxf .day,.mxf .day:nth-child(n+4){grid-column:1/-1}.mxf .get{padding:16px}.mxf .tabs{display:grid;grid-template-columns:repeat(5,1fr);gap:6px}.mxf .tabs button{padding:12px 0;text-align:center;font-size:15px}.mxf .g button{min-width:46px;padding:13px 8px}}
</style>';
}

function mmf5_grade_buttons( $label ) {
	$h = '<div class="g" role="group" aria-label="' . esc_attr( $label ) . '">';
	foreach ( array_keys( mmf5_grades() ) as $g ) {
		$h .= '<button type="button" data-g="' . esc_attr( $g ) . '" aria-pressed="false" aria-label="Grade ' . esc_attr( $g ) . '">' . esc_html( $g ) . '</button>';
	}
	return $h . '</div>';
}

add_shortcode( 'mm_math_five', function () {
	$cfg = array( 'd' => mmf5_data( 'math_freebies_page' ), 'files' => mmf5_page( 'your-math-freebies' ), 'form' => MMF5_FORM, 'tags' => array( '1' => 1139816, '2' => 1139817, '3' => 1139819, '4' => 1139820, '5' => 1139822 ) );
	ob_start();
	echo mmrd_css() . mmf5_css(); // phpcs:ignore
	?>
<div class="mx mxf" id="mmf5">
<section class="hero"><div class="w">
 <div>
  <h1>Five days of math freebies for your small groups</h1>
  <p class="lede">We&#8217;ll stick with one skill for your grade all week. You&#8217;ll find out who needs what, sort your groups, and have a game and task cards ready to go with it.</p>
  <div class="ph"><img src="<?php echo esc_url( mmrd_photo( 'math-groups-table-supplies.jpg' ) ); ?>" alt="A leveled math game and task cards on a small group table" width="1600" height="900" fetchpriority="high"></div>
 </div>
 <div class="card">
  <form novalidate>
   <h2>Where should I send them?</h2>
   <p class="q">What grade do you teach?</p>
   <?php echo mmf5_grade_buttons( 'What grade do you teach?' ); // phpcs:ignore ?>
   <label>First name<input type="text" name="first" autocomplete="given-name"></label>
   <label>Email<input type="email" name="email" autocomplete="email" required><span class="tip">Use your personal email if you can. School filters tend to block my emails.</span></label>
   <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
   <p class="need" role="status" aria-live="polite"></p>
   <button type="submit" class="b">Send me Day 1</button>
   <p class="fine">One email a day, and you can unsubscribe anytime.</p>
  </form>
  <div class="done" hidden tabindex="-1"><h2>You&#8217;re in!</h2><p>My emails go out Sunday to Thursday evenings, one a day. You don&#8217;t have to wait for Day 1 though, you can grab it right now.</p><a class="b" href="#">Get Day 1</a></div>
 </div>
</div></section>
<section class="s mint"><div class="w">
 <div class="rowt"><div><h2>Here&#8217;s what you&#8217;ll get</h2><p class="lede">Pick a grade to see the real pages.</p></div><?php echo mmf5_grade_buttons( 'See the pages for a grade' ); // phpcs:ignore ?></div>
 <div class="five" aria-live="polite"></div>
</div></section>
<script>
(function(){
var C=<?php echo wp_json_encode( $cfg ); ?>,R=document.getElementById('mmf5'),f=R.querySelector('form'),need=R.querySelector('.need'),done=R.querySelector('.done'),g='';
function draw(x){var h='';for(var d=1;d<6;d++){var v=C.d[x][d];h+='<div class="day"><img src="'+v.i+'" alt="" width="720" height="516" loading="lazy"><div><b>Day '+d+'</b><h3>'+v.t+'</h3><p>'+v.p+'</p></div></div>'}R.querySelector('.five').innerHTML=h}
function set(x,own){if(own){g=x;need.textContent=''}R.querySelectorAll('[data-g]').forEach(function(b){var on=b.dataset.g===x&&(own||g===x||!b.closest('form'));b.classList.toggle('on',on);b.setAttribute('aria-pressed',on)});draw(x)}
R.addEventListener('click',function(e){var b=e.target.closest('[data-g]');if(b)set(b.dataset.g,!!b.closest('form')||!g)});
var q=new URLSearchParams(location.search).get('grade');if(C.d[q])set(q,true);else set('3',false);
f.addEventListener('submit',function(e){e.preventDefault();var em=f.elements.email.value.trim();
 if(!g){need.textContent='Pick your grade first.';return}
 if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em)){need.textContent='That email doesn\'t look right. Can you check it?';f.elements.email.focus();return}
 var b=f.querySelector('.b');b.disabled=true;b.textContent='One moment...';need.textContent='';
 var ok=function(){try{localStorage.setItem('mmf5g',g)}catch(x){}done.querySelector('a').href=C.files+(C.files.indexOf('?')>-1?'&':'?')+'freebie=1&grade='+g;f.hidden=true;done.hidden=false;done.focus();if(window.fbq)fbq('track','Lead',{content_name:'Five Days of Math Freebies'});if(window.gtag)gtag('event','generate_lead',{method:'math_freebies'})};
 if(f.elements.website.value||/^staging/.test(location.host)){ok();return}
 var n=f.elements.first.value.trim(),bad=function(m){b.disabled=false;b.textContent='Send me Day 1';need.textContent=m||'That didn\'t go through. Please try again.'};
 window.mmKitJoin(C.form,em,n,C.tags[g]).then(ok,function(w){bad(w==='email'?'That email doesn\'t look right. Can you check it?':'')});
});
})();
</script>
</div>
	<?php
	return ob_get_clean();
} );

add_shortcode( 'mm_math_files', function () {
	$cfg = array( 'd' => mmf5_data( 'math_freebies_downloads' ) );
	ob_start();
	echo mmrd_css() . mmf5_css(); // phpcs:ignore
	?>
<div class="mx mxf" id="mmf5d"><section class="fl"><div class="w">
 <h1>Your math freebies</h1>
 <div class="gr"><p class="q">I teach grade</p><?php echo mmf5_grade_buttons( 'What grade do you teach?' ); // phpcs:ignore ?></div>
 <div class="tabs" role="group" aria-label="Day"><?php for ( $d = 1; $d < 6; $d++ ) : ?><button type="button" data-d="<?php echo (int) $d; ?>" aria-pressed="false">Day <?php echo (int) $d; ?></button><?php endfor; ?></div>
 <div class="get" aria-live="polite"></div>
</div></section>
<script>
(function(){
var C=<?php echo wp_json_encode( $cfg ); ?>,R=document.getElementById('mmf5d'),q=new URLSearchParams(location.search),g=q.get('grade'),d=q.get('freebie');
try{if(!C.d[g])g=localStorage.getItem('mmf5g')}catch(e){}
var picked=!!C.d[g];if(!picked)g='3';if(!/^[1-5]$/.test(d||''))d='1';
function draw(){R.querySelectorAll('[data-g]').forEach(function(b){var on=picked&&b.dataset.g===g;b.classList.toggle('on',on);b.setAttribute('aria-pressed',on)});R.querySelectorAll('[data-d]').forEach(function(b){var on=b.dataset.d===d;b.classList.toggle('on',on);b.setAttribute('aria-pressed',on)});
 var v=C.d[g][d],go=picked?(d==='5'?'<a class="b" href="'+v.f+'">Open the first five days</a>':'<a class="b" href="'+v.f+'" download>Download it</a>'):'<span class="b" style="opacity:.55;cursor:default">Pick your grade above</span>';
 R.querySelector('.get').innerHTML='<img src="'+v.i+'" alt="" width="720" height="516"><div><b class="d">Day '+d+(picked?', Grade '+g:'')+'</b><h2>'+v.t+'</h2><p>'+v.p+'</p>'+go+(picked?'<br><a class="more" href="'+v.mu+'">'+v.m+'</a>':'')+'</div>'}
R.addEventListener('click',function(e){var b=e.target.closest('[data-g],[data-d]');if(!b)return;if(b.dataset.g){g=b.dataset.g;picked=true;try{localStorage.setItem('mmf5g',g)}catch(x){}}else d=b.dataset.d;draw()});
draw();
})();
</script>
</div>
	<?php
	return ob_get_clean();
} );

/** Full width layout, the same way the block page does it. */
function mmf5_here() {
	$p = is_singular() ? get_post() : null;
	return $p && ( has_shortcode( $p->post_content, 'mm_math_five' ) || has_shortcode( $p->post_content, 'mm_math_files' ) );
}
add_filter( 'body_class', function ( $c ) {
	if ( mmf5_here() ) {
		$c[] = 'mm-home';
	}
	return $c;
} );
add_action( 'wp_head', function () {
	if ( mmf5_here() ) {
		echo '<style>body.mm-home .entry-header,body.mm-home .page-header,body.mm-home .elementor-widget-theme-page-title{display:none!important}body.mm-home #page,body.mm-home .site-main,body.mm-home .site-content{max-width:none!important;width:100%!important;padding:0!important}body.mm-home .entry-content{margin:0!important}</style>';
	}
}, 60 );

/** Makes the two pages once. After that they are normal pages. The download page stays out of Google. */
add_action( 'init', function () {
	if ( get_option( 'mmf5_pages_made' ) || ! add_option( 'mmf5_pages_made', time() ) ) {
		return;
	}
	$admin = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
	$pages = array(
		array( 'math-freebies', 'Five Days of Math Freebies', '[mm_math_five]', 'Get a free math resource each day for five days: a pre-assessment, a groups planner, a leveled game, task cards and daily review. Grades 1 to 5, any curriculum.', '' ),
		array( 'your-math-freebies', 'Your Math Freebies', '[mm_math_files]', '', '1' ),
	);
	foreach ( $pages as $p ) {
		if ( get_page_by_path( $p[0] ) ) {
			continue;
		}
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_author' => $admin ? (int) $admin[0] : 0, 'post_name' => $p[0], 'post_title' => $p[1], 'post_content' => $p[2], 'meta_input' => array_filter( array( '_yoast_wpseo_metadesc' => $p[3], '_yoast_wpseo_meta-robots-noindex' => $p[4] ) ) ) );
	}
}, 50 );
