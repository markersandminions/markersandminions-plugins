<?php
/**
 * The public School Orders page (see schools.php).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$w9   = mmso_w9_url();
$sent = ! empty( $_GET['sent'] ); // phpcs:ignore
$err  = ! empty( $_GET['err'] ); // phpcs:ignore
$shop = add_query_arg( array( 'utm_source' => 'website', 'utm_medium' => 'school_orders', 'utm_campaign' => 'shop' ), home_url( '/shop/' ) );
?>
<div class="mmso-p">
 <section class="mmso-hero">
  <div class="mmso-wrap">
   <span class="mmso-eye">For schools and districts</span>
   <h1>Ordering with a purchase order</h1>
   <p class="mmso-lead">Happy to work with your school&#8217;s purchasing process! Request a quote below and I&#8217;ll send everything your office needs.</p>
   <div class="mmso-btns"><a class="mmso-btn" href="#mmso-form">Request a quote</a></div>
  </div>
 </section>

 <section class="mmso-sec">
  <div class="mmso-wrap">
   <h2>How it works</h2>
   <ol class="mmso-steps">
    <li><strong>Request a quote.</strong><span>Tell me what you&#8217;d like and who it&#8217;s for.<?php echo $w9 ? ' My W-9 lands in your inbox right away.' : ''; ?></span></li>
    <li><strong>Get your quote.</strong><span>Everything your office needs for the purchase order.</span></li>
    <li><strong>Send your purchase order.</strong><span>Just reply to the quote email with your PO attached.</span></li>
    <li><strong>Get your invoice.</strong><span>Pay online by card<?php echo mmso_opt( 'checks' ) ? ' or by check' : ''; ?>, whatever works best for your district.</span></li>
   </ol>
  </div>
 </section>

 <section class="mmso-sec" id="mmso-form">
  <div class="mmso-wrap mmso-narrow">
   <h2>Request a quote</h2>
   <?php if ( $sent ) : ?>
    <div class="mmso-ok"><strong>Thank you!</strong> Your request is in. You&#8217;ll get an email confirming it, and I&#8217;ll send your quote soon.</div>
   <?php else : ?>
    <?php if ( $err ) : ?><div class="mmso-bad">Please fill in the school, your name, your email and what you&#8217;d like to order.</div><?php endif; ?>
    <form class="mmso-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
     <input type="hidden" name="action" value="mmso_request">
     <input type="hidden" name="ts" value="" class="mmso-ts">
     <div class="mmso-hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
     <div class="mmso-grid">
      <label>School or district *<input name="school" required></label>
      <label>Your name *<input name="contact" required></label>
      <label>Your email *<input type="email" name="email" required></label>
      <label>Phone<input name="phone"></label>
     </div>
     <label>Billing address<textarea name="address" rows="3"></textarea></label>
     <div class="mmso-grid">
      <label>Teacher getting the resources<input name="teacher"></label>
      <label>Teacher&#8217;s email (for the downloads)<input type="email" name="temail"></label>
     </div>
     <label>What would you like to order? *<textarea name="items" rows="4" required placeholder="Resource names or links, grade levels, and how many teachers"></textarea></label>
     <button type="submit" class="mmso-btn">Send my request</button>
    </form>
    <script>(function(){var t=document.querySelector('.mmso-ts');if(t)t.value=Math.floor(Date.now()/1000);})();</script>
   <?php endif; ?>
  </div>
 </section>

 <section class="mmso-sec">
  <div class="mmso-wrap mmso-narrow">
   <h2>Questions</h2>
   <details class="mmso-q"><summary>Can we just pay with a school credit card?</summary><div><p>Yes! You can <a href="<?php echo esc_url( $shop ); ?>">check out in the shop</a> like anyone else, or request a quote here and pay the invoice online by card.</p></div></details>
   <details class="mmso-q"><summary>Who gets the files?</summary><div><p>The teacher you list on the request gets the download links by email. If you leave it blank, they come to you.</p></div></details>
   <?php if ( $w9 ) : ?><details class="mmso-q"><summary>How do I get your W-9?</summary><div><p>It&#8217;s emailed to you as soon as you send the quote request form above, and it&#8217;s linked on every quote and invoice too.</p></div></details><?php endif; ?>
   <details class="mmso-q"><summary>Something else?</summary><div><p>Email me at <a href="mailto:toluca@markersandminions.com">toluca@markersandminions.com</a>.</p></div></details>
  </div>
 </section>
</div>
<style>
.mmso-p{font-family:Outfit,system-ui,sans-serif;color:#1f2a2a;background:#fff}
.mmso-p *{box-sizing:border-box}
.mmso-wrap{max-width:1100px;margin:0 auto;padding:0 20px}
.mmso-narrow{max-width:760px}
.mmso-hero{background:linear-gradient(180deg,#eef7f6 0%,#fbfdfd 100%);padding:56px 0 44px;border-bottom:1px solid #e6efee;text-align:center}
.mmso-eye{display:inline-block;font-size:12.5px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#d4688a;margin:0 0 8px}
.mmso-p h1{font-family:Outfit,system-ui,sans-serif!important;font-size:clamp(32px,4.4vw,48px)!important;line-height:1.1!important;margin:0 0 14px!important;color:#1f2a2a!important;font-weight:800!important}
.mmso-p h2{font-family:Outfit,system-ui,sans-serif!important;font-size:26px!important;font-weight:800!important;margin:0 0 16px!important;color:#1f2a2a!important}
.mmso-lead{font-size:19px;color:#4f5f5f;max-width:640px;margin:0 auto 22px!important;line-height:1.55}
.mmso-btns{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
.mmso-btn{display:inline-block;background:#D4688A!important;color:#fff!important;font-weight:700!important;border-radius:999px!important;padding:13px 24px!important;text-decoration:none!important;border:2px solid #D4688A!important;font-family:inherit!important;font-size:16px!important;cursor:pointer;text-transform:none!important;letter-spacing:0!important}
.mmso-btn:hover{background:#BF5579!important;border-color:#BF5579!important}
.mmso-btn.line{background:#fff!important;color:#397E83!important;border-color:#397E83!important}
.mmso-sec{padding:44px 0 8px}
.mmso-steps{list-style:none;counter-reset:s;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;padding:0;margin:0}
.mmso-steps li{counter-increment:s;background:#fff;border:1px solid #e6efee;border-radius:18px;padding:20px;display:flex;flex-direction:column;gap:6px;font-size:15px;line-height:1.5;color:#3d4b4b}
.mmso-steps li:before{content:counter(s);display:flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:50%;background:#A3D3D1;color:#1f2a2a;font-weight:800;margin-bottom:4px}
.mmso-steps strong{font-size:17px;color:#1f2a2a}
.mmso-form{background:#f7fbfb;border:1px solid #e1ecea;border-radius:18px;padding:24px}
.mmso-form label{display:block;font-weight:700;font-size:15px;margin:0 0 14px}
.mmso-form input:not([type=checkbox]),.mmso-form textarea{display:block;width:100%;margin-top:6px;padding:11px 13px!important;border:1.5px solid #d5e5e3!important;border-radius:10px!important;font:inherit;font-weight:400;font-size:16px;background:#fff!important}
.mmso-grid{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}
.mmso-check{font-weight:400!important}
.mmso-hp{position:absolute;left:-9999px;height:1px;overflow:hidden}
.mmso-ok,.mmso-bad{padding:18px 20px;border-radius:14px;font-size:16px;line-height:1.6;margin:0 0 16px}
.mmso-ok{background:#e6f5ea;border:1px solid #bfe3c9}
.mmso-bad{background:#fdf1f4;border:1px solid #f6d6df}
.mmso-q{border:1px solid #e1ecea;border-radius:16px;margin:0 0 12px;background:#fff}
.mmso-q summary{cursor:pointer;list-style:none;padding:18px 20px;font-weight:800;font-size:17px}
.mmso-q summary::-webkit-details-marker{display:none}
.mmso-q>div{padding:0 20px 4px}
.mmso-q p{font-size:16px;line-height:1.6;color:#3d4b4b}
.mmso-p a{color:#397E83}
.mmso-p .mmso-sec:last-child{padding-bottom:50px}
@media (max-width:900px){.mmso-steps{grid-template-columns:1fr 1fr}}
@media (max-width:640px){.mmso-steps,.mmso-grid{grid-template-columns:1fr}.mmso-hero{padding:38px 0 30px}}
</style>
<?php
get_footer();
