<?php
/**
 * About, Join My Group, Benchmark Advance, Printing help and Homeschool (see pages.php).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$which    = mmmd_pages_which();
$photo    = wp_get_attachment_image_url( 40267, 'full' );
$fb_ba    = 'https://www.facebook.com/groups/benchmarkadvance';
$fb_mm    = 'https://www.facebook.com/groups/MMTeacherCommunity';
$ig       = 'https://www.instagram.com/markersandminions/';
$thinking = 'https://markersandminions.com/thinking-space/';
$mail     = 'toluca@markersandminions.com';
$free     = mmmd_pages_utm( '/five-days-of-ba-freebies/', 'freebies' );
$sub      = mmmd_pages_utm( '/subscription/', 'subscription' );
$try      = mmmd_pages_utm( '/try/', 'free_trial' );
$shop     = mmmd_pages_utm( '/shop/', 'shop' );
$hub      = mmmd_pages_utm( '/benchmark-advance/', 'benchmark_hub' );
$group    = mmmd_pages_utm( '/join-my-group/', 'fb_group' );
$course   = mmmd_pages_utm( '/fitting-it-all-in-using-benchmark-advance/', 'course' );
$blog     = mmmd_pages_utm( get_permalink( get_option( 'page_for_posts' ) ), 'blog' );
?>
<div class="mmb mmp mmp-<?php echo esc_attr( $which ); ?>">

<?php if ( 'about' === $which ) : ?>

 <section class="mmp-hero">
  <div class="mmb-wrap mmp-hero-in">
   <div class="mmp-hero-txt">
    <span class="mmb-eye">About me</span>
    <h1>Hi, I&#8217;m Toluca</h1>
    <p class="mmp-lead">I&#8217;m a former 2nd and 3rd grade teacher, a homeschool mom, and the teacher, author and curriculum designer behind Markers and Minions. I&#8217;ve spent 13 years in education, and I make literacy resources for K through 6 teachers.</p>
    <div class="mmp-btns"><a class="mmb-btn" href="<?php echo esc_url( $shop ); ?>">Shop resources</a><a class="mmb-btn line" href="<?php echo esc_url( $sub ); ?>">See the subscription</a></div>
   </div>
   <?php if ( $photo ) : ?><div class="mmp-photo"><img src="<?php echo esc_url( $photo ); ?>" alt="Toluca Rivers in her classroom" width="400" height="500"></div><?php endif; ?>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap mmp-narrow">
   <h2 class="mmb-h2">Teachers need more time and more support.</h2>
   <p>If I&#8217;m being honest, there isn&#8217;t a day that goes by where I don&#8217;t see a post from a teacher who needs more <strong>time</strong> or more <strong>support</strong>. New curriculum rollouts, challenging students, stressful demands from higher ups&#8230; there&#8217;s a lot that gets in the way of real teaching.</p>
   <p>That&#8217;s my motivation. I&#8217;m obsessed with simplifying the complexities of teaching so you can take back your teaching.</p>
   <p>My resources are standards aligned but practical, engaging but meaningful. They&#8217;re meant to take the burden off your shoulders so you can focus on being creative (and get some of your time back). I also host free communities for teachers around the world, and they&#8217;re positive, collaborative places to get support.</p>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap">
   <h2 class="mmb-h2">Ways to work with me</h2>
   <div class="mmp-cards">
    <a class="mmp-card" href="<?php echo esc_url( $shop ); ?>"><span class="mmp-ico">&#128722;</span><strong>The shop</strong><span>Close reading, phonics, spelling, writing and more, sorted by grade.</span><em>Browse the shop &rarr;</em></a>
    <a class="mmp-card" href="<?php echo esc_url( $sub ); ?>"><span class="mmp-ico">&#128218;</span><strong>The subscription</strong><span>Every resource for your grade (1 to 5) plus the Weekly Planner, Center Builder and Classroom Display. Try it free for 3 days.</span><em>See what&#8217;s included &rarr;</em></a>
    <a class="mmp-card" href="<?php echo esc_url( $thinking ); ?>"><span class="mmp-ico">&#128161;</span><strong>The Thinking Space</strong><span>My membership for teachers.</span><em>Take a look &rarr;</em></a>
    <a class="mmp-card" href="<?php echo esc_url( $group ); ?>"><span class="mmp-ico">&#128172;</span><strong>Free Facebook groups</strong><span>Thousands of teachers sharing ideas, photos and free files.</span><em>Join a group &rarr;</em></a>
   </div>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap mmp-narrow">
   <h2 class="mmb-h2">Questions I get a lot</h2>
   <details class="mmp-q" open><summary>I&#8217;m a Benchmark Advance teacher. Where do I start?</summary><div>
    <p>First, join my <a href="<?php echo esc_url( $group ); ?>">Benchmark Advance Planning, Organization, and Tips Facebook group</a>. I started it to support teachers around the world using the program.</p>
    <p>Then head to my <a href="<?php echo esc_url( $hub ); ?>">Benchmark Advance page</a>, pick your grade and unit, and you&#8217;ll see everything that goes with it. Want to try a few things first? Grab <a href="<?php echo esc_url( $free ); ?>">five days of Benchmark freebies</a>.</p>
    <p>Just so you know, I don&#8217;t work for Benchmark. The ideas I share are my own, from experience!</p>
   </div></details>
   <details class="mmp-q"><summary>Do you make resources for teachers who don&#8217;t use Benchmark Advance?</summary><div>
    <p>Yes! While my name has become tied to this program, I make resources for every teacher. You can <a href="<?php echo esc_url( $shop ); ?>">browse the shop</a> by grade and topic, and the <a href="<?php echo esc_url( $blog ); ?>">blog</a> is full of ideas for phonics, small groups and writing. You&#8217;re also welcome in my <a href="<?php echo esc_url( $fb_mm ); ?>">Markers and Minions Teacher Community</a> group.</p>
   </div></details>
   <details class="mmp-q"><summary>How can I keep up with you?</summary><div>
    <p>The best places are <a href="<?php echo esc_url( $ig ); ?>">Instagram (@markersandminions)</a> and my email list. Grab the <a href="<?php echo esc_url( $free ); ?>">free Benchmark resources</a> and you&#8217;ll be on it.</p>
   </div></details>
   <details class="mmp-q"><summary>I need help with something I bought.</summary><div>
    <p>Check my <a href="<?php echo esc_url( home_url( '/printing/' ) ); ?>">printing and download help</a>, or email me at <a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a>.</p>
   </div></details>
  </div>
 </section>

<?php elseif ( 'group' === $which ) : ?>

 <section class="mmp-hero">
  <div class="mmb-wrap mmp-hero-in mmp-center">
   <div class="mmp-hero-txt">
    <span class="mmb-eye">Free Facebook group</span>
    <h1>Benchmark Advance Planning, Organization, and Tips</h1>
    <p class="mmp-lead">Thousands of teachers using Benchmark Advance, sharing ideas, photos and free files in one positive place.</p>
    <div class="mmp-btns"><a class="mmb-btn" href="<?php echo esc_url( $fb_ba ); ?>" target="_blank" rel="noopener">Request to join</a></div>
   </div>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap">
   <div class="mmp-cards three">
    <div class="mmp-card"><span class="mmp-ico">&#128193;</span><strong>Free files</strong><span>Tons of free resources shared in the group files.</span></div>
    <div class="mmp-card"><span class="mmp-ico">&#128247;</span><strong>Real classrooms</strong><span>Photos and videos of the program in K through 6 classrooms.</span></div>
    <div class="mmp-card"><span class="mmp-ico">&#129309;</span><strong>Real answers</strong><span>Ask a question and hear from teachers who teach the same unit.</span></div>
   </div>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap mmp-narrow">
   <h2 class="mmb-h2">How to get approved</h2>
   <p>When you request to join, please answer all three screening questions. I can&#8217;t approve requests without them! I approve requests on Sundays.</p>
   <h2 class="mmb-h2">Group rules</h2>
   <p>These keep the group positive and helpful for everyone.</p>
   <ol class="mmp-rules">
    <li><strong>Keep it positive.</strong> This is a place to brainstorm solutions and share ideas, not to complain about teaching, the curriculum or each other.</li>
    <li><strong>No self promotion.</strong> Please don&#8217;t post links to outside resources, free or paid. Have something to share? Upload it to the group files.</li>
    <li><strong>Please don&#8217;t promote other sellers&#8217; content.</strong> I put a lot of work into the videos, free resources and support in this group.</li>
    <li><strong>Share in the files, not by email.</strong> No requesting emails or asking people to email you.</li>
    <li><strong>Keep an open mind.</strong> We&#8217;re all learning, and staying open to new ideas is what this group is all about.</li>
   </ol>
   <div class="mmp-btns"><a class="mmb-btn" href="<?php echo esc_url( $fb_ba ); ?>" target="_blank" rel="noopener">Request to join</a></div>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap mmp-narrow">
   <div class="mmp-note"><strong>Not teaching Benchmark Advance?</strong> Join my <a href="<?php echo esc_url( $fb_mm ); ?>" target="_blank" rel="noopener">Markers and Minions Teacher Community</a> group instead.</div>
  </div>
 </section>

 <section class="mmb-band">
  <div class="mmb-wrap mmb-band-in">
   <div><span class="mmb-eye">While you wait to be approved</span><h2>Five days of Benchmark freebies</h2><p>One free resource in your inbox each day, ready for your next unit.</p></div>
   <a class="mmb-btn" href="<?php echo esc_url( $free ); ?>">Send them to me</a>
  </div>
 </section>

<?php elseif ( 'benchmark' === $which ) : ?>

 <section class="mmp-hero">
  <div class="mmb-wrap mmp-hero-in mmp-center">
   <div class="mmp-hero-txt">
    <span class="mmb-eye">For Benchmark Advance teachers</span>
    <h1>Make Benchmark Advance easier to teach</h1>
    <p class="mmp-lead">Chances are, you found me because of Benchmark Advance. I&#8217;ve spent years figuring out how to make this program simpler and more fun to teach, and it&#8217;s all here.</p>
    <div class="mmp-btns"><a class="mmb-btn" href="#mmf">Find your unit</a><a class="mmb-btn line" href="<?php echo esc_url( $free ); ?>">Get 5 free days</a></div>
   </div>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap"><?php echo mmmd_finder_html(); // phpcs:ignore ?></div>
 </section>

 <?php $posts = mmmd_pages_posts( array( '4-easy-ways-to-simplify-your-close-reading-lessons', 'engaging-strategies', 'benchmark-advance-novel-studies', 'benchmark-advance-fitting-everything-in', 'small-groups-with-benchmark-advance', 'a-quick-guide-to-benchmark-advance' ) ); ?>
 <?php if ( $posts ) : ?>
 <section class="mmb-sec">
  <div class="mmb-wrap">
   <h2 class="mmb-h2">Start with these posts</h2>
   <div class="mmb-grid"><?php foreach ( $posts as $id ) { echo mmmd_blog_card( $id ); } // phpcs:ignore ?></div>
   <p class="mmp-more"><a href="<?php echo esc_url( mmmd_pages_utm( '/category/benchmark-advance/', 'blog' ) ); ?>">See every Benchmark Advance post &rarr;</a></p>
  </div>
 </section>
 <?php endif; ?>

 <section class="mmb-band">
  <div class="mmb-wrap mmb-band-in">
   <div><span class="mmb-eye">Free for Benchmark teachers</span><h2>Five days of Benchmark freebies</h2><p>One free resource in your inbox each day, ready for your next unit.</p></div>
   <a class="mmb-btn" href="<?php echo esc_url( $free ); ?>">Send them to me</a>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap">
   <div class="mmp-cards two">
    <a class="mmp-card" href="<?php echo esc_url( $group ); ?>"><span class="mmp-ico">&#128172;</span><strong>Join the free Facebook group</strong><span>Thousands of Benchmark Advance teachers sharing ideas, photos and free files.</span><em>Request to join &rarr;</em></a>
    <a class="mmp-card" href="<?php echo esc_url( $course ); ?>"><span class="mmp-ico">&#127891;</span><strong>Fitting It All In course</strong><span>Plan your units with confidence, prioritize your ELA lessons and bring in other content areas.</span><em>See the course &rarr;</em></a>
   </div>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap">
   <div class="mmb-sub">
    <div><span class="mmb-eye">Benchmark Complete</span><h2>Every unit for your grade, all year</h2><p>Grades 1 to 5, plus the Weekly Planner, Center Builder and Classroom Display, for $29 a month.</p></div>
    <div class="mmb-sub-b"><a class="mmb-btn" href="<?php echo esc_url( $sub ); ?>">See what&#8217;s included</a><a class="mmb-btn line" href="<?php echo esc_url( $try ); ?>">Try it free for 3 days</a></div>
   </div>
   <p class="mmp-fine">Markers and Minions is not affiliated with or endorsed by Benchmark Education Company. Benchmark Advance is a trademark of its owner.</p>
  </div>
 </section>

<?php elseif ( 'printing' === $which ) : ?>

 <section class="mmp-hero">
  <div class="mmb-wrap mmp-hero-in mmp-center">
   <div class="mmp-hero-txt">
    <span class="mmb-eye">Help</span>
    <h1>Downloads and printing</h1>
    <p class="mmp-lead">Most of our resources are PDFs, which keeps the fonts and formatting just right. Tap a question below.</p>
   </div>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap mmp-narrow">
   <details class="mmp-q" open><summary>Where are my downloads?</summary><div>
    <p>Log in to <a href="<?php echo esc_url( home_url( '/shop/my-account/downloads/' ) ); ?>">My Account</a> and open <strong>Downloads</strong>. Your files are there any time you need them again.</p>
    <p>Subscribers, your files are in the <a href="<?php echo esc_url( home_url( '/member-library/' ) ); ?>">Member Library</a>.</p>
   </div></details>
   <details class="mmp-q"><summary>What should I open the files with?</summary><div>
    <p>We recommend the free <a href="https://get.adobe.com/reader/" target="_blank" rel="noopener">Adobe Reader</a>. Printing from Preview or straight from your browser doesn&#8217;t give you as much control.</p>
   </div></details>
   <details class="mmp-q"><summary>The folds don&#8217;t line up or it looks off center.</summary><div>
    <p>Play with the <strong>page sizing and handling</strong> options in the print box. A lot depends on your printer, so there isn&#8217;t one perfect setting.</p>
    <p>We usually choose <strong>Actual size</strong> and pick <strong>Portrait</strong> or <strong>Landscape</strong> instead of Auto. If that doesn&#8217;t work, try <strong>Fit</strong> or a custom percentage.</p>
   </div></details>
   <details class="mmp-q"><summary>How do I print double sided?</summary><div>
    <p>Check <strong>Print on both sides of paper</strong>, then choose <strong>Flip on short edge</strong> so the back page isn&#8217;t upside down.</p>
    <p>If it makes you want to throw your printer out the window, print single sided and copy back to back on your school copier :)</p>
   </div></details>
   <details class="mmp-q"><summary>How do I type into a PDF and save it?</summary><div>
    <p>You don&#8217;t need to buy Adobe Acrobat. Just type into the blue boxes (they&#8217;re called form fields).</p>
    <p>If it won&#8217;t let you save or print afterward, save it as a new file: <strong>File &gt; Save As</strong>, rename it, and print from that copy.</p>
   </div></details>
   <div class="mmp-note"><strong>Still stuck?</strong> Email me at <a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a> and I&#8217;ll help you sort it out.</div>
  </div>
 </section>

<?php elseif ( 'homeschool' === $which ) : ?>
<?php
/* Photo layout, Dec 23 2026 (Toluca OKed the draft). Order: photos, Daily Quest, sign up, posts, resources. */
$hs_dq    = mmmd_pages_utm( '/daily-quest-for-families/', 'daily_quest' );
$hs_cat   = mmmd_pages_utm( '/category/homeschool/', 'homeschool_blog' );
$hs_posts = get_posts( array( 'category' => 2895, 'numberposts' => 6, 'post_status' => 'publish', 'fields' => 'ids' ) );
// Resources that work at home without a classroom or a particular curriculum.
$hs_prods = array( 3265, 3321, 2897, 39950, 38852, 35357 );
$hs_up    = content_url( '/uploads/2026/12/' );
$hs_tabs  = array(
	array( 'dq-kid-home.jpg', 'A new quest every day', 'Six to eight short tasks picked for your kid, plus a dragon to raise with the stars they earn.' ),
	array( 'dq-passage.jpg', 'Real science and social studies', 'Passages with real photos, so they learn something new while they practice reading.' ),
	array( 'dq-writing-feedback-1.jpg', 'Writing feedback right away', 'Kids see what’s working and one next step while the writing is still fresh.' ),
	array( 'dq-spot-the-trick-1.jpg', 'Spot the Trick', 'Mini lessons on checking the claims they see online.' ),
);
?>
<div class="hsx">
 <section class="hero">
  <div>
   <span class="eye">For homeschool families</span>
   <h1>Reading and writing that fits your homeschool day</h1>
   <p>I’m Toluca, a former classroom teacher who homeschools her two girls. Come see what we’re working on at our house, and try Daily Quest, my daily reading and writing program for kids.</p>
   <div class="btns"><a class="b" href="<?php echo esc_url( $hs_dq ); ?>">Try Daily Quest for $1</a><a class="b l" href="#hsx-blog">See what we’re doing</a></div>
  </div>
  <div class="pics">
   <img src="<?php echo esc_url( mmhs_photo_url( 'toluca-shared-writing-brainstorm.jpg' ) ); ?>" alt="Toluca teaching a shared writing lesson at home">
   <img src="<?php echo esc_url( mmhs_photo_url( 'winn-dixie-character-chart.jpg' ) ); ?>" alt="A child writing on a novel study chart">
   <img src="<?php echo esc_url( mmhs_photo_url( 'base-ten-blocks-place-value.jpg' ) ); ?>" alt="A child building numbers with base ten blocks">
  </div>
 </section>

 <section class="dq">
  <div>
   <span class="eye">Daily Quest, grades 1 to 8</span>
   <h2>A little reading and writing quest every day</h2>
   <div class="tabs">
   <?php foreach ( $hs_tabs as $i => $t ) : ?>
    <button type="button"<?php echo $i ? '' : ' class="on"'; ?>><b><?php echo esc_html( $t[1] ); ?></b><span><?php echo esc_html( $t[2] ); ?></span></button>
   <?php endforeach; ?>
   </div>
  </div>
  <div class="scr">
   <?php foreach ( $hs_tabs as $i => $t ) : ?>
   <img src="<?php echo esc_url( $hs_up . $t[0] ); ?>"<?php echo $i ? ' loading="lazy"' : ' class="on"'; ?> alt="<?php echo esc_attr( $t[1] ); ?> screen in Daily Quest" width="818" height="784">
   <?php endforeach; ?>
  </div>
 </section>
 <div class="bar"><p><b>$10 a month or $99 a year.</b> Both plans start with a $1 first day, and you get a grown-up dashboard to see how it’s going.</p><a class="b" href="<?php echo esc_url( $hs_dq ); ?>">See how Daily Quest works</a></div>

 <section class="join" id="mmhs-join">
  <img src="<?php echo esc_url( mmhs_photo_url( 'support-your-reasons-pages.jpg' ) ); ?>" alt="Two kids writing at a table with a picture book" loading="lazy">
  <div class="t"><span class="eye">From our homeschool to yours</span><h2>Come homeschool along with us</h2><p>Let’s keep in touch! I’ll share how I’m managing homeschool with my girls, the fun units we’re doing, and the lessons I’m trying out, including what works and what flops.</p></div>
  <?php echo mmhs_form_html(); // phpcs:ignore ?>
 </section>

 <?php if ( $hs_posts ) : ?>
 <section id="hsx-blog">
  <div class="hd"><h2>What we’ve been working on</h2><a href="<?php echo esc_url( $hs_cat ); ?>">See every homeschool post &rarr;</a></div>
  <div class="posts">
  <?php foreach ( $hs_posts as $id ) : ?>
   <a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><span class="ph"><img src="<?php echo esc_url( mmhs_post_photo( $id ) ); ?>" alt="" loading="lazy"></span><h3><?php echo esc_html( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) ); ?></h3></a>
  <?php endforeach; ?>
  </div>
 </section>
 <?php endif; ?>

 <section>
  <div class="hd"><div><h2>Resources that work at home</h2><p>These don’t need a classroom or a particular curriculum.</p></div></div>
  <div class="prod">
  <?php
  foreach ( $hs_prods as $pid ) {
      $prod = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
      if ( ! $prod || 'publish' !== $prod->get_status() ) {
          continue;
      }
      $img   = wp_get_attachment_image_url( $prod->get_image_id(), 'medium_large' );
      $name  = trim( preg_replace( '/\s*\|.*$/', '', html_entity_decode( $prod->get_name(), ENT_QUOTES, 'UTF-8' ) ) );
      $price = (float) $prod->get_price() > 0 ? html_entity_decode( wp_strip_all_tags( wc_price( $prod->get_price() ) ), ENT_QUOTES, 'UTF-8' ) : 'Free';
      echo '<a href="' . esc_url( mmmd_pages_utm( get_permalink( $pid ), 'homeschool_resources' ) ) . '">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="" loading="lazy">' : '' ) . '<h3>' . esc_html( $name ) . '</h3><span>' . esc_html( $price ) . '</span></a>';
  }
  ?>
  </div>
 </section>
