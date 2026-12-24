<?php
/**
 * New layouts from the December 24, 2026 website audit: homepage, free trial page and the 90 minute Benchmark block page.
 *
 * Nothing here shows to visitors on its own:
 * - the homepage and trial page keep their current layout until mmrd_live() lists them, and can be seen early with ?mm_new=1
 * - the block page only shows on a page that has the [mm_block] shortcode
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Pages that use the new layout for everyone. Add 'home' or 'try' here to switch one on. */
function mmrd_live() {
	return array( 'home', 'try' );
}

function mmrd_on( $which ) {
	return in_array( $which, mmrd_live(), true ) || isset( $_GET['mm_new'] ); // phpcs:ignore
}

function mmrd_photo( $file ) {
	// Versions with classroom supplies on the tables come with the plugin.
	if ( false !== strpos( $file, '-supplies.jpg' ) || 0 === strpos( $file, 'block-' ) ) {
		return plugins_url( 'assets/redesign/' . $file, __DIR__ ) . '?v=5';
	}
	return 'https://markersandminions.com/wp-content/uploads/2026/12/' . $file;
}

function mmrd_utm( $path, $medium, $campaign ) {
	return esc_url( add_query_arg( array( 'utm_source' => 'website', 'utm_medium' => $medium, 'utm_campaign' => $campaign ), home_url( $path ) ) );
}

add_filter( 'body_class', function ( $c ) {
	$p = is_singular() ? get_post() : null;
	if ( $p && has_shortcode( $p->post_content, 'mm_block' ) ) {
		$c[] = 'mm-home';
		$c[] = 'mm-block-page';
	}
	return $c;
} );

add_action( 'wp_head', function () {
	$p = is_singular() ? get_post() : null;
	if ( $p && has_shortcode( $p->post_content, 'mm_block' ) ) {
		echo '<style>body.mm-home .entry-header,body.mm-home .page-header,body.mm-home .elementor-widget-theme-page-title{display:none!important}body.mm-home #page,body.mm-home .site-main,body.mm-home .site-content{max-width:none!important;width:100%!important;padding:0!important}body.mm-home .entry-content{margin:0!important}</style>';
	}
}, 60 );

