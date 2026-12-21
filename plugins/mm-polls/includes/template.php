<?php
/**
 * Poll page. Shown with the site header and footer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$poll = mmpoll_current();
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display only, nothing is saved from GET.
$sent = ! empty( $_GET['sent'] );
$err  = sanitize_key( $_GET['err'] ?? '' );
$pick = sanitize_title( wp_unslash( $_GET['a'] ?? '' ) );
$k    = mmpoll_clean_k( wp_unslash( $_GET['k'] ?? '' ) );
// phpcs:enable
$vid  = mmpoll_visitor_id();
$ts   = time();
$msgs = array(
	'pick'    => 'Please pick an answer, then press Send my answer.',
	'again'   => 'Almost there! Please press Send my answer one more time.',
	'expired' => 'This page was open a while, so please press Send my answer one more time.',
	'slow'    => 'Lots of answers are coming from your network right now. Please try again in a few minutes.',
);
get_header();
?>
<main class="mmpoll-wrap" id="mmpoll">
 <div class="mmpoll-card">
 <?php if ( empty( $poll['open'] ) ) : ?>
  <p class="mmpoll-closed">This poll is closed, thank you!</p>
 <?php elseif ( $sent ) : ?>
  <div class="mmpoll-thanks" role="status">
   <span class="mmpoll-check" aria-hidden="true">&#10003;</span>
   <p><?php echo esc_html( $poll['thanks'] ); ?></p>
  </div>
 <?php else : ?>
  <form class="mmpoll-form" method="post" action="<?php echo esc_url( mmpoll_url( $poll ) ); ?>">
   <h2 class="mmpoll-q" id="mmpoll-q"><?php echo esc_html( $poll['question'] ); ?></h2>
   <?php if ( $err && isset( $msgs[ $err ] ) ) : ?>
    <p class="mmpoll-err" role="alert"><?php echo esc_html( $msgs[ $err ] ); ?></p>
   <?php endif; ?>
   <div class="mmpoll-opts" role="radiogroup" aria-labelledby="mmpoll-q">
    <?php foreach ( $poll['answers'] as $a ) : ?>
     <label class="mmpoll-opt<?php echo $pick === $a['code'] ? ' is-on' : ''; ?>">
      <input type="radio" name="answer" value="<?php echo esc_attr( $a['code'] ); ?>" <?php checked( $pick, $a['code'] ); ?> required>
      <span class="mmpoll-dot" aria-hidden="true"></span>
      <span class="mmpoll-label"><?php echo esc_html( $a['label'] ); ?></span>
     </label>
    <?php endforeach; ?>
   </div>
   <?php if ( ! empty( $poll['comment_box'] ) ) : ?>
    <label class="mmpoll-more">
     <span><?php echo esc_html( $poll['comment_label'] ? $poll['comment_label'] : 'Want to tell me more? (optional)' ); ?></span>
     <textarea name="comment" rows="4" maxlength="2000"></textarea>
    </label>
   <?php endif; ?>
   <div class="mmpoll-hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
   <input type="hidden" name="k" value="<?php echo esc_attr( $k ); ?>">
   <input type="hidden" name="vid" value="<?php echo esc_attr( $vid ); ?>">
   <input type="hidden" name="ts" value="<?php echo esc_attr( $ts ); ?>">
   <input type="hidden" name="t" value="<?php echo esc_attr( mmpoll_token( $poll['id'], $vid, $ts ) ); ?>">
   <input type="hidden" name="pressed" value="" class="mmpoll-pressed">
   <button type="submit" class="mmpoll-btn">Send my answer</button>
  </form>
 <?php endif; ?>
 </div>
</main>
<?php
get_footer();
