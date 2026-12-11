<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Server side Claude proxy. The API key never leaves the server.
 */
class MMWL_Claude {

	const SYSTEM = "You power Daily Quest, a daily learning game (reading, writing, science, social studies and life skills) for homeschooled children ages 6 to 13. You write original practice tasks, teaching passages and mini lessons, and you give warm, honest feedback on children's writing. Everything you write must be safe and age appropriate, factually accurate, original (never copy books, songs or copyrighted characters), and free of em dashes. Children are identified only by a game username; never ask for or include real names, addresses, schools or other personal details. The people using this app are children, so keep every passage, task and reply gentle and age appropriate (no romance, gore, frightening or mature content). If a child's answer mentions being hurt, unsafe, bullied, scared at home, or wanting to hurt themselves or someone else, do not grade or joke about it: in the feedback, kindly tell them to talk to a parent or another trusted grown-up right away. If a child's answer includes personal details, never repeat them. If a request is not about this children's learning app, reply only with {\"error\":\"off_topic\"}. Follow the output format the request asks for exactly.";

	/**
	 * @return array|WP_Error  array( 'text' => string, 'in' => int, 'out' => int )
	 */
	public static function call( $prompt, $tier = 'main', $max_tokens = 0, $system = '' ) {
		$key = trim( (string) MMWL_Settings::get( 'api_key' ) );
		if ( ! $key ) {
			return new WP_Error( 'mmwl_no_key', 'Daily Quest is not connected to Claude yet.', array( 'status' => 503 ) );
		}
		$model = 'quick' === $tier ? MMWL_Settings::get( 'model_quick' ) : MMWL_Settings::get( 'model_main' );
		if ( ! $max_tokens ) {
			$max_tokens = 'quick' === $tier ? 2500 : 9000;
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 300 ); // phpcs:ignore
		}
		$body = array(
			'model'      => $model,
			'max_tokens' => (int) $max_tokens,
			'system'     => $system ? $system : self::SYSTEM,
			'messages'   => array(
				array(
					'role'    => 'user',
					'content' => (string) $prompt,
				),
			),
		);
		$res = wp_remote_post(
			'https://api.anthropic.com/v1/messages',
			array(
				'timeout' => 240,
				'headers' => array(
					'x-api-key'         => $key,
					'anthropic-version' => '2023-06-01',
					'content-type'      => 'application/json',
				),
				'body'    => wp_json_encode( $body ),
			)
		);
		if ( is_wp_error( $res ) ) {
			return new WP_Error( 'mmwl_network', 'Claude could not be reached: ' . $res->get_error_message(), array( 'status' => 502 ) );
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( 429 === $code || 529 === $code ) {
			return new WP_Error( 'rate_limited', 'Claude needs a short break.', array( 'status' => 429 ) );
		}
		if ( $code < 200 || $code >= 300 ) {
			$msg = isset( $data['error']['message'] ) ? $data['error']['message'] : 'HTTP ' . $code;
			return new WP_Error( 'mmwl_api', 'Claude error: ' . $msg, array( 'status' => 502 ) );
		}
		$text = '';
		foreach ( (array) ( isset( $data['content'] ) ? $data['content'] : array() ) as $block ) {
			if ( isset( $block['type'] ) && 'text' === $block['type'] ) {
				$text .= $block['text'];
			}
		}
		return array(
			'text' => $text,
			'in'   => isset( $data['usage']['input_tokens'] ) ? (int) $data['usage']['input_tokens'] : 0,
			'out'  => isset( $data['usage']['output_tokens'] ) ? (int) $data['usage']['output_tokens'] : 0,
			'stop' => isset( $data['stop_reason'] ) ? $data['stop_reason'] : '',
		);
	}

	/** Pull the JSON value out of a reply that may have fences or words around it. */
	public static function extract_json( $text ) {
		$t = trim( (string) $text );
		$t = preg_replace( '/^```(?:json)?\s*/i', '', $t );
		$t = preg_replace( '/\s*```\s*$/', '', $t );
		$direct = json_decode( $t, true );
		if ( null !== $direct || 'null' === $t ) {
			return $direct;
		}
		$starts = array();
		foreach ( array( '{', '[' ) as $ch ) {
			$p = strpos( $t, $ch );
			if ( false !== $p ) {
				$starts[] = $p;
			}
		}
		if ( ! $starts ) {
			return null;
		}
		$start = min( $starts );
		$open  = $t[ $start ];
		$close = '{' === $open ? '}' : ']';
		$end   = strrpos( $t, $close );
		if ( false === $end || $end <= $start ) {
			return null;
		}
		return json_decode( substr( $t, $start, $end - $start + 1 ), true );
	}
}