</div>
<script>(function(){var r=document.querySelector('.hsx');if(!r){return;}var b=r.querySelectorAll('.tabs button'),g=r.querySelectorAll('.scr img'),c=0,a=!window.matchMedia('(prefers-reduced-motion: reduce)').matches;function s(i){c=i;[].forEach.call(b,function(x,j){x.classList.toggle('on',j===i);x.setAttribute('aria-pressed',j===i);g[j].classList.toggle('on',j===i);});}[].forEach.call(b,function(x,i){x.onclick=function(){a=false;s(i);};});s(0);setInterval(function(){if(a){s((c+1)%b.length);}},4500);})();</script>

<?php endif; ?>

 <?php if ( 'benchmark' !== $which && 'homeschool' !== $which ) : ?>
 <section class="mmb-sec">
  <div class="mmb-wrap">
   <div class="mmb-sub">
    <div><span class="mmb-eye">The Subscription</span><h2>Every resource for your grade, in one place</h2><p>Close reading, word work, spelling, writing and more for grades 1 to 5, plus the Weekly Planner, Center Builder and Classroom Display.</p></div>
    <div class="mmb-sub-b"><a class="mmb-btn" href="<?php echo esc_url( $sub ); ?>">See what&#8217;s included</a><a class="mmb-btn line" href="<?php echo esc_url( $try ); ?>">Try it free for 3 days</a></div>
   </div>
  </div>
 </section>
