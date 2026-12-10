<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$mmes_user = wp_get_current_user();
$mmes_role = mmes_is_student( $mmes_user ) ? 'student' : ( mmes_is_parent( $mmes_user ) ? 'parent' : ( $mmes_user->exists() ? 'blocked' : 'guest' ) );
$mmes_ver  = MMES_VERSION . '.' . filemtime( MMES_DIR . 'assets/app.js' );
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>ELA Studio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&display=swap">
<link rel="stylesheet" href="<?php echo esc_url( MMES_URL . 'assets/base.css?v=' . $mmes_ver ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( MMES_URL . 'assets/app.css?v=' . $mmes_ver ); ?>">
</head>
<body>
<?php if ( 'guest' === $mmes_role || 'blocked' === $mmes_role ) : ?>
<main class="login-wrap">
	<div class="logo big" aria-label="ELA Studio"><b>E</b><b>L</b><b>A</b><b class="sp"></b><b>S</b><b>t</b><b>u</b><b>d</b><b>i</b><b>o</b></div>
	<?php if ( 'blocked' === $mmes_role ) : ?>
		<div class="panel login-card">
			<h2>ELA Studio is in preview</h2>
			<p>It opens to families soon. Thanks for your patience!</p>
			<p><a class="btn" href="<?php echo esc_url( wp_logout_url( mmes_page_url() ) ); ?>">Log out</a></p>
		</div>
	<?php else : ?>
		<form class="panel login-card" method="post" autocomplete="off">
			<h2>Student login</h2>
			<?php if ( ! empty( $GLOBALS['mmes_login_error'] ) ) : ?><div class="fb no"><?php echo esc_html( $GLOBALS['mmes_login_error'] ); ?></div><?php endif; ?>
			<label class="field"><span class="lbl">Username</span><input type="text" name="log" autocapitalize="none" spellcheck="false" required></label>
			<label class="field"><span class="lbl">Password</span><input type="password" name="pwd" required></label>
			<input type="hidden" name="mmes_login" value="1">
			<?php wp_nonce_field( 'mmes_login', '_mmes' ); ?>
			<button class="btn primary" type="submit">Let's go!</button>
			<p class="note" style="margin-top:18px">Grown ups: <a href="<?php echo esc_url( wp_login_url( mmes_page_url() ) ); ?>">log in to your parent account</a>.</p>
		</form>
	<?php endif; ?>
</main>
<?php else : ?>
<div id="app" class="wrap" aria-live="polite"><p class="note">Loading...</p></div>
<div id="modal" hidden></div>
<canvas id="fx" aria-hidden="true"></canvas>
<div id="toast" role="status" aria-live="polite"></div>
<script>window.MMES=<?php echo wp_json_encode( mmes_boot_data() ); ?>;</script>
<script src="<?php echo esc_url( MMES_URL . 'assets/app.js?v=' . $mmes_ver ); ?>"></script>
<?php endif; ?>
</body>
</html>
