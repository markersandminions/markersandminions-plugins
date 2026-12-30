<?php
/**
 * Every piece of wording on the claim page, editable at WooCommerce > TPT Claims > Page wording.
 * Changing the wording there never needs a plugin update.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmtc_text_fields() {
	return array(
		'eyebrow'     => array( 'Small label above the headline', 'Bring your TPT purchases' ),
		'h1'          => array( 'Headline (before the highlighted words)', 'Your TPT resources have a' ),
		'h1_hl'       => array( 'Highlighted words at the end of the headline', 'new home' ),
		'intro'       => array( 'Text under the headline', 'Bought my resources on TPT? Add them to a free Markers and Minions account and download them here anytime, all in one place.' ),
		's1_title'    => array( 'Step 1 title', 'Find your order number' ),
		's1_text'     => array( 'Step 1 text', 'On TPT, open My Purchases, click View Receipt and copy the order number at the top.' ),
		's2_title'    => array( 'Step 2 title', 'Pop it in below' ),
		's2_text'     => array( 'Step 2 text', 'Add your name, email and order numbers. I match them to my sales records in seconds.' ),
		's3_title'    => array( 'Step 3 title', 'Download anytime' ),
		's3_text'     => array( 'Step 3 text', 'Everything lands in My Downloads, plus a free Daily Spiral Review unit as a thank-you.' ),
		'form_title'  => array( 'Form title', 'Add your purchases' ),
		'form_sub'    => array( 'Line under the form title', 'It takes about a minute.' ),
		'pn_title'      => array( 'Wrong number note: title (one number)', 'That looks like a TPT product number' ),
		'pn_title_many' => array( 'Wrong number note: title (several numbers)', 'Those look like TPT product numbers' ),
		'pn_text'       => array( 'Wrong number note: text', 'It\'s an easy mix-up, because TPT puts both on your receipt. To find your order number, open My Purchases on TPT, click View Receipt and copy the Order Number near the top.' ),
		'pn_good'       => array( 'Wrong number note: the number to copy (left | right)', 'Order Number: #123456789 | Copy this one' ),
		'pn_bad'        => array( 'Wrong number note: the number not to copy (left | right). {number} becomes what the teacher typed', 'Item ID: {number} | Not this one' ),
		'pn_old'        => array( 'Wrong number note: extra line for numbers that could be a very old order', 'If you bought this in 2016 or earlier and you\'re sure this is the order number, go ahead and send it.' ),
		'pn_after'      => array( 'Message after sending a product number along with real orders', 'This looks like a TPT product number (the Item ID on your receipt), so I couldn\'t match it. Send me the Order Number from that receipt and I\'ll add it.' ),
		'freebies'    => array( 'Freebies checkbox wording', 'Yes, email me 5 days of free Benchmark resources! One freebie a day for five days, then my regular teacher emails. Unsubscribe anytime.' ),
		'button'      => array( 'Button', 'Add them to my account' ),
		'gift_tag'    => array( 'Gift box small label', 'A thank-you from me' ),
		'gift_title'  => array( 'Gift box title (before an order matches)', 'A free Daily Spiral Review unit' ),
		'gift_text'   => array( 'Gift box text (before an order matches)', 'Once your first order matches, a full unit of Daily Spiral Review for your grade goes straight into your account. It\'s yours to keep, no code needed.' ),
		'gift_after'  => array( 'Gift box text (after it\'s added)', 'Three weeks of five-question warm ups for your whole class, ready to project tomorrow morning. It\'s yours to keep.' ),
		'help_title'  => array( 'Help box title', 'Where\'s my order number?' ),
		'help_steps'  => array( 'Help box steps (one per line)', "Log in to TPT and open My Purchases.\nClick View Receipt next to any resource.\nCopy the order number at the top (not the item number)." ),
		'help_note'   => array( 'Help box small print', 'I only use your order number and last name to match your purchase to my sales records. Products I no longer sell can\'t be added.' ),
		'email_intro' => array( 'Follow-up email: first line', 'Good news: the TPT order you sent over is now in your Markers and Minions account. Here\'s what was added:' ),
	);
}

function mmtc_t( $key ) {
	$saved  = get_option( 'mmtc_text', array() );
	$fields = mmtc_text_fields();
	if ( is_array( $saved ) && isset( $saved[ $key ] ) && '' !== trim( (string) $saved[ $key ] ) ) {
		return (string) $saved[ $key ];
	}
	return isset( $fields[ $key ] ) ? $fields[ $key ][1] : '';
}