<?php endif; ?>
</div>

<style>
.mmb{font-family:Outfit,system-ui,sans-serif;color:#1f2a2a;background:#fff}
.mmb *{box-sizing:border-box}
.mmb-wrap{max-width:1180px;margin:0 auto;padding:0 20px}
.mmb-eye{display:inline-block;font-size:12.5px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#d4688a;margin:0 0 8px}
.mmb h1{font-family:Outfit,system-ui,sans-serif!important;font-size:clamp(32px,4.4vw,50px)!important;line-height:1.08!important;margin:0 0 14px!important;color:#1f2a2a!important;font-weight:800!important;letter-spacing:-.01em}
.mmb-sec{padding:44px 0 8px}
.mmb-h2{font-family:Outfit,system-ui,sans-serif!important;font-size:26px!important;font-weight:800!important;margin:0 0 16px!important;color:#1f2a2a!important;line-height:1.2!important}
.mmb p{font-size:17px;line-height:1.65;color:#3d4b4b;margin:0 0 14px}
.mmb a{color:#397E83}
.mmb-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.mmb-card{display:flex;flex-direction:column;background:#fff;border:1px solid #e6efee;border-radius:18px;overflow:hidden;text-decoration:none!important;color:inherit!important;transition:transform .18s,box-shadow .18s}
.mmb-card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(29,111,111,.12)}
.mmb-img{display:block;aspect-ratio:2/1;background:#eef6f5;overflow:hidden}
.mmb-img img{width:100%;height:100%;object-fit:cover;display:block}
.mmb-noimg{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e3f2f0,#fbe9ee)}
.mmb-noimg span{font-weight:800;color:#397E83;font-size:15px;text-align:center;padding:0 16px}
.mmb-body{display:flex;flex-direction:column;flex:1;padding:16px 18px 18px}
.mmb-cat{font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#d4688a;margin:0 0 6px}
.mmb-t{font-size:18px;font-weight:800;line-height:1.3;color:#1f2a2a;margin:0 0 8px}
.mmb-ex{font-size:14.5px;line-height:1.5;color:#5b6b6b;margin:0 0 12px}
.mmb-more{margin-top:auto;font-weight:700;font-size:14px;color:#397E83}
.mmb-band{margin:44px 0 0;background:#397E83}
.mmb-band-in{display:flex;align-items:center;justify-content:space-between;gap:24px;padding-top:30px;padding-bottom:30px;color:#fff}
.mmb-band .mmb-eye{color:#ffd3df}
.mmb-band h2{margin:0 0 4px!important;color:#fff!important;font-size:26px!important;font-weight:800!important;font-family:Outfit,system-ui,sans-serif!important}
.mmb-band p{margin:0!important;color:#e3f1f0}
.mmb-btn{display:inline-block;white-space:nowrap;background:#D4688A;color:#fff!important;font-weight:700;border-radius:999px;padding:13px 24px;text-decoration:none!important;border:2px solid #D4688A}
.mmb-btn:hover{background:#BF5579;border-color:#BF5579}
.mmb-btn.line{background:#fff;color:#397E83!important;border-color:#397E83}
.mmb-sub{display:flex;align-items:center;justify-content:space-between;gap:24px;padding:28px 30px;border-radius:22px;background:linear-gradient(135deg,#eef8f7,#fdf1f4);border:1px solid #d6ecea;margin:0 0 50px}
.mmb-sub h2{margin:0 0 6px!important;font-size:24px!important;font-weight:800!important;color:#1f2a2a!important;font-family:Outfit,system-ui,sans-serif!important}
.mmb-sub p{margin:0!important;color:#4f5f5f;max-width:560px}
.mmb-sub-b{display:flex;flex-direction:column;gap:10px}
.mmp-hero{background:linear-gradient(180deg,#eef7f6 0%,#fbfdfd 100%);padding:56px 0 44px;border-bottom:1px solid #e6efee}
.mmp-hero-in{display:flex;align-items:center;gap:48px}
.mmp-hero-txt{flex:1}
.mmp-center{justify-content:center;text-align:center}
.mmp-center .mmp-hero-txt{max-width:760px}
.mmp-center .mmp-btns{justify-content:center}
.mmb .mmp-lead{font-size:19px;color:#4f5f5f;margin:0 0 22px}
.mmp-btns{display:flex;flex-wrap:wrap;gap:12px;margin:8px 0 0}
.mmp-photo{flex:0 0 340px}
.mmp-photo img{display:block;width:100%;height:auto;border-radius:26px;box-shadow:0 18px 40px rgba(29,111,111,.18);border:6px solid #fff;transform:rotate(1.5deg)}
.mmp-narrow{max-width:780px}
.mmp-cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
.mmp-cards.three{grid-template-columns:repeat(3,minmax(0,1fr))}
.mmp-cards.two{grid-template-columns:repeat(2,minmax(0,1fr))}
.mmp-card{display:flex;flex-direction:column;gap:6px;padding:22px;border-radius:18px;background:#fff;border:1px solid #e6efee;text-decoration:none!important;color:#3d4b4b!important;transition:transform .18s,box-shadow .18s}
a.mmp-card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(29,111,111,.12)}
.mmp-card strong{font-size:18px;color:#1f2a2a}
.mmp-card span{font-size:15px;line-height:1.5}
.mmp-card em{font-style:normal;font-weight:700;color:#397E83;margin-top:auto;padding-top:6px}
.mmp-ico{font-size:28px!important;line-height:1}
.mmp-q{border:1px solid #e1ecea;border-radius:16px;margin:0 0 12px;background:#fff}
.mmp-q summary{cursor:pointer;list-style:none;padding:18px 52px 18px 20px;font-weight:800;font-size:18px;color:#1f2a2a;position:relative}
.mmp-q summary::-webkit-details-marker{display:none}
.mmp-q summary:after{content:"+";position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:24px;color:#397E83}
.mmp-q[open] summary:after{content:"\2212"}
.mmp-q>div{padding:0 20px 6px}
.mmp-rules{margin:0 0 22px;padding-left:22px}
.mmp-rules li{font-size:17px;line-height:1.6;color:#3d4b4b;margin:0 0 10px}
.mmp-note{padding:18px 20px;border-radius:16px;background:#fdf1f4;border:1px solid #f6d6df;font-size:16px;line-height:1.6;margin:18px 0}
.mmb .mmp-more{margin:18px 0 0;font-weight:700}
.mmb .mmp-fine{font-size:13px;color:#7a8888;text-align:center;margin:-30px 0 40px}
.mmp .mmf{margin:0}
@media (max-width:1000px){.mmp-cards{grid-template-columns:repeat(2,minmax(0,1fr))}.mmb-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.mmp-photo{flex-basis:280px}}
@media (max-width:760px){.mmp-hero{padding:36px 0 30px}.mmp-hero-in{flex-direction:column-reverse;gap:24px;text-align:center}.mmp-btns{justify-content:center}.mmp-photo{flex-basis:auto;width:220px}.mmp-cards,.mmp-cards.three,.mmp-cards.two,.mmb-grid{grid-template-columns:1fr}.mmb-band-in,.mmb-sub{flex-direction:column;align-items:stretch;text-align:center}.mmb-btn{text-align:center}.mmb-sub{padding:22px 18px}}
/* Homeschool photo layout, Dec 23 2026 */
.hsx{--o:#c9572a;--ink:#1f2a2a;--soft:#4f5d5d;--peach:#fff1ea;--teal:#2f7a7d;font-family:Outfit,sans-serif;color:var(--ink);max-width:1180px;margin:0 auto;padding:36px 20px 40px}
.hsx *{box-sizing:border-box}
.mmb .hsx h1{font-size:clamp(32px,3.8vw,46px)!important;line-height:1.12!important;margin:12px 0 14px!important}
.mmb .hsx h2{font:700 clamp(25px,2.8vw,32px)/1.2 Outfit,sans-serif!important;color:var(--ink)!important;margin:0!important}
.mmb .hsx h3{font-family:Outfit,sans-serif!important;color:var(--ink)!important}
.mmb .hsx p{font-size:18px;line-height:1.55;color:var(--soft);margin:0}
.hsx .eye{font-weight:700;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:var(--o)}
.hsx section{margin-top:56px}
.hsx .hero{display:grid;grid-template-columns:1fr 1.05fr;gap:44px;align-items:center;margin-top:0;background:var(--peach);border-radius:28px;padding:40px}
.hsx .btns{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
.hsx .b{display:inline-block;background:var(--o);color:#fff!important;border:2px solid var(--o);border-radius:999px;padding:13px 24px;font-weight:600;font-size:16px;text-decoration:none!important}
.hsx .b:hover{background:#a94720;border-color:#a94720}
.hsx .b.l{background:#fff;color:var(--o)!important}
.hsx .b.l:hover{background:var(--peach);border-color:var(--o)}
.hsx .pics{display:grid;grid-template-columns:1.35fr 1fr;grid-template-rows:1fr 1fr;gap:14px;height:430px}
.hsx .pics img{width:100%;height:100%;object-fit:cover;border-radius:18px;border:6px solid #fff;box-shadow:0 8px 24px rgba(80,40,20,.16);display:block;min-height:0}
.hsx .pics img:first-child{grid-row:1/3;transform:rotate(-1.5deg)}
.hsx .pics img:nth-child(2){transform:rotate(1.5deg);object-position:60% 60%}
.hsx .pics img:nth-child(3){transform:rotate(-1deg)}
.hsx .dq{display:grid;grid-template-columns:1fr 1.05fr;gap:40px;align-items:center}
.hsx .tabs{display:grid;gap:10px;margin-top:18px}
.hsx .tabs button{all:unset;box-sizing:border-box;cursor:pointer;border-radius:16px;padding:14px 18px;border:2px solid transparent;background:#f4f8f8;font-family:Outfit,sans-serif;transition:background .3s,border-color .3s}
.hsx .tabs button:focus-visible{outline:3px solid var(--teal)}
.hsx .tabs b{display:block;font-size:18px;color:var(--ink)}
.hsx .tabs span{display:block;font-size:16px;line-height:1.4;color:var(--soft);margin-top:2px}
.hsx .tabs button.on{background:#e6f3f2;border-color:var(--teal)}
.hsx .scr{position:relative;aspect-ratio:818/784;border-radius:24px;overflow:hidden;border:10px solid #23393a;background:#eaf4f2;box-shadow:0 16px 40px rgba(20,60,60,.22)}
.hsx .scr img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top;opacity:0;transition:opacity .6s}
.hsx .scr img.on{opacity:1}
.hsx .bar{margin-top:26px;background:var(--peach);border-radius:18px;padding:18px 24px;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between}
.mmb .hsx .bar p{color:var(--ink)}
.hsx .join{display:grid;grid-template-columns:.8fr 1.1fr 1fr;background:var(--o);border-radius:26px;overflow:hidden;align-items:center;scroll-margin-top:100px}
.hsx .join>img{width:100%;height:100%;min-height:250px;object-fit:cover;display:block}
.hsx .join .t{padding:28px}
.mmb .hsx .join h2,.mmb .hsx .join p,.hsx .join .eye{color:#fff!important}
.mmb .hsx .join .t p{margin-top:8px;font-size:17px}
.hsx .join .mmhs-form-wrap{padding:28px 28px 28px 0}
#hsx-blog{scroll-margin-top:100px}
.hsx .hd{display:flex;justify-content:space-between;align-items:end;gap:14px;flex-wrap:wrap;margin-bottom:18px}
.hsx .hd a{color:var(--teal);font-weight:600;text-decoration:none}
.mmb .hsx .hd p{margin-top:6px}
.hsx .posts{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.hsx .posts a{text-decoration:none!important;display:block;color:var(--ink)}
.hsx .ph{display:block;border-radius:18px;overflow:hidden;aspect-ratio:3/2;background:var(--peach)}
.hsx .ph img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s}
.hsx .posts a:hover img{transform:scale(1.05)}
.mmb .hsx .posts h3{font-size:18.5px!important;font-weight:700!important;line-height:1.3!important;margin:12px 0 0!important}
.hsx .prod{display:grid;grid-template-columns:repeat(6,1fr);gap:16px}
.hsx .prod a{text-decoration:none!important;color:var(--ink);display:block}
.hsx .prod img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:14px;border:1px solid #eee;display:block}
.mmb .hsx .prod h3{font-size:15.5px!important;font-weight:600!important;line-height:1.3!important;margin:10px 0 2px!important}
.hsx .prod span{color:var(--o);font-weight:700;font-size:15px}
.hsx .hero>*,.hsx .dq>*,.hsx .join>*,.hsx .posts>*,.hsx .prod>*{min-width:0}
body:has(.mmp-homeschool) .mmh-bar{display:none}
@media(max-width:820px){.hsx{padding-top:18px}.hsx section{margin-top:42px}.hsx .hero,.hsx .dq,.hsx .join{grid-template-columns:minmax(0,1fr)}.hsx .hero{margin-top:0;padding:22px;gap:24px;overflow:hidden}.hsx .pics{height:270px;gap:10px;order:-1}.hsx .dq{gap:20px}.hsx .dq .scr{order:-1}.hsx .tabs button{padding:11px 15px}.hsx .tabs button:not(.on) span{display:none}.hsx .join>img{height:190px;min-height:0}.hsx .join .t{padding:22px 22px 0}.hsx .join .mmhs-form-wrap{padding:18px 22px 24px}.hsx .posts{grid-template-columns:1fr 1fr;gap:16px 12px}.mmb .hsx .posts h3{font-size:16px!important}.hsx .prod{grid-template-columns:1fr 1fr 1fr;gap:14px 10px}.mmb .hsx .prod h3{font-size:14px!important}}
@media(prefers-reduced-motion:reduce){.hsx *{transition:none!important}}
</style>
<?php
get_footer();
