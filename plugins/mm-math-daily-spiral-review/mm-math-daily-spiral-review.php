<?php
/**
 * Plugin Name: Markers and Minions Math Daily Spiral Review
 * Description: Projected five question daily math review (Grades 1 to 5), 150 days per grade. Serves /math-daily-spiral-review/ with ?grade=N. Nothing is stored on the site; settings and results stay in the teacher's browser.
 * Version: 0.7.2
 * Author: Markers and Minions
 */
if (!defined('ABSPATH')) { exit; }

define('MM_MDSR_VERSION', '0.7.2');
define('MM_MDSR_DIR', plugin_dir_path(__FILE__));

function mm_mdsr_request_path() {
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $path = parse_url($uri, PHP_URL_PATH);
    return trim((string) $path, '/');
}

function mm_mdsr_asset($name) {
    $file = MM_MDSR_DIR . 'assets/' . $name;
    return is_readable($file) ? file_get_contents($file) : '';
}


/**
 * Who gets the full 150 days. Everyone gets Week 1 (days 1 to 5) free.
 * The full year needs a yearly license for the grade: a completed or processing WooCommerce order
 * (within the last 365 days) or an active subscription for the product whose SKU is MM-DSRM-G{grade},
 * for example MM-DSRM-G3. Administrators always see the full year (add ?view=visitor to preview what visitors see).
 * Other code can override this with the filter mm_mdsr_has_license ($has, $grade, $user_id).
 */
function mm_mdsr_product_id($grade) {
    return function_exists('wc_get_product_id_by_sku') ? (int) wc_get_product_id_by_sku('MM-DSRM-G' . (int) $grade) : 0;
}

function mm_mdsr_has_license($grade) {
    $uid = get_current_user_id();
    $has = false;
    $visitor_view = isset($_GET['view']) && $_GET['view'] === 'visitor';
    if ($uid && current_user_can('manage_options') && !$visitor_view) {
        $has = true;
    } elseif ($uid) {
        $pid = mm_mdsr_product_id($grade);
        if ($pid && function_exists('wc_get_orders')) {
            $orders = wc_get_orders(array(
                'customer_id' => $uid,
                'status' => array('wc-completed', 'wc-processing'),
                'date_created' => '>' . (time() - 365 * DAY_IN_SECONDS),
                'limit' => -1,
            ));
            foreach ($orders as $o) {
                // an order that started a yearly subscription is judged by the subscription instead,
                // so a teacher who changed grades does not keep the old grade through the first order
                if (function_exists('wcs_order_contains_subscription') && wcs_order_contains_subscription($o, array('parent', 'renewal', 'switch'))) { continue; }
                foreach ($o->get_items() as $item) {
                    if ((int) $item->get_product_id() === $pid) { $has = true; break 2; }
                }
            }
        }
        if (!$has && $pid && function_exists('wcs_user_has_subscription') && (wcs_user_has_subscription($uid, $pid, 'active') || wcs_user_has_subscription($uid, $pid, 'pending-cancel'))) { $has = true; }
    }
    return (bool) apply_filters('mm_mdsr_has_license', $has, $grade, $uid);
}

/* For visitors without a license, the day map keeps the question ids only for the first week of each unit (one free week per month of the school year) and drops them elsewhere.
   The map file also holds the unit names and the Week 1 list, so only the MDSR_DAYS statement is rewritten. */
function mm_mdsr_daymap($grade, $licensed) {
    $raw = mm_mdsr_asset('daymap' . $grade . '.js');
    if ($licensed) { return $raw; }
    if (!preg_match('/window\.MDSR_DAYS=(\[.*?\n\]);/s', $raw, $m)) { return ''; }
    $data = json_decode($m[1], true);
    if (!is_array($data)) { return ''; }
    foreach ($data as $i => $day) {
        if ($i % 15 < 5) { continue; } // the first week of every unit is free: visitors pick their month
        foreach ($day as $j => $slot) { unset($data[$i][$j]['b']); }
    }
    return str_replace($m[0], 'window.MDSR_DAYS=' . wp_json_encode($data) . ';', $raw);
}

add_action('template_redirect', function () {
    if (mm_mdsr_request_path() !== 'math-daily-spiral-review') { return; }

    $grade = isset($_GET['grade']) ? intval($_GET['grade']) : 1;
    if ($grade < 1 || $grade > 5) { $grade = 1; }
    // ?test=1 shows every day, with a clearly marked placeholder for any question that is not built yet
    $test = isset($_GET['test']) && $_GET['test'] === '1' && current_user_can('manage_options');
    $licensed = mm_mdsr_has_license($grade);
    $pid = mm_mdsr_product_id($grade);
    $buy = $pid ? get_permalink($pid) : home_url('/shop/');
    $buy = apply_filters('mm_mdsr_buy_url', $buy, $grade);

    // Only the current grade and the grade before it are sent (grade 1 reviews Kindergarten, which has its own small file).
    $prior = ($grade === 1) ? 'gradeK.js' : 'grade' . ($grade - 1) . '.js';
    $scripts = array('standards' . $grade . '.js', 'core.js', $prior, 'grade' . $grade . '.js', 'daymap' . $grade . '.js');
    if ($test) { $scripts[] = 'types' . $grade . '.js'; }
    $scripts[] = 'ui.js';
    $css = mm_mdsr_asset('app.css');

    status_header(200);
    nocache_headers();
    header('Content-Type: text/html; charset=utf-8');
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Math Daily Spiral Review, Grade <?php echo (int) $grade; ?> | Markers and Minions</title>
<meta name="robots" content="noindex">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style><?php echo $css; ?></style>
</head>
<body>
<div id="mdsr-wrap"><div id="mdsr-stage"></div></div>
<div id="mdsr-print"></div>
<script>window.MDSR_GRADE=<?php echo (int) $grade; ?>;window.MDSR_TESTMODE=<?php echo $test ? 'true' : 'false'; ?>;<?php if (!$licensed && !$test) { echo 'window.MDSR_FREE_DAYS=5;window.MDSR_FREE_BY_MONTH=true;window.MDSR_BUY_URL=' . wp_json_encode(esc_url_raw($buy)) . ';'; if (!is_user_logged_in()) { echo 'window.MDSR_LOGIN_URL=' . wp_json_encode(esc_url_raw(wp_login_url(home_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '/')))) . ';'; } } ?></script>
<?php foreach ($scripts as $s) { echo '<script>' . ($s === 'daymap' . $grade . '.js' ? mm_mdsr_daymap($grade, $licensed || $test) : mm_mdsr_asset($s)) . '</script>' . "\n"; } ?>
</body>
</html>
<?php
    exit;
}, 1);