/** Styles shared by all three pages. */
function mmrd_css() {
	return '<style>
.mx{--teal:#145252;--mid:#397E83;--pink:#C9527A;--ink:#1f2a2a;--soft:#52605f;--paper:#FBF7F1;--sand:#F4EBDD;--mint:#E4F1EE;--rose:#FBE7EA;--line:#e7dfd2;font-family:Outfit,system-ui,sans-serif;color:var(--ink);background:var(--paper);width:100vw;max-width:100vw;margin-left:calc(50% - 50vw)!important;margin-right:calc(50% - 50vw)!important;overflow-x:clip;font-size:17px;line-height:1.55}
.mx *{box-sizing:border-box}.mx p{margin:0}.mx img{display:block;max-width:100%}
.mx h1,.mx h2,.mx h3{font-family:Outfit,system-ui,sans-serif!important;color:var(--teal)!important;margin:0!important;letter-spacing:-.01em!important;text-transform:none!important}
.mx h1{font-size:clamp(34px,4.7vw,56px)!important;line-height:1.07!important;font-weight:700!important}
.mx h2{font-size:clamp(26px,3.2vw,38px)!important;line-height:1.15!important;font-weight:600!important}
.mx h3{font-size:20px!important;line-height:1.25!important;font-weight:600!important}
.mx a,.mx button,.mx summary{font-family:Outfit,system-ui,sans-serif!important}.mx a{text-decoration:none!important}
.mx .w{max-width:1180px;margin:0 auto;padding:0 24px}
.mx .s{padding:58px 0}.mx .s.white{background:#fff}.mx .s.mint{background:var(--mint)}.mx .s.sand{background:var(--sand)}
.mx .lede{font-size:19px;color:var(--soft);max-width:600px}
.mx .top{margin-bottom:30px}.mx .top .lede{margin-top:10px}
.mx .b{display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:16.5px;line-height:1.2;padding:15px 28px;border-radius:999px;border:2px solid var(--pink);background:var(--pink);color:#fff!important;transition:background .15s,border-color .15s;cursor:pointer}
.mx .b:hover{background:#a93f64;border-color:#a93f64}
.mx .b.o{background:transparent;border-color:var(--teal);color:var(--teal)!important}.mx .b.o:hover{background:var(--teal);color:#fff!important}
.mx .bs{display:flex;flex-wrap:wrap;gap:12px}
.mx .g{display:flex;flex-wrap:wrap;gap:8px}
.mx .g a,.mx .g button{all:unset;box-sizing:border-box;cursor:pointer;min-width:52px;text-align:center;font-weight:700;font-size:16px;line-height:1.2;padding:13px 17px;border-radius:14px;background:#fff;border:2px solid #d9d0c1;color:var(--teal)!important;transition:.15s}
.mx .g a:hover,.mx .g button:hover{border-color:var(--teal)}.mx .g button.on{background:var(--teal);border-color:var(--teal);color:#fff!important}
.mx a:focus-visible,.mx button:focus-visible,.mx summary:focus-visible{outline:3px solid #e0a100!important;outline-offset:3px}
.mx .ph{border-radius:22px;overflow:hidden;background:var(--sand)}.mx .ph img{width:100%;height:100%;object-fit:cover}
.mx .stars{color:#c98a00;letter-spacing:2px}
.mx .revs{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.mx .rev{background:#fff;border-radius:20px;padding:26px 24px;display:flex;flex-direction:column;gap:12px}
.mx .rev p{color:var(--ink)!important}.mx .rev cite{font-style:normal;color:var(--soft);font-size:15.5px;margin-top:auto}.mx .rev cite b{color:var(--ink);display:block}
.mx details{border-bottom:1px solid var(--line);padding:16px 0}.mx summary{cursor:pointer;font-weight:600;font-size:18px;color:var(--teal)}.mx details p{margin-top:8px;color:var(--soft)}
.mx .tm{font-size:13.5px;color:#66716f;text-align:center;max-width:760px;margin:0 auto}
@media(max-width:900px){.mx .revs{grid-template-columns:1fr}.mx .s{padding:48px 0}}
.mx li.product h2,.mx li.product .woocommerce-loop-product__title{font-size:15px!important;line-height:1.35!important;color:var(--ink)!important}
@media(max-width:600px){.mx .w{padding:0 18px}.mx .bs .b{flex:1 1 100%}}
@media(max-width:600px){.mxh .hero .g,.mxb .get .g{display:grid;grid-template-columns:repeat(7,1fr);gap:6px}.mxh .hero .g a,.mxb .get .g a{min-width:0;padding:13px 0}}
@media(prefers-reduced-motion:reduce){.mx *{transition:none!important;animation:none!important;scroll-behavior:auto!important}}
</style>';
}

/** Real reviews left on her products, word for word. */
function mmrd_reviews_html( $home = false ) {
	$r = array(
		array( 'As a teacher who is new to benchmark, this has helped me wrap my mind around what to accomplish in each lesson.', 'Emily G.', 'Planned for Me, 2nd grade' ),
		array( 'My students really enjoy working on their word work with these activity sheets. It made it easy to plan each week and didn&#8217;t seem like &#8220;busy&#8221; work.', 'Lindsey L.', 'Hands-On Word Work, 3rd grade' ),
		array( 'The built-in exit ticket in formats that mimic BA assessment question types saved so much time!', 'Jennifer M.', 'Close Reading Companions, 5th grade' ),
	);
	if ( $home ) {
		$r[0] = array( 'This is our first year using benchmark advance and I was SO overwhelmed the first couple of weeks&hellip;until I purchased this. These slides help me stay organized and now I don&#8217;t have to constantly read from the book. Life saver.', 'Marilee G.', 'Foundations and Routines Slides, kindergarten' );
	}
	$h = '<div class="revs">';
	foreach ( $r as $x ) {
		$h .= '<div class="rev"><span class="stars" role="img" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span><p>' . $x[0] . '</p><cite><b>' . $x[1] . '</b>' . $x[2] . '</cite></div>';
	}
	return $h . '</div>';
}

/* ============================== Homepage ============================== */

add_filter( 'do_shortcode_tag', function ( $out, $tag ) {
	if ( 'mm_home' === $tag && mmrd_on( 'home' ) ) {
		return mmrd_home();
	}
	if ( 'mmmd_trial' === $tag && mmrd_on( 'try' ) ) {
		return mmrd_try();
	}
	return $out;
}, 20, 2 );

function mmrd_home() {
	$shop   = home_url( '/shop/' );
	$grades = array( 'K' => 'kindergarten', '1' => 'first-grade', '2' => 'second-grade-shop-by-grade-level', '3' => 'third-grade-shop-by-grade-level', '4' => 'fourth-grade-shop-by-grade-level', '5' => 'fifth-grade-shop-by-grade-level', '6' => 'sixth-grade' );
	$sub    = mmrd_utm( '/subscription/', 'homepage', 'subscription' );
	$try    = mmrd_utm( '/try/', 'homepage', 'free_trial' );
	$new    = array(
		array( 'math-groups-table-supplies.jpg', 'Leveled math games laid out on a teacher table', 'Math Groups Made Easy', 'Small group math games by standard, for Grades 1 to 5.', home_url( '/math-groups-made-easy/' ) ),
		array( 'reading-desks-supplies.jpg', 'Reading assessment passages on two student desks', 'Diagnostic Reading Assessments', 'See what a student needs before you teach it, then show the growth.', $shop . '?_literacy=diagnostic-reading-assessments' ),
		array( 'block-comprehension-checkpoints.jpg', 'A Comprehension Checkpoint passage and questions on a desk', 'Comprehension Checkpoints', 'Sit down one-on-one after a skill and get a score for report cards.', $shop . '?_benchmark_advance=comprehension-checkpoints' ),
		array( 'subscription-famous-inventor-white-table.jpg', 'Famous Inventor research project pages and cards', 'Famous Inventor Project', 'A research and presentation unit for Grades 2 to 5.', home_url( '/product/famous-inventor-research-project-presentation-unit-2nd-5th/' ) ),
	);
	ob_start();
	echo mmrd_css(); // phpcs:ignore
	?>
<div class="mx mxh mmhm">
<style>
.mxh .hero{padding:44px 0 56px}
.mxh .hero .w{display:grid;grid-template-columns:1fr 1.05fr;gap:52px;align-items:center}
.mxh .hero h1{font-size:clamp(32px,3.9vw,48px)!important}.mxh .hero .lede{margin:16px 0 24px}
.mxh .done{display:grid;grid-template-columns:repeat(3,1fr);gap:0 28px}.mxh .done .ph{display:block;aspect-ratio:3/2;border-radius:20px;overflow:hidden;margin-bottom:18px}.mxh .done p{color:var(--soft);margin-top:6px}
.mxh .ask{font-weight:700;margin:0 0 10px!important}
.mxh .hero .ph{aspect-ratio:1.12/1}
.mxh .hero .bs{margin-top:22px}
.mxh .trust{margin-top:18px!important;font-size:16px;color:var(--soft)}
.mxh .nums{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;padding:26px 24px}
.mxh .nums b{display:block;font-size:27px;color:var(--teal);line-height:1.2}.mxh .nums span{color:var(--soft);font-size:15.5px}
.mxh .new{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.mxh .new a{color:var(--ink)!important;display:block}.mxh .new .ph{aspect-ratio:3/2;margin-bottom:14px}.mxh .new p{color:var(--soft);font-size:16px;margin-top:5px}
.mxh .new a:hover h3{text-decoration:underline}
.mxh .ways{display:grid;grid-template-columns:1fr 1.25fr 1fr;gap:20px;align-items:stretch}
.mxh .way{border-radius:22px;padding:30px 26px;background:#fff;display:flex;flex-direction:column;gap:12px}
.mxh .way p{color:var(--soft)}.mxh .way .b{align-self:flex-start;margin-top:auto}
.mxh .way.big{background:var(--teal)}.mxh .way.big h3{color:#fff!important;font-size:27px!important}.mxh .way.big p{color:#dcecea}.mxh .way.big .bs{margin-top:auto}.mxh .way.big .b{padding:14px 22px;font-size:16px}
.mxh .way.big .b.o{border-color:#fff;color:#fff!important}.mxh .way.big .b.o:hover{background:#fff;color:var(--teal)!important}
.mxh .two{display:grid;grid-template-columns:1fr 1fr;gap:52px;align-items:center}
.mxh .two .ph{aspect-ratio:4/3}.mxh .two .lede{margin:12px 0 20px}
.mxh .tools{list-style:none;margin:0 0 24px!important;padding:0!important}.mxh .tools li{padding:14px 0;border-bottom:1px solid #cfe3df;color:var(--soft)}.mxh .tools b{color:var(--ink);display:block}
.mxh .me{display:grid;grid-template-columns:300px 1fr;gap:48px;align-items:center;margin-bottom:46px}.mxh .me .ph{aspect-ratio:4/4.6}.mxh .me p{margin-top:12px;color:var(--soft);max-width:620px}
.mxh .free{display:grid;grid-template-columns:1fr 1fr;gap:20px}.mxh .free>div{border-radius:22px;padding:30px 28px;background:var(--rose);display:flex;flex-direction:column;gap:12px}.mxh .free>div+div{background:var(--mint)}.mxh .free .b{align-self:flex-start;margin-top:8px}
.mxh .rowh{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}.mxh .rowh a{font-weight:700;color:var(--teal)!important}
.mxh .mmhm-scroll{overflow:hidden;padding:6px 0}.mxh .mmhm-scroll ul.products{display:flex!important;flex-wrap:nowrap!important;gap:22px;width:max-content!important;margin:0!important}.mxh .mmhm-scroll ul.products::before,.mxh .mmhm-scroll ul.products::after{display:none!important}.mxh .mmhm-scroll ul.products li.product{flex:0 0 220px!important;width:220px!important;margin:0!important;float:none!important}
.mxh .mmhm-scroll.mmhm-on ul.products{animation:mxdrift 90s linear infinite}.mxh .mmhm-scroll:hover ul.products,.mxh .mmhm-scroll:focus-within ul.products{animation-play-state:paused}@keyframes mxdrift{to{transform:translateX(-50%)}}
.mxh .po{text-align:center;margin:0 auto 14px!important}.mxh .po a{color:var(--teal)!important;font-weight:700}
@media(max-width:960px){.mxh .hero .w,.mxh .two{grid-template-columns:1fr;gap:28px}.mxh .ways{grid-template-columns:1fr}.mxh .way.big{order:-1}.mxh .new{grid-template-columns:repeat(2,1fr)}.mxh .hero .ph{aspect-ratio:3/2}}
@media(max-width:900px){.mxh .done{grid-template-columns:1fr;gap:26px}}
@media(max-width:600px){.mxh .hero{padding:26px 0 36px}.mxh .nums{grid-template-columns:1fr 1fr;padding:22px 18px}.mxh .new{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;margin:0 -18px;padding:0 18px 8px}.mxh .new a{flex:0 0 76%;scroll-snap-align:center}.mxh .me{grid-template-columns:1fr;gap:22px}.mxh .me .ph{max-width:240px}.mxh .free{grid-template-columns:1fr}.mxh .mmhm-scroll ul.products li.product{flex-basis:170px!important;width:170px!important}}
@media(prefers-reduced-motion:reduce){.mxh .mmhm-scroll{overflow-x:auto}}
</style>
<section class="hero"><div class="w">
 <div>
  <h1>I make the curriculum you were handed easier to teach</h1>
  <p class="lede">If it has you feeling overwhelmed or defeated, you&#8217;re not the only one. I&#8217;m a former 2nd and 3rd grade teacher, and I&#8217;ll help you teach reading, writing and math your way, without making it all yourself.</p>
  <p class="ask" id="mxh-g">What grade do you teach?</p>
  <div class="g" role="group" aria-labelledby="mxh-g"><?php foreach ( $grades as $k => $v ) : ?><a href="<?php echo esc_url( $shop . '?_grade_dd=' . $v ); ?>" aria-label="<?php echo esc_attr( 'K' === $k ? 'Kindergarten' : 'Grade ' . $k ); ?>"><?php echo esc_html( $k ); ?></a><?php endforeach; ?></div>
  <div class="bs"><a class="b" href="<?php echo $try; // phpcs:ignore ?>">Try the subscription free</a><a class="b o" href="<?php echo esc_url( $shop ); ?>">Shop resources</a></div>
  <p class="trust"><span class="stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span> <b>4.9</b> from 36K teacher ratings</p>
 </div>
 <div class="ph"><img src="<?php echo esc_url( mmrd_photo( 'close-reading-table-supplies.jpg' ) ); ?>" alt="Close Reading Companion pages laid out on a classroom teacher table" width="1500" height="1000" fetchpriority="high"></div>
</div></section>

<section class="s white" style="padding:0"><div class="w nums">
 <div><b>36K</b><span>teacher ratings, 4.9 average</span></div><div><b>26.5K</b><span>teachers following along</span></div><div><b>9,000+</b><span>teachers tried a resource in 2025</span></div><div><b>13 years</b><span>in education</span></div>
</div></section>

<section class="s"><div class="w">
 <div class="top"><h2>Feel clear on what to teach, and confident teaching it</h2><p class="lede">You&#8217;re the expert on your kids, and the curriculum is just a resource. Here&#8217;s how I help you make it yours.</p></div>
 <div class="done">
  <div><span class="ph"><img src="<?php echo esc_url( mmrd_photo( 'block-teaching-slides-close-reading.jpg' ) ); ?>" alt="A close reading lesson from Teaching Slides at the front of a classroom" loading="lazy" width="1200" height="800"></span><h3>You&#8217;ll know what to focus on</h3><p>My Benchmark Advance resources go unit by unit, so this week is easy to find.</p></div>
  <div><span class="ph"><img src="<?php echo esc_url( mmrd_photo( 'block-hands-on-word-work.jpg' ) ); ?>" alt="Hands-On Word Work with cut out letters on a classroom table" loading="lazy" width="1200" height="800"></span><h3>Your students can really do it</h3><p>The word work is hands-on, and the math games come leveled.</p></div>
  <div><span class="ph"><img src="<?php echo esc_url( mmrd_photo( 'block-weekly-planner-teacher-desk.jpg' ) ); ?>" alt="The Weekly Planner open on a laptop on a teacher&#8217;s desk" loading="lazy" width="1200" height="800"></span><h3>Tomorrow is already planned</h3><p>The Weekly Planner puts it all in your week for you.</p></div>
 </div>
 <?php if ( mmrd_block_url() ) : ?><p class="po" style="margin:34px auto 0!important">Teaching Benchmark Advance? <a href="<?php echo esc_url( mmrd_block_url() ); ?>">See what a typical day looks like &rarr;</a></p><?php endif; ?>
</div></section>

<?php if ( function_exists( 'mmmd_finder_html' ) ) : ?><section class="s mmf-home" style="padding:6px 0"><div class="w"><?php echo mmmd_finder_html(); // phpcs:ignore ?></div></section><?php endif; ?>

<section class="s white"><div class="w">
 <div class="top"><h2>New, and only on my website</h2><p class="lede">I&#8217;m still making new resources all the time, and these are only here.</p></div>
 <div class="new"><?php foreach ( $new as $n ) : ?><a href="<?php echo esc_url( $n[4] ); ?>"><div class="ph"><img src="<?php echo esc_url( mmrd_photo( $n[0] ) ); ?>" alt="<?php echo esc_attr( $n[1] ); ?>" loading="lazy" width="800" height="600"></div><h3><?php echo esc_html( $n[2] ); ?></h3><p><?php echo esc_html( $n[3] ); ?></p></a><?php endforeach; ?></div>
</div></section>

<section class="s"><div class="w">
 <div class="top"><h2>Pick what fits your year</h2></div>
 <div class="ways">
  <div class="way"><h3>One resource</h3><p>Need something for this week? Shop by grade, unit and skill.</p><a class="b o" href="<?php echo esc_url( $shop ); ?>">Shop resources</a></div>
  <div class="way big"><h3>Everything for your grade</h3><p>The subscription opens my resources for your grade, with new ones added often. The Weekly Planner, Center Builder and Classroom Display come with it.</p><p><b style="color:#fff">From $19 a month.</b> There&#8217;s a plan for Benchmark Advance and one for any curriculum.</p><div class="bs"><a class="b" href="<?php echo $try; // phpcs:ignore ?>">Try it free for 3 days</a><a class="b o" href="<?php echo $sub; // phpcs:ignore ?>">See the plans</a></div></div>
  <div class="way"><h3>Planning alongside me</h3><p>The Thinking Space is my membership for teachers. Watch me plan units step by step and see lessons I&#8217;ve taught.</p><a class="b o" href="<?php echo mmrd_utm( '/thinking-space/', 'homepage', 'thinking_space' ); // phpcs:ignore ?>">See The Thinking Space</a></div>
 </div>
</div></section>

<section class="s white"><div class="w">
 <div class="rowh"><h2>What teachers buy most</h2><a href="<?php echo esc_url( $shop ); ?>">See all resources &rarr;</a></div>
 <div class="mmhm-scroll"><?php echo do_shortcode( '[products limit="10" columns="4" orderby="popularity"]' ); // phpcs:ignore ?></div>
</div></section>

<section class="s sand"><div class="w two">
 <div class="ph"><img src="<?php echo esc_url( mmrd_photo( 'block-math-groups-area-bump.jpg' ) ); ?>" alt="A math game with counters and task cards set out on two student desks" loading="lazy" width="1400" height="934"></div>
 <div><h2>Math small groups, already leveled</h2><p class="lede">Pick the standard, and each group gets a game at the level they&#8217;re ready for. Grades 1 to 5.</p><div class="bs"><a class="b" href="<?php echo mmrd_utm( '/math-groups-made-easy/', 'homepage', 'math_groups' ); // phpcs:ignore ?>">See the math games</a></div></div>
</div></section>

<section class="s mint"><div class="w two">
 <div><h2>Teacher Tools come with the subscription</h2><ul class="tools"><li><b>Weekly Planner</b>Tell it about your day once, and it fills your week with resources for your grade.</li><li><b>Center Builder</b>Print one center at three levels of support that all look the same to students.</li><li><b>Classroom Display</b>Your slides next to timers, a name picker and points.</li></ul><a class="b" href="<?php echo $try; // phpcs:ignore ?>">Try them free</a></div>
 <div class="ph"><img src="<?php echo esc_url( mmrd_photo( 'center-builder-spelling-vocabulary-writing-centers.jpg' ) ); ?>" alt="Printed spelling, vocabulary and writing centers made with the Center Builder" loading="lazy" width="1200" height="1200"></div>
</div></section>

<section class="s"><div class="w">
 <div class="me"><div class="ph"><img src="https://markersandminions.com/wp-content/uploads/2026/10/toluca-rivers.webp" alt="Toluca Rivers in front of her anchor charts" loading="lazy" width="400" height="500"></div>
 <div><h2>Hi, I&#8217;m Toluca</h2><p>I&#8217;m a former 2nd and 3rd grade teacher, and now I homeschool my girls. There isn&#8217;t a day that goes by where I don&#8217;t see a post from a teacher who needs more time or more support, and that&#8217;s why I make these resources.</p><p><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" style="color:var(--teal);font-weight:700">More about me &rarr;</a></p></div></div>
 <?php echo mmrd_reviews_html( true ); // phpcs:ignore ?>
</div></section>

<section class="s white"><div class="w">
 <div class="top"><h2>Try something free first</h2></div>
 <div class="free">
  <div><h3>Five days of Benchmark freebies</h3><p>For Benchmark Advance teachers. Pick your grade and get a different resource to try each day.</p><a class="b" href="<?php echo mmrd_utm( '/five-days-of-ba-freebies/', 'homepage', 'freebies' ); // phpcs:ignore ?>">Send me the Benchmark freebies</a></div>
  <div><h3>Five days of math freebies</h3><p>Math resources you can try with your class this week, whatever curriculum you use.</p><a class="b" href="https://markersandminions.kit.com/80c27c890f?utm_source=website&amp;utm_medium=homepage&amp;utm_campaign=math_freebies" target="_blank" rel="noopener">Send me the math freebies</a></div>
 </div>
</div></section>

<section class="s" style="padding-bottom:90px"><div class="w">
 <p class="po"><b>Ordering for a school or district?</b> I accept purchase orders. <a href="<?php echo mmrd_utm( '/school-orders/', 'homepage', 'school_orders' ); // phpcs:ignore ?>">Request a quote &rarr;</a></p>
 <p class="tm">Markers and Minions is an independent teacher business and is not affiliated with, sponsored by or endorsed by Benchmark Education Company. Benchmark Advance is a trademark of its owner.</p>
</div></section>
</div>
	<?php
	return ob_get_clean();
}

/* ============================== Free trial page ============================== */

function mmrd_try() {
	$prods = mmmd_trial_products();
	$map   = array();
	foreach ( $prods as $tier => $gs ) {
		foreach ( $gs as $g => $v ) {
			$map[ $tier ][ $g ] = add_query_arg( array( 'add-to-cart' => $v['id'], 'mm_trial' => 1 ), wc_get_checkout_url() );
		}
	}
	$pe = isset( $prods['essentials'] ) ? min( wp_list_pluck( $prods['essentials'], 'price' ) ) : 19;
	$pc = isset( $prods['complete'] ) ? min( wp_list_pluck( $prods['complete'], 'price' ) ) : 29;
	ob_start();
	echo mmrd_css(); // phpcs:ignore
	?>
<div class="mx mxt mmtr">
<style>
body.mm-try .mmth-door,body.mm-try [class*="mmth-door"]{display:none!important}
.mxt.mmtr{padding:0;background:var(--paper)}
.mxt .hero{padding:44px 0 60px}.mxt .hero .w{display:grid;grid-template-columns:1fr 1.08fr;gap:52px;align-items:center}
.mxt .hero .lede{margin:14px 0 22px}
.mxt .hero .ph{aspect-ratio:3/2}
.mxt .card{background:#fff;border-radius:26px;padding:30px 28px;box-shadow:0 16px 44px rgba(20,60,60,.10)}
.mxt .q{font-weight:700;margin:0 0 10px!important}
.mxt .card .g{margin-bottom:22px}.mxt .card .g button{flex:1 1 0}
.mxt .paths{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:20px}
.mxt .paths button{all:unset;box-sizing:border-box;cursor:pointer;border:2px solid #d9d0c1;border-radius:16px;padding:15px 16px;transition:.15s}.mxt .paths button:hover{border-color:var(--teal)}.mxt .paths button.on{border-color:var(--teal);background:var(--mint)}
.mxt .paths strong,.mxt .paths span,.mxt .paths i{display:block}.mxt .paths strong{color:var(--teal);font-size:17px}.mxt .paths span,.mxt .paths i{font-size:15px;color:var(--soft);font-style:normal}.mxt .paths i{margin-top:4px;color:var(--ink);font-weight:600}
.mxt .mmtr-go{width:100%}.mxt .need{min-height:24px;margin:0 0 8px!important;font-size:15.5px;color:#a3324f;font-weight:600;text-align:center}
.mxt .fine{font-size:15px;color:var(--soft);margin-top:12px!important;text-align:center}
.mxt .days{display:grid;grid-template-columns:repeat(4,1fr);gap:0;counter-reset:d}
.mxt .days div{padding:0 22px 0 0;border-top:4px solid var(--teal);padding-top:18px}.mxt .days div:last-child{border-color:var(--pink)}.mxt .days p{color:var(--soft);font-size:16px;margin-top:5px}
.mxt .days{grid-template-columns:1fr 1fr 1fr 1.7fr}.mxt .days div.open{border:0;background:var(--rose);border-radius:18px;padding:20px 22px;margin-top:-2px}.mxt .days div.open b{color:var(--ink)}.mxt .lims{color:var(--soft);font-size:16px;margin-top:26px!important;max-width:860px}
.mxt .faq{max-width:780px}
.mxt #mm-peek{margin:0!important}.mxt #mm-peek .pk-next{display:none!important}
.mxt .end{text-align:center}.mxt .end .b{margin-top:20px}
@media(max-width:960px){.mxt .hero .w{grid-template-columns:1fr;gap:26px}.mxt .days{grid-template-columns:1fr 1fr;gap:28px 0}}
@media(max-width:600px){.mxt .hero{padding:24px 0 40px}.mxt .hero .ph{display:none}.mxt .hero .lede{margin-bottom:0}.mxt .card{padding:22px 18px}.mxt .paths{grid-template-columns:1fr}.mxt .days{grid-template-columns:1fr}.mxt .card .g button{padding:13px 8px;min-width:46px}}
</style>
<section class="hero"><div class="w">
 <div>
  <h1>Try the subscription free for <?php echo (int) MMMD_TRIAL_DAYS; ?> days</h1>
  <p class="lede">You get every teacher tool, plus <?php echo (int) MMMD_TRIAL_FILES; ?> resources for your grade to use with your class this week.</p>
  <div class="ph"><img src="<?php echo esc_url( mmrd_photo( 'reading-group-table-supplies.jpg' ) ); ?>" alt="Reading resources laid out on a classroom teacher table" width="1500" height="1000" fetchpriority="high"></div>
 </div>
 <div class="card" id="start">
  <p class="q" id="mxt-g">What grade do you teach?</p>
  <div class="g" data-k="g" role="group" aria-labelledby="mxt-g"><?php foreach ( array( '1', '2', '3', '4', '5' ) as $g ) : ?><button type="button" data-v="<?php echo esc_attr( $g ); ?>" aria-pressed="false" aria-label="Grade <?php echo esc_attr( $g ); ?>"><?php echo esc_html( $g ); ?></button><?php endforeach; ?></div>
  <p class="q" id="mxt-p">Do you use Benchmark Advance?</p>
  <div class="paths" data-k="t" role="group" aria-labelledby="mxt-p">
   <button type="button" data-v="complete" aria-pressed="false"><strong>Yes, I do</strong><span>Benchmark Complete</span><i>$<?php echo esc_html( number_format( $pc ) ); ?> a month after your trial</i></button>
   <button type="button" data-v="essentials" aria-pressed="false"><strong>No, something else</strong><span>ELA Essentials, for any curriculum</span><i>$<?php echo esc_html( number_format( $pe ) ); ?> a month after your trial</i></button>
  </div>
  <p class="need" role="status" aria-live="polite"></p>
  <a class="b mmtr-go" href="#start">Start my free trial</a>
  <p class="fine">You'll add a card at checkout, but you won't be charged today. Cancel anytime from your account page. Free trials are for first time subscribers.</p>
 </div>
</div></section>

<section class="s white"><div class="w">
 <div class="top"><h2>What happens each day</h2></div>
 <div class="days">
  <div><h3>Day 1</h3><p>All the teacher tools open, and you pick your first resource.</p></div>
  <div><h3>Day 2</h3><p>Pick 2 more resources.</p></div>
  <div><h3>Day 3</h3><p>Pick your last 2. Not for you? Cancel before the trial ends and you won&#8217;t pay anything.</p></div>
  <div class="open"><h3>Day 4 and after</h3><p><b>Your full plan opens up, and you&#8217;re not limited to 5 anymore.</b> You can download up to 40 files every 30 days, and new resources are added often.</p></div>
 </div>
 <p class="lims">With ELA Essentials, every unit is open right away. With Benchmark Complete, you open 2 new units every 30 days, and they stay open while you subscribe. Cancel anytime, and you keep access through the month you paid for.</p>
</div></section>

<section class="s"><div class="w" id="mxt-peek"></div></section>

<section class="s mint"><div class="w"><div class="top"><h2>What teachers say about my resources</h2></div><?php echo mmrd_reviews_html(); // phpcs:ignore ?></div></section>

<section class="s white"><div class="w faq">
 <div class="top"><h2>Questions before you start</h2></div>
 <details open><summary>Will I be charged today?</summary><p>No. You&#8217;ll add a card at checkout, and it isn&#8217;t charged unless your trial turns into a monthly plan after <?php echo (int) MMMD_TRIAL_DAYS; ?> days.</p></details>
 <details><summary>Which 5 resources can I pick?</summary><p>Any resource for your grade that sells for up to $12 on its own. Bigger ones, like full year bundles, open once your plan starts.</p></details>
 <details><summary>How do I cancel?</summary><p>Go to My Account, open your subscription and press cancel. You don&#8217;t have to email me or give a reason.</p></details>
 <details><summary>Which edition of Benchmark Advance does it work with?</summary><p>You pick your edition when you download. Most resources come with files for each edition, and each resource&#8217;s page lists the ones it has.</p></details>
</div></section>

<section class="s end"><div class="w"><h2>Ready to look around?</h2><a class="b" href="#start">Pick my grade</a></div></section>
<section class="s" style="padding:0 0 84px"><div class="w"><p class="tm">Markers and Minions is an independent teacher business and is not affiliated with, sponsored by or endorsed by Benchmark Education Company. Benchmark Advance is a trademark of its owner.</p></div></section>
<script>
(function(){
	var map=<?php echo wp_json_encode( $map ); ?>,pick={g:'',t:''},R=document.querySelector('.mxt'),go=R.querySelector('.mmtr-go'),need=R.querySelector('.need');
	R.querySelectorAll('[data-k]').forEach(function(box){box.addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;
		box.querySelectorAll('button').forEach(function(x){x.classList.toggle('on',x===b);x.setAttribute('aria-pressed',x===b?'true':'false')});
		pick[box.getAttribute('data-k')]=b.getAttribute('data-v');need.textContent='';
		var u=pick.g&&pick.t&&map[pick.t]&&map[pick.t][pick.g];go.href=u||'#start';if(u&&window.gtag){gtag('event','trial_pick',{grade:pick.g,path:pick.t})}})});
	go.addEventListener('click',function(e){if(pick.g&&pick.t)return;e.preventDefault();need.textContent=!pick.g?'Pick your grade first.':'Tell me if you use Benchmark Advance first.'});
	document.addEventListener('DOMContentLoaded',function(){var p=document.getElementById('mm-peek'),s=document.getElementById('mxt-peek');if(p&&s)s.appendChild(p);else if(s)s.parentNode.style.display='none'});
})();
</script>
</div>
	<?php
	return ob_get_clean();
}

/* ============================== The 90 minute Benchmark block ============================== */

/** The live address of the block page, or an empty string while it is not published. */
function mmrd_block_url() {
	static $u = null;
	if ( null === $u ) {
		$p = get_page_by_path( 'benchmark-90-minute-block' );
		$u = $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
	}
	return $u;
}

// Makes the page once. After that it is a normal page under Pages, and deleting it there keeps it deleted.
add_action( 'init', function () {
	if ( get_option( 'mmrd_block_page_made' ) || ! add_option( 'mmrd_block_page_made', time() ) ) {
		return;
	}
	$old   = get_page_by_path( 'benchmark-90-minute-block' );
	$admin = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
	wp_insert_post( array(
		'ID'           => $old ? $old->ID : 0,
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_author'  => $admin ? (int) $admin[0] : 0,
		'post_name'    => 'benchmark-90-minute-block',
		'post_title'   => 'What Does a Typical Day of Benchmark Look Like?',
		'post_content' => '[mm_block]',
		'meta_input'   => array(
			'_yoast_wpseo_title'           => 'What Does a Typical Day of Benchmark Look Like?',
			'_yoast_wpseo_metadesc'        => 'See how a Benchmark Advance day can fit into 90 minutes, with word study, close reading, writing, small group and centers, and a resource for each part.',
			'_yoast_wpseo_opengraph-image' => plugins_url( 'assets/redesign/block-teaching-slides-close-reading.jpg', __DIR__ ),
		),
	) );
}, 50 );

// A line at the end of the introduction in four Benchmark posts that points to the block page.
add_filter( 'the_content', function ( $html ) {
	$posts = array( 'quick-guide-to-benchmark-advance-whole-vs-small-group-instruction', 'benchmark-advance-fitting-everything-in', 'three-ways-to-structure-small-group-time-for-ela', 'small-groups-with-benchmark-advance' );
	if ( ! is_singular( 'post' ) || ! in_array( get_post_field( 'post_name', get_queried_object_id() ), $posts, true ) || get_the_ID() !== get_queried_object_id() || ! mmrd_block_url() || false !== strpos( $html, 'mmrd-day' ) ) {
		return $html;
	}
	$h2 = stripos( $html, '<h2' );
	$at = false === $h2 ? false : strripos( substr( $html, 0, $h2 ), '</p>' );
	if ( false === $at ) {
		return $html;
	}
	return substr_replace( $html, '</p><p class="mmrd-day">Want to see how it all fits together? Here&#8217;s <a href="' . esc_url( mmrd_block_url() ) . '">what a typical day of Benchmark looks like</a> in 90 minutes, with a resource for each part.</p>', $at, 4 );
}, 110 );

add_shortcode( 'mm_block', function () {
	$shop = home_url( '/shop/?_benchmark_advance=' );
	$lit  = home_url( '/shop/?_literacy=' );
	$res  = function ( $name, $what, $url ) {
		return '<a class="res" href="' . esc_url( $url ) . '"><b>' . esc_html( $name ) . '</b><span>' . esc_html( $what ) . '</span></a>';
	};
	// A resource with its own classroom photo.
	$card = function ( $file, $alt, $name, $what, $url ) {
		return '<a class="rc" href="' . esc_url( $url ) . '"><span class="ph"><img src="' . esc_url( mmrd_photo( $file ) ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" width="1200" height="800"></span><b>' . esc_html( $name ) . '</b><span class="d">' . esc_html( $what ) . '</span></a>';
	};
	$img  = function ( $file, $alt, $w, $h ) {
		return '<div class="ph"><img src="' . esc_url( mmrd_photo( $file ) ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" width="' . (int) $w . '" height="' . (int) $h . '"></div>';
	};
	ob_start();
	echo mmrd_css(); // phpcs:ignore
	?>
<div class="mx mxb">
<style>
html{scroll-behavior:smooth}
.mxb .hero{padding:44px 0 60px}.mxb .hero .w{display:grid;grid-template-columns:1fr 1.05fr;gap:56px;align-items:center}
.mxb .hero .lede{margin:14px 0 24px}
.mxb .day{display:grid;gap:8px}
.mxb .day a{display:grid;grid-template-columns:78px 1fr;gap:18px;align-items:center;border-radius:18px;padding:0 22px;color:var(--ink)!important;background:#fff;min-height:84px;transition:transform .15s}
.mxb .day a:hover{transform:translateX(5px)}
.mxb .day b{font-size:26px;color:var(--teal);line-height:1}.mxb .day b small{font-size:14px;font-weight:600;display:block;margin-top:2px}
.mxb .day strong{display:block;font-size:18px;color:var(--teal)}.mxb .day span{font-size:15.5px;color:var(--soft)}
.mxb .day a.sg{min-height:126px;background:var(--teal)}.mxb .day a.sg b,.mxb .day a.sg strong{color:#fff}.mxb .day a.sg span{color:#dcecea}
.mxb .part{display:grid;grid-template-columns:1fr 1.02fr;gap:56px;align-items:center;scroll-margin-top:110px}
.mxb .part.flip>.ph{order:2}
.mxb .part .ph{aspect-ratio:4/3}
.mxb .ph.page{display:flex;align-items:center;justify-content:center;padding:34px}.mxb .ph.page img{width:100%;height:auto;object-fit:contain;border-radius:6px;box-shadow:0 16px 34px rgba(40,50,40,.2);transform:rotate(-2deg)}
.mxb .min{font-weight:700;color:var(--pink);margin:0 0 6px!important}
.mxb .part .txt>p:not(.min){color:var(--soft);margin-top:12px}
.mxb .res{display:block;padding:14px 0;border-top:1px solid var(--line);color:var(--ink)!important}.mxb .reslist{margin-top:20px;border-bottom:1px solid var(--line)}
.mxb .res b{color:var(--teal);display:block}.mxb .res:hover b{text-decoration:underline}.mxb .res span{color:var(--soft);font-size:16px}
.mxb .or{font-size:15.5px;color:var(--soft);margin-top:12px!important}
.mxb .same{display:grid;grid-template-columns:1fr 1fr;gap:22px;scroll-margin-top:110px}
.mxb .same>div{background:#fff;border-radius:24px;overflow:hidden}.mxb .same .ph{border-radius:0;aspect-ratio:16/10}.mxb .same .in{padding:26px 26px 14px}.mxb .same .in>p{color:var(--soft);margin-top:8px}
.mxb .same .reslist{border-bottom:0}
.mxb .skip{display:grid;grid-template-columns:1fr 1.3fr;gap:52px}.mxb .skip ul{margin:0!important;padding:0!important;list-style:none}.mxb .skip li{padding:16px 0;border-bottom:1px solid #d9cdb8}.mxb .skip li b{display:block;color:var(--teal)}
.mxb .get{text-align:center}.mxb .get .g{justify-content:center;margin:22px 0 26px}.mxb .get .bs{justify-content:center}
.mxb .posts{margin:0!important;padding:0!important;list-style:none;display:grid;grid-template-columns:1fr 1fr;gap:0 40px}.mxb .posts a{display:block;padding:15px 0;border-bottom:1px solid var(--line);color:var(--teal)!important;font-weight:600}
.mxb .step{scroll-margin-top:110px}.mxb .step .top{max-width:760px}.mxb .step .top>p:not(.min){color:var(--soft);margin-top:10px}
.mxb .rcs{display:grid;grid-template-columns:repeat(3,1fr);gap:28px;margin-top:28px}.mxb .rcs.two{grid-template-columns:1fr 1fr}.mxb .rcs.five{grid-template-columns:repeat(6,1fr)}.mxb .five .rc{grid-column:span 2}.mxb .five .rc:nth-child(n+4){grid-column:span 3}
.mxb .rc{display:block;color:var(--ink)!important}.mxb .rc .ph{display:block;aspect-ratio:3/2;border-radius:20px;overflow:hidden}.mxb .rc .ph img{transition:transform .35s}.mxb .rc:hover .ph img{transform:scale(1.03)}
.mxb .rc b{display:block;color:var(--teal);font-size:19px;margin-top:14px}.mxb .rc:hover b{text-decoration:underline}.mxb .rc .d{display:block;color:var(--soft);font-size:16px;margin-top:2px}
.mxb .grp{margin-top:44px}.mxb .grp>p{color:var(--soft);margin-top:4px}.mxb .grp .rcs{margin-top:20px}.mxb .skip .ph{aspect-ratio:4/3;margin-top:22px}.mxb .skip .ph img{object-position:50% 22%}
@media(prefers-reduced-motion:reduce){.mxb .rc .ph img{transition:none}}
@media(max-width:960px){.mxb .rcs,.mxb .rcs.five{grid-template-columns:1fr 1fr}.mxb .five .rc,.mxb .five .rc:nth-child(n+4){grid-column:auto}}
@media(max-width:600px){.mxb .rcs,.mxb .rcs.two,.mxb .rcs.five{grid-template-columns:1fr;gap:26px}}
@media(max-width:960px){.mxb .hero .w,.mxb .part,.mxb .same,.mxb .skip{grid-template-columns:1fr;gap:28px}.mxb .part.flip>.ph{order:0}}
@media(max-width:600px){.mxb .hero{padding:26px 0 40px}.mxb .posts{grid-template-columns:1fr}.mxb .day a{grid-template-columns:62px 1fr;gap:12px;padding:0 16px}}
</style>
<section class="hero"><div class="w">
 <div>
  <h1>What does a typical day of Benchmark look like?</h1>
  <p class="lede">Here&#8217;s how I&#8217;d fit it into 90 minutes, with three short lessons, small group and centers, and a resource ready for each part.</p>
  <div class="bs"><a class="b" href="#mxb-get">Find my grade</a><a class="b o" href="<?php echo mmrd_utm( '/five-days-of-ba-freebies/', 'block_page', 'freebies' ); // phpcs:ignore ?>">Get five free days</a></div>
 </div>
 <nav class="day" aria-label="Parts of the block">
  <a href="#mxb-word"><b>20<small>minutes</small></b><div><strong>Word study</strong><span>Whole group</span></div></a>
  <a href="#mxb-read"><b>20<small>minutes</small></b><div><strong>Close reading</strong><span>Whole group</span></div></a>
  <a href="#mxb-write"><b>20<small>minutes</small></b><div><strong>Writing</strong><span>Whole group</span></div></a>
  <a class="sg" href="#mxb-small"><b>30<small>minutes</small></b><div><strong>Small group and centers</strong><span>You meet with a group while everyone else works on their own</span></div></a>
 </nav>
</div></section>

<section class="s white"><div class="w step" id="mxb-word">
 <div class="top"><p class="min">First 20 minutes, whole group</p><h2>Word study</h2><p>Teach the week&#8217;s phonics or spelling skill, then let students practice it right away.</p></div>
 <div class="rcs two"><?php
	echo $card( 'block-teaching-slides-phonics.jpg', 'A Teaching Slides word study lesson sorting long vowel words on a classroom display', 'Teaching Slides', 'The week\'s phonics and spelling lessons, ready to project.', $shop . 'benchmark-teaching-slides' ); // phpcs:ignore
	echo $card( 'block-word-work-pamphlets.jpg', 'The front and back of a Word Work Pamphlet on a student desk', 'Word Work Pamphlets', 'Introduce the skill together. The spelling, vocabulary and grammar for the week fit on one folded page.', $shop . 'benchmark-word-work-pamphlets' ); // phpcs:ignore
 ?></div>
</div></section>

<section class="s"><div class="w step" id="mxb-read">
 <div class="top"><p class="min">Next 20 minutes, whole group</p><h2>Close reading</h2><p>Go back into the text for one skill. Students fill in their page while you work through it together, then answer a question on their own before they put it away.</p></div>
 <div class="rcs"><?php
	echo $card( 'block-teaching-slides-close-reading.jpg', 'A Teaching Slides close reading lesson comparing points of view at the front of a classroom', 'Teaching Slides', 'The close reading lesson, up where everyone can see it.', $shop . 'benchmark-teaching-slides' ); // phpcs:ignore
	echo $card( 'close-reading-table-supplies.jpg', 'Close Reading Companion pages on a classroom table', 'Close Reading Companions', 'A student page for each close reading lesson.', $shop . 'benchmark-close-reading-companions' ); // phpcs:ignore
	echo $card( 'block-comprehension-quizzes.jpg', 'Comprehension Quizzes on two student desks', 'Comprehension Quizzes', 'A quick exit ticket about that week\'s text.', $shop . 'apply-it-comprehension-questions' ); // phpcs:ignore
 ?></div>
</div></section>

<section class="s white"><div class="w step" id="mxb-write">
 <div class="top"><p class="min">Last 20 minutes of whole group</p><h2>Writing</h2><p>Model one step of the writing process and have students try that same step in their own piece.</p></div>
 <div class="rcs two"><?php
	echo $card( 'block-teaching-slides-writing.jpg', 'A Teaching Slides writing lesson on a projector screen', 'Teaching Slides', 'The writing lessons are in here too.', $shop . 'benchmark-teaching-slides' ); // phpcs:ignore
	echo $card( 'block-writing-companions.jpg', 'Writing Companion pages on a student desk with a pencil box, pencil and eraser', 'Writing Companions', 'A page for each step, from planning to the final draft.', $shop . 'benchmark-writing-booklets' ); // phpcs:ignore
 ?></div>
</div></section>

<section class="s mint"><div class="w step" id="mxb-small">
 <div class="top"><p class="min">Final 30 minutes</p><h2>Small group and centers happen together</h2><p>Meet with one group for the whole 30 minutes, or two groups for 15 minutes each. I like to wait until Unit 2 to start, so routines come first.</p></div>
 <div class="grp"><h3>With you at the teacher table</h3><p>Work on the skill this group is missing.</p><div class="rcs two"><?php
	echo $card( 'block-comprehension-passages.jpg', 'Comprehension passages set out for a small group', 'Comprehension Passages', 'One page passages to read and talk through together.', $shop . 'benchmark-comprehension-passages-questions' ); // phpcs:ignore
	echo $card( 'reading-group-table-supplies.jpg', 'Diagnostic Reading Assessments at a teacher table', 'Diagnostic Reading Assessments', 'Find out who needs what, then check for growth.', $lit . 'diagnostic-reading-assessments' ); // phpcs:ignore
 ?></div></div>
 <div class="grp"><h3>Everyone else, on their own</h3><p>Centers they already know how to do without you.</p><div class="rcs five"><?php
	echo $card( 'block-text-dependent-question-bookmarks.jpg', 'Text-Dependent Questions Bookmarks on a reading corner rug', 'Text-Dependent Questions Bookmarks', 'For the independent reading center, all week.', $shop . 'benchmark-text-dependent-questions' ); // phpcs:ignore
	echo $card( 'center-builder-spelling-vocabulary-writing-centers.jpg', 'Printed spelling, vocabulary and writing centers', 'Center Builder', 'Print one center at three levels. It comes with the subscription.', home_url( '/subscription/' ) ); // phpcs:ignore
	echo $card( 'block-word-work-pamphlets-folded.jpg', 'Folded Word Work Pamphlets with student names at a center', 'Word Work Pamphlets', 'You started them together in word study, and students finish them on their own.', $shop . 'benchmark-word-work-pamphlets' ); // phpcs:ignore
	echo $card( 'block-close-reading-companion-half-finished.jpg', 'A Close Reading Companion with one box left to finish', 'Close Reading Companions', 'Students go back and finish the last part of the graphic organizer.', $shop . 'benchmark-close-reading-companions' ); // phpcs:ignore
	echo $card( 'block-hands-on-word-work.jpg', 'Hands-On Word Work with cut out letters spelling product and contact', 'Hands-On Word Work', 'Another way to practice the week\'s spelling pattern, if you\'d rather not use the pamphlets.', $shop . 'benchmark-hands-on-word-work' ); // phpcs:ignore
 ?></div></div>
</div></section>

<section class="s"><div class="w part flip" id="mxb-check">
 <?php echo $img( 'block-comprehension-checkpoints.jpg', 'A Comprehension Checkpoint on a student desk', 1600, 900 ); // phpcs:ignore ?>
 <div class="txt"><p class="min">After you&#8217;ve taught the skill</p><h2>Check in one-on-one</h2><p>When report cards are coming, sit down with one student for a few minutes and get a score you can use.</p><div class="reslist"><?php echo $res( 'Comprehension Checkpoints', 'A short passage and questions for one skill at a time.', $shop . 'comprehension-checkpoints' ); // phpcs:ignore ?></div></div>
</div></section>

<section class="s sand"><div class="w skip">
 <div><h2>Running out of time?</h2><p class="lede" style="margin-top:12px">You&#8217;re the expert, and the curriculum is just a resource. You don&#8217;t have to teach all of it.</p><?php echo $img( 'toluca-shared-writing-brainstorm.jpg', 'Toluca teaching a shared writing lesson at an anchor chart', 1017, 1200 ); // phpcs:ignore ?></div>
 <ul><li><b>Skip the first read strategy lessons</b>Asking questions and creating mental images come back all year, so they&#8217;re usually the easiest ones to let go.</li><li><b>Read the weekly assessment before you plan</b>Once you know what skill students will be asked to show, you can put your energy into those lessons.</li><li><b>Have more than 90 minutes?</b>Here&#8217;s <a href="<?php echo esc_url( home_url( '/daily-schedule-using-ufli-and-benchmark-advance/' ) ); ?>" style="color:var(--teal);font-weight:700;text-decoration:underline!important">a 120 minute schedule with UFLI and Benchmark</a>.</li></ul>
</div></section>

<section class="s white get" id="mxb-get" style="scroll-margin-top:90px"><div class="w">
 <h2>See the resources for your unit</h2>
 <div class="g"><?php foreach ( array( '0' => 'K', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6' ) as $k => $l ) : ?><a href="<?php echo esc_url( home_url( '/benchmark-advance-units/#grade-' . $k ) ); ?>" aria-label="<?php echo esc_attr( 'K' === $l ? 'Kindergarten' : 'Grade ' . $l ); ?>"><?php echo esc_html( $l ); ?></a><?php endforeach; ?></div>
 <div class="bs"><a class="b" href="<?php echo mmrd_utm( '/try/', 'block_page', 'free_trial' ); // phpcs:ignore ?>">Try the subscription free</a><a class="b o" href="<?php echo mmrd_utm( '/subscription/', 'block_page', 'subscription' ); // phpcs:ignore ?>">See the plans</a></div>
</div></section>

<section class="s"><div class="w"><div class="top"><h2>Keep reading</h2></div><ul class="posts">
 <li><a href="<?php echo esc_url( home_url( '/quick-guide-to-benchmark-advance-whole-vs-small-group-instruction/' ) ); ?>">Whole group vs. small group in Benchmark Advance</a></li>
 <li><a href="<?php echo esc_url( home_url( '/benchmark-advance-fitting-everything-in/' ) ); ?>">Fitting it all in with Benchmark Advance</a></li>
 <li><a href="<?php echo esc_url( home_url( '/three-ways-to-structure-small-group-time-for-ela/' ) ); ?>">Three ways to structure your ELA small groups</a></li>
 <li><a href="<?php echo esc_url( home_url( '/small-groups-with-benchmark-advance/' ) ); ?>">Small groups with Benchmark Advance</a></li>
</ul></div></section>
<section class="s" style="padding:0 0 84px"><div class="w"><p class="tm">Each resource&#8217;s page lists the Benchmark Advance editions it works with. Markers and Minions is an independent teacher business and is not affiliated with, sponsored by or endorsed by Benchmark Education Company. Benchmark Advance is a trademark of its owner.</p></div></section>
</div>
	<?php
	return ob_get_clean();
} );
