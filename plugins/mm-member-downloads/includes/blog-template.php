<?php
/**
 * Blog, category and tag pages (see blog.php).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$paged   = max( 1, (int) get_query_var( 'paged' ) );
$is_main = is_home();
$term    = $is_main ? null : get_queried_object();
$topics  = mmmd_blog_topics();
$utm     = array( 'utm_source' => 'website', 'utm_medium' => 'blog' );
$free    = add_query_arg( $utm + array( 'utm_campaign' => 'freebies' ), home_url( '/five-days-of-ba-freebies/' ) );
$sub     = add_query_arg( $utm + array( 'utm_campaign' => 'subscription' ), home_url( '/subscription/' ) );
$try     = add_query_arg( $utm + array( 'utm_campaign' => 'free_trial' ), home_url( '/try/' ) );
?>
<div class="mmb">
 <section class="mmb-hero">
  <div class="mmb-wrap">
   <?php if ( $is_main ) : ?>
    <span class="mmb-eye">The Markers and Minions Blog</span>
    <h1>Ideas for your ELA block</h1>
    <p>Practical tips for Benchmark Advance, phonics, small groups and writing, from a former 2nd and 3rd grade teacher.</p>
   <?php else : ?>
    <a class="mmb-back" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">&larr; All posts</a>
    <h1><?php echo esc_html( $term ? $term->name : '' ); ?></h1>
    <?php if ( $term && $term->description ) : ?><p><?php echo esc_html( wp_strip_all_tags( $term->description ) ); ?></p><?php endif; ?>
   <?php endif; ?>
   <form class="mmb-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input type="search" name="s" placeholder="Search the blog" aria-label="Search the blog">
    <input type="hidden" name="post_type" value="post">
    <button type="submit">Search</button>
   </form>
   <?php if ( $topics ) : ?>
    <nav class="mmb-chips" aria-label="Topics">
     <?php foreach ( $topics as $t ) : ?>
      <a href="<?php echo esc_url( $t['url'] ); ?>"<?php echo ( $term && isset( $term->term_id ) && (int) $term->term_id === (int) $t['id'] ) ? ' class="on"' : ''; ?>><?php echo esc_html( $t['label'] ); ?></a>
     <?php endforeach; ?>
    </nav>
   <?php endif; ?>
  </div>
 </section>

 <?php if ( $is_main && 1 === $paged ) : ?>
  <?php $feat = mmmd_blog_featured(); ?>
  <?php if ( $feat ) : ?>
   <section class="mmb-sec">
    <div class="mmb-wrap">
     <h2 class="mmb-h2">Start here</h2>
     <div class="mmb-grid mmb-feat">
      <?php foreach ( $feat as $id ) { echo mmmd_blog_card( $id, true ); } // phpcs:ignore ?>
     </div>
    </div>
   </section>
  <?php endif; ?>
  <section class="mmb-band">
   <div class="mmb-wrap mmb-band-in">
    <div><span class="mmb-eye">Free for Benchmark teachers</span><h2>Five days of Benchmark freebies</h2><p>One free resource in your inbox each day, ready for your next unit.</p></div>
    <a class="mmb-btn" href="<?php echo esc_url( $free ); ?>">Send them to me</a>
   </div>
  </section>
 <?php endif; ?>

 <section class="mmb-sec">
  <div class="mmb-wrap">
   <h2 class="mmb-h2"><?php echo $is_main ? ( 1 === $paged ? 'More from the blog' : 'More posts' ) : 'Posts'; ?></h2>
   <?php if ( have_posts() ) : ?>
    <div class="mmb-grid">
     <?php
     while ( have_posts() ) {
      the_post();
      echo mmmd_blog_card( get_the_ID() ); // phpcs:ignore
     }
     ?>
    </div>
    <nav class="mmb-pages"><?php echo paginate_links( array( 'prev_text' => '&larr; Newer', 'next_text' => 'Older &rarr;', 'mid_size' => 1 ) ); // phpcs:ignore ?></nav>
   <?php else : ?>
    <p class="mmb-none">No posts here yet.</p>
   <?php endif; ?>
  </div>
 </section>

 <section class="mmb-sec">
  <div class="mmb-wrap">
   <div class="mmb-sub">
    <div><span class="mmb-eye">The Subscription</span><h2>Every resource for your grade, in one place</h2><p>Close reading, word work, spelling, writing and more for grades 1 to 5, plus the Weekly Planner, Center Builder and Classroom Display.</p></div>
    <div class="mmb-sub-b"><a class="mmb-btn" href="<?php echo esc_url( $sub ); ?>">See what&#8217;s included</a><a class="mmb-btn line" href="<?php echo esc_url( $try ); ?>">Try it free for 3 days</a></div>
   </div>
  </div>
 </section>
</div>

<style>
.mmb{font-family:Outfit,system-ui,sans-serif;color:#1f2a2a;background:#fff}
.mmb *{box-sizing:border-box}
.mmb-wrap{max-width:1180px;margin:0 auto;padding:0 20px}
.mmb-hero{background:linear-gradient(180deg,#eef7f6 0%,#fbfdfd 100%);padding:56px 0 34px;text-align:center;border-bottom:1px solid #e6efee}
.mmb-eye{display:inline-block;font-size:12.5px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#d4688a;margin:0 0 8px}
.mmb h1{font-family:Outfit,system-ui,sans-serif!important;font-size:clamp(32px,4.4vw,50px)!important;line-height:1.08!important;margin:0 0 12px!important;color:#1f2a2a!important;font-weight:800!important;letter-spacing:-.01em}
.mmb-hero p{max-width:640px;margin:0 auto 22px!important;font-size:18px;color:#4f5f5f;line-height:1.5}
.mmb-back{display:inline-block;margin:0 0 10px;font-weight:700;color:#397E83!important;text-decoration:none!important}
.mmb-search{display:flex;max-width:520px;margin:0 auto 18px;background:#fff;border:1.5px solid #d5e5e3;border-radius:999px;padding:5px;box-shadow:0 6px 20px rgba(29,111,111,.07)}
.mmb-search input[type=search]{flex:1;border:0!important;background:transparent!important;padding:10px 16px!important;font:inherit;font-size:16px;outline:0;box-shadow:none!important;min-width:0}
.mmb-search button{border:0!important;border-radius:999px!important;background:#397E83!important;color:#fff!important;font:inherit;font-weight:700!important;padding:10px 20px!important;cursor:pointer;text-transform:none!important;letter-spacing:0!important}
.mmb-chips{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.mmb-chips a{padding:8px 15px;border-radius:999px;background:#fff;border:1.5px solid #d9e7e5;color:#2f6f73!important;font-weight:700;font-size:14px;text-decoration:none!important;transition:border-color .15s,background .15s}
.mmb-chips a:hover,.mmb-chips a.on{border-color:#397E83;background:#397E83;color:#fff!important}
.mmb-sec{padding:44px 0 8px}
.mmb-h2{font-family:Outfit,system-ui,sans-serif!important;font-size:26px!important;font-weight:800!important;margin:0 0 18px!important;color:#1f2a2a!important}
.mmb-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.mmb-feat{grid-template-columns:repeat(4,minmax(0,1fr))}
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
.mmb-pages{display:flex;justify-content:center;gap:6px;margin:30px 0 0;flex-wrap:wrap}
.mmb-pages .page-numbers{min-width:40px;padding:9px 14px;border-radius:999px;border:1.5px solid #d9e7e5;color:#2f6f73!important;font-weight:700;text-align:center;text-decoration:none!important}
.mmb-pages .page-numbers.current{background:#397E83;border-color:#397E83;color:#fff!important}
.mmb-sub{display:flex;align-items:center;justify-content:space-between;gap:24px;padding:28px 30px;border-radius:22px;background:linear-gradient(135deg,#eef8f7,#fdf1f4);border:1px solid #d6ecea;margin:0 0 50px}
.mmb-sub h2{margin:0 0 6px!important;font-size:24px!important;font-weight:800!important;color:#1f2a2a!important;font-family:Outfit,system-ui,sans-serif!important}
.mmb-sub p{margin:0!important;color:#4f5f5f;max-width:560px}
.mmb-sub-b{display:flex;flex-direction:column;gap:10px}
.mmb-none{color:#5b6b6b}
@media (max-width:1000px){.mmb-feat{grid-template-columns:repeat(2,minmax(0,1fr))}.mmb-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:640px){.mmb-hero{padding:38px 0 26px}.mmb-grid,.mmb-feat{grid-template-columns:1fr}.mmb-band-in,.mmb-sub{flex-direction:column;align-items:stretch;text-align:center}.mmb-btn{text-align:center}.mmb-sub{padding:22px 18px}}
</style>
<?php
get_footer();
