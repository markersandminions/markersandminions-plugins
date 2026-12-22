<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Natural reading voice for "Read it to me", through Google Cloud Text-to-Speech.
 * The Google key stays on the server. Each piece of text is turned into an MP3 once
 * and saved in uploads/mmwl-voice/, so the same lesson or word is never paid for twice.
 * If there is no key, or Google fails, the app falls back to the device voice.
 */
class MMWL_Voice {

	const VOICES = array(
		// Neural2 voices read exactly the words given. (The newer Chirp 3 HD voices sometimes add sounds or made-up words, so they are not offered.)
		'en-US-Neural2-F' => 'Neural2 F (warm woman)',
		'en-US-Neural2-H' => 'Neural2 H (bright young woman)',
		'en-US-Neural2-C' => 'Neural2 C (calm woman)',
		'en-US-Neural2-E' => 'Neural2 E (gentle woman)',
		'en-US-Neural2-D' => 'Neural2 D (friendly man)',
		'en-US-Neural2-I' => 'Neural2 I (young man)',
		'en-US-Neural2-J' => 'Neural2 J (calm man)',
	);

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_action( 'mmwl_daily_cleanup', array( __CLASS__, 'cleanup' ) );
	}

	public static function on() {
		return '' !== trim( (string) MMWL_Settings::get( 'tts_key' ) );
	}

	public static function voice() {
		$v = (string) MMWL_Settings::get( 'tts_voice' );
		return isset( self::VOICES[ $v ] ) ? $v : 'en-US-Neural2-F';
	}

	public static function routes() {
		register_rest_route(
			MMWL_Rest::NS,
			'/speak',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'speak' ),
				'permission_callback' => array( 'MMWL_Rest', 'can' ),
			)
		);
	}

	private static function dir() {
		$u = wp_upload_dir();
		return array( trailingslashit( $u['basedir'] ) . 'mmwl-voice/', trailingslashit( $u['baseurl'] ) . 'mmwl-voice/' );
	}

	public static function speak( WP_REST_Request $r ) {
		if ( ! self::on() ) {
			return new WP_Error( 'mmwl_voice_off', 'Natural voice is not set up.', array( 'status' => 404 ) );
		}
		$text = (string) $r->get_param( 'text' );
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $text ) ) );
		$text = preg_replace( '/([.!?,;:])(\s*[.,;:])+/u', '$1', $text );
		$text = mb_substr( $text, 0, 1500 );
		if ( '' === $text ) {
			return new WP_Error( 'mmwl_voice_empty', 'Nothing to read.', array( 'status' => 400 ) );
		}
		$rate  = (float) $r->get_param( 'rate' );
		$rate  = $rate > 0 ? max( 0.5, min( 1.3, $rate ) ) : 0.95;
		$rate  = round( $rate, 2 );
		$voice = self::voice();
		list( $dir, $url ) = self::dir();
		$file = md5( $voice . '|' . $rate . '|' . $text ) . '.mp3';
		if ( file_exists( $dir . $file ) ) {
			@touch( $dir . $file ); // phpcs:ignore
			return array( 'url' => $url . $file );
		}

		// Daily limit per family, so one account cannot run up the Google bill.
		$uid   = get_current_user_id();
		$ukey  = 'mmwl_voice_' . $uid . '_' . gmdate( 'Ymd' );
		$used  = (int) get_transient( $ukey );
		$limit = max( 1000, (int) MMWL_Settings::get( 'tts_daily_chars' ) );
		if ( ! user_can( $uid, 'manage_woocommerce' ) && $used + mb_strlen( $text ) > $limit ) {
			return new WP_Error( 'mmwl_voice_limit', 'Daily reading limit reached.', array( 'status' => 429 ) );
		}

		$audio = self::google( $text, $voice, $rate );
		if ( is_wp_error( $audio ) && 1.0 !== $rate ) {
			$audio = self::google( $text, $voice, 0 ); // some voices refuse a speed setting
		}
		if ( is_wp_error( $audio ) ) {
			return $audio;
		}
		if ( ! is_dir( $dir ) ) {
			wp_mkdir_p( $dir );
			file_put_contents( $dir . 'index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore
		}
		if ( false === file_put_contents( $dir . $file, $audio ) ) { // phpcs:ignore
			return new WP_Error( 'mmwl_voice_save', 'Could not save the audio.', array( 'status' => 500 ) );
		}
		set_transient( $ukey, $used + mb_strlen( $text ), DAY_IN_SECONDS );
		$m              = get_option( 'mmwl_voice_month', array() );
		$ym             = gmdate( 'Y-m' );
		$m              = array( $ym => ( isset( $m[ $ym ] ) ? (int) $m[ $ym ] : 0 ) + mb_strlen( $text ) );
		update_option( 'mmwl_voice_month', $m, false );
		return array( 'url' => $url . $file );
	}

	public static function google( $text, $voice, $rate ) {
		$cfg = array( 'audioEncoding' => 'MP3' );
		if ( $rate ) {
			$cfg['speakingRate'] = $rate;
		}
		$res = wp_remote_post(
			'https://texttospeech.googleapis.com/v1/text:synthesize?key=' . rawurlencode( trim( (string) MMWL_Settings::get( 'tts_key' ) ) ),
			array(
				'timeout' => 25,
				'headers' => array( 'Content-Type' => 'application/json', 'Referer' => home_url( '/' ) ),
				'body'    => wp_json_encode(
					array(
						'input'       => array( 'text' => $text ),
						'voice'       => array( 'languageCode' => 'en-US', 'name' => $voice ),
						'audioConfig' => $cfg,
					)
				),
			)
		);
		if ( is_wp_error( $res ) ) {
			return new WP_Error( 'mmwl_voice_net', 'Could not reach Google.', array( 'status' => 502 ) );
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( 200 !== $code || empty( $data['audioContent'] ) ) {
			$msg = isset( $data['error']['message'] ) ? $data['error']['message'] : 'Google returned ' . $code;
			return new WP_Error( 'mmwl_voice_google', $msg, array( 'status' => 502 ) );
		}
		return base64_decode( $data['audioContent'] ); // phpcs:ignore
	}

	/** Admin test: returns "Working" or Google's error message. */
	public static function test() {
		$a = self::google( 'Hi! I will read your lessons out loud.', self::voice(), 0 );
		return is_wp_error( $a ) ? $a->get_error_message() : 'Working';
	}

	public static function month_chars() {
		$m = get_option( 'mmwl_voice_month', array() );
		$ym = gmdate( 'Y-m' );
		return isset( $m[ $ym ] ) ? (int) $m[ $ym ] : 0;
	}

	/** Remove audio files not made in the last 120 days. */
	public static function cleanup() {
		list( $dir ) = self::dir();
		foreach ( (array) glob( $dir . '*.mp3' ) as $f ) {
			if ( filemtime( $f ) < time() - 120 * DAY_IN_SECONDS ) {
				@unlink( $f ); // phpcs:ignore
			}
		}
	}
}
