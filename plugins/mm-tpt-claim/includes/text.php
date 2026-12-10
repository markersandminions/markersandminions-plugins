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
