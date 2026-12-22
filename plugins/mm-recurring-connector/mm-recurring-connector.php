<?php
/**
 * Plugin Name: Markers and Minions Recurring Connector
 * Description: A private, read-only Claude connector that reports active subscribers, Thinking Space members and monthly recurring revenue from WooCommerce Subscriptions. Only a signed-in store manager can connect it.
 * Version: 1.0.1
 * Author: Markers and Minions
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) exit;

define('MMRC_VERSION', '1.0.1');
define('MMRC_BASE', 'mm-connector');
define('MMRC_CAP', 'manage_woocommerce');
define('MMRC_ACCESS_TTL', HOUR_IN_SECONDS);
define('MMRC_REFRESH_TTL', 90 * DAY_IN_SECONDS);

/* ---------- URLs ---------- */

function mmrc_issuer() { return untrailingslashit(home_url()); }
function mmrc_url($p) { return mmrc_issuer() . '/' . MMRC_BASE . '/' . $p; }
function mmrc_mcp_url() { return mmrc_url('mcp'); }
function mmrc_resource_meta_url() { return mmrc_issuer() . '/.well-known/oauth-protected-resource/' . MMRC_BASE . '/mcp'; }

/* ---------- Router ---------- */

add_action('init', 'mmrc_route', 0);
function mmrc_route() {
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $home = (string) parse_url(home_url('/'), PHP_URL_PATH);
    if ($home && $home !== '/' && strpos($path, $home) === 0) $path = '/' . substr($path, strlen($home));
    $path = '/' . trim($path, '/');

    if (strpos($path, '/.well-known/oauth-') === 0 || strpos($path, '/.well-known/openid') === 0 || strpos($path, '/' . MMRC_BASE . '/') === 0) {
        $GLOBALS['mmrc_req'] = ($_SERVER['REQUEST_METHOD'] ?? '') . ' ' . $path;
        $raw = file_get_contents('php://input');
        $GLOBALS['mmrc_in'] = strpos($path, '/register') !== false ? substr((string) $raw, 0, 600) : (strlen((string) $raw) ? strlen((string) $raw) . ' bytes' : '');
    }
    if (strpos($path, '/.well-known/oauth-protected-resource') === 0) mmrc_json(mmrc_resource_meta());
    if (strpos($path, '/.well-known/oauth-authorization-server') === 0 || strpos($path, '/.well-known/openid-configuration') === 0) mmrc_json(mmrc_server_meta());
    if (strpos($path, '/' . MMRC_BASE . '/') !== 0) return;

    if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
    nocache_headers();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'OPTIONS') { status_header(204); exit; }

    switch (substr($path, strlen('/' . MMRC_BASE . '/'))) {
        case 'register': mmrc_register(); break;
        case 'authorize': mmrc_authorize(); break;
        case 'token': mmrc_token(); break;
        case 'mcp': mmrc_mcp(); break;
        default: mmrc_json(['error' => 'not_found'], 404);
    }
}

function mmrc_log($status, $note = '') {
    if (empty($GLOBALS['mmrc_req'])) return;
    $log = get_option('mmrc_log', []);
    $log[] = ['t' => gmdate('Y-m-d H:i:s'), 'req' => $GLOBALS['mmrc_req'], 'status' => $status, 'ua' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 80), 'in' => $GLOBALS['mmrc_in'] ?? '', 'note' => substr((string) $note, 0, 300)];
    update_option('mmrc_log', array_slice($log, -40), false);
}

function mmrc_json($data, $status = 200, $headers = []) {
    mmrc_log($status, isset($data['error']) ? $data['error'] . ' ' . ($data['error_description'] ?? '') : '');
    status_header($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    foreach ($headers as $h) header($h);
    echo wp_json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

function mmrc_body() {
    $raw = file_get_contents('php://input');
    $type = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($type, 'application/json') !== false) { $d = json_decode($raw, true); return is_array($d) ? $d : []; }
    $d = [];
    parse_str((string) $raw, $d);
    return array_merge($_POST, $d);
}

/* ---------- Metadata ---------- */

function mmrc_resource_meta() {
    return [
        'resource' => mmrc_mcp_url(),
        'authorization_servers' => [mmrc_issuer()],
        'scopes_supported' => ['revenue:read'],
        'bearer_methods_supported' => ['header'],
        'resource_name' => 'Markers and Minions recurring revenue',
    ];
}

function mmrc_server_meta() {
    return [
        'issuer' => mmrc_issuer(),
        'authorization_endpoint' => mmrc_url('authorize'),
        'token_endpoint' => mmrc_url('token'),
        'registration_endpoint' => mmrc_url('register'),
        'response_types_supported' => ['code'],
        'grant_types_supported' => ['authorization_code', 'refresh_token'],
        'code_challenge_methods_supported' => ['S256'],
        'token_endpoint_auth_methods_supported' => ['none', 'client_secret_post', 'client_secret_basic'],
        'scopes_supported' => ['revenue:read'],
    ];
}

/* ---------- Clients (dynamic registration) ---------- */

function mmrc_allowed_redirect($uri) {
    $p = wp_parse_url($uri);
    if (!$p || ($p['scheme'] ?? '') !== 'https' || empty($p['host'])) return false;
    $host = strtolower($p['host']);
    foreach (['claude.ai', 'claude.com'] as $ok) {
        if ($host === $ok || substr($host, -strlen('.' . $ok)) === '.' . $ok) return true;
    }
    return false;
}

function mmrc_register() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') mmrc_json(['error' => 'invalid_request'], 405);
    $b = mmrc_body();
    $uris = array_values(array_filter((array) ($b['redirect_uris'] ?? []), 'is_string'));
    if (!$uris) mmrc_json(['error' => 'invalid_redirect_uri'], 400);
    foreach ($uris as $u) if (!mmrc_allowed_redirect($u)) mmrc_json(['error' => 'invalid_redirect_uri', 'error_description' => 'Only Claude can connect.'], 400);

    $method = in_array($b['token_endpoint_auth_method'] ?? 'none', ['none', 'client_secret_post', 'client_secret_basic'], true) ? ($b['token_endpoint_auth_method'] ?? 'none') : 'none';
    $id = 'mmrc_' . wp_generate_password(24, false);
    $secret = $method === 'none' ? '' : wp_generate_password(40, false);
    $clients = get_option('mmrc_clients', []);
    if (count($clients) >= 50) $clients = array_slice($clients, -40, null, true);
    $clients[$id] = ['uris' => $uris, 'name' => sanitize_text_field($b['client_name'] ?? 'Claude'), 'secret' => $secret ? hash('sha256', $secret) : '', 'method' => $method, 'at' => time()];
    update_option('mmrc_clients', $clients, false);

    $out = ['client_id' => $id, 'client_id_issued_at' => time(), 'redirect_uris' => $uris, 'token_endpoint_auth_method' => $method,
        'grant_types' => ['authorization_code', 'refresh_token'], 'response_types' => ['code'], 'client_name' => $clients[$id]['name']];
    if ($secret) { $out['client_secret'] = $secret; $out['client_secret_expires_at'] = 0; }
    mmrc_json($out, 201);
}

function mmrc_client($id) { $c = get_option('mmrc_clients', []); return isset($c[$id]) ? $c[$id] : null; }

/* ---------- Authorize (sign in + consent) ---------- */

function mmrc_authorize() {
    $q = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? wp_unslash($_POST) : wp_unslash($_GET);
    $client_id = (string) ($q['client_id'] ?? '');
    $redirect = (string) ($q['redirect_uri'] ?? '');
    $client = mmrc_client($client_id);
    if (!$client) mmrc_page('This connection link is not valid. Start again from Claude.');
    if (!$redirect && count($client['uris']) === 1) $redirect = $client['uris'][0];
    if (!in_array($redirect, $client['uris'], true)) mmrc_page('This connection link is not valid. Start again from Claude.');

    $state = (string) ($q['state'] ?? '');
    $back = function ($args) use ($redirect, $state) {
        if ($state !== '') $args['state'] = $state;
        mmrc_log(302, 'back to Claude: ' . implode(',', array_keys($args)));
        wp_redirect(add_query_arg(array_map('rawurlencode', $args), $redirect));
        exit;
    };
    if (($q['response_type'] ?? '') !== 'code') $back(['error' => 'unsupported_response_type']);
    if (empty($q['code_challenge']) || ($q['code_challenge_method'] ?? '') !== 'S256') $back(['error' => 'invalid_request', 'error_description' => 'PKCE S256 required']);

    if (!is_user_logged_in()) { wp_safe_redirect(wp_login_url(home_url($_SERVER['REQUEST_URI']))); exit; }
    if (!current_user_can(MMRC_CAP)) mmrc_page('Only a store manager can connect this.');

    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        if (!wp_verify_nonce($q['_mmrc'] ?? '', 'mmrc_consent')) mmrc_page('That took too long. Start again from Claude.');
        if (($q['decision'] ?? '') !== 'allow') $back(['error' => 'access_denied']);
        $code = wp_generate_password(48, false);
        set_transient('mmrc_code_' . hash('sha256', $code), [
            'client' => $client_id, 'redirect' => $redirect, 'challenge' => (string) $q['code_challenge'], 'user' => get_current_user_id(),
        ], 10 * MINUTE_IN_SECONDS);
        $back(['code' => $code]);
    }

    $fields = '';
    foreach (['client_id', 'redirect_uri', 'response_type', 'code_challenge', 'code_challenge_method', 'state', 'scope', 'resource'] as $k) {
        if (isset($q[$k])) $fields .= '<input type="hidden" name="' . esc_attr($k) . '" value="' . esc_attr($q[$k]) . '">';
    }
    if (!isset($q['redirect_uri'])) $fields .= '<input type="hidden" name="redirect_uri" value="' . esc_attr($redirect) . '">';
    $fields .= wp_nonce_field('mmrc_consent', '_mmrc', false, false);
    mmrc_page('<p>Claude is asking to read your <strong>subscriber and member counts</strong> and your <strong>monthly recurring revenue</strong>. It cannot see customer names or emails, and it cannot change anything.</p>
<form method="post" action="' . esc_url(mmrc_url('authorize')) . '">' . $fields . '
<button name="decision" value="allow" class="go">Allow</button> <button name="decision" value="deny" class="no">Cancel</button></form>', true);
}

function mmrc_page($html, $raw = false) {
    mmrc_log(200, 'page: ' . wp_strip_all_tags(substr($html, 0, 120)));
    status_header(200);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Connect Claude</title><style>
body{font:17px/1.5 -apple-system,system-ui,sans-serif;background:#F4F7F7;color:#16302F;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0;padding:20px}
.c{background:#fff;border-radius:16px;padding:28px;max-width:420px;box-shadow:0 2px 10px #0001}h1{font-size:22px;margin:0 0 12px}
button{font:inherit;font-weight:600;border:0;border-radius:10px;padding:12px 22px;cursor:pointer;margin-top:8px}.go{background:#0F766E;color:#fff}.no{background:#E6ECEC;color:#16302F}
</style></head><body><div class="c"><h1>Connect Claude to Markers and Minions</h1>' . ($raw ? $html : '<p>' . esc_html($html) . '</p>') . '</div></body></html>';
    exit;
}

/* ---------- Token ---------- */

function mmrc_token() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') mmrc_json(['error' => 'invalid_request'], 405);
    $b = mmrc_body();
    $client_id = (string) ($b['client_id'] ?? '');
    $secret = (string) ($b['client_secret'] ?? '');
    if (!empty($_SERVER['PHP_AUTH_USER'])) { $client_id = $_SERVER['PHP_AUTH_USER']; $secret = (string) ($_SERVER['PHP_AUTH_PW'] ?? ''); }
    else {
        $h = mmrc_auth_header();
        if (stripos($h, 'Basic ') === 0) { $pair = explode(':', (string) base64_decode(substr($h, 6)), 2); $client_id = urldecode($pair[0]); $secret = urldecode($pair[1] ?? ''); }
    }
    $client = mmrc_client($client_id);
    if (!$client) mmrc_json(['error' => 'invalid_client'], 401);
    if ($client['secret'] && !hash_equals($client['secret'], hash('sha256', $secret))) mmrc_json(['error' => 'invalid_client'], 401);

    $grant = $b['grant_type'] ?? '';
    if ($grant === 'authorization_code') {
        $key = 'mmrc_code_' . hash('sha256', (string) ($b['code'] ?? ''));
        $c = get_transient($key);
        delete_transient($key);
        if (!$c || $c['client'] !== $client_id) mmrc_json(['error' => 'invalid_grant'], 400);
        if (isset($b['redirect_uri']) && $b['redirect_uri'] !== $c['redirect']) mmrc_json(['error' => 'invalid_grant'], 400);
        $calc = rtrim(strtr(base64_encode(hash('sha256', (string) ($b['code_verifier'] ?? ''), true)), '+/', '-_'), '=');
        if (!hash_equals($c['challenge'], $calc)) mmrc_json(['error' => 'invalid_grant', 'error_description' => 'PKCE check failed'], 400);
        mmrc_json(mmrc_issue($client_id, (int) $c['user']));
    }
    if ($grant === 'refresh_token') {
        $h = hash('sha256', (string) ($b['refresh_token'] ?? ''));
        $all = get_option('mmrc_refresh', []);
        $r = $all[$h] ?? null;
        unset($all[$h]);
        update_option('mmrc_refresh', $all, false);
        if (!$r || $r['client'] !== $client_id || $r['exp'] < time()) mmrc_json(['error' => 'invalid_grant'], 400);
        mmrc_json(mmrc_issue($client_id, (int) $r['user']));
    }
    mmrc_json(['error' => 'unsupported_grant_type'], 400);
}

function mmrc_issue($client_id, $user) {
    $gen = (int) get_option('mmrc_gen', 1);
    $access = wp_generate_password(48, false);
    $refresh = wp_generate_password(48, false);
    set_transient('mmrc_at_' . hash('sha256', $access), ['client' => $client_id, 'user' => $user, 'gen' => $gen], MMRC_ACCESS_TTL);
    $all = array_filter(get_option('mmrc_refresh', []), function ($r) { return $r['exp'] > time(); });
    $all[hash('sha256', $refresh)] = ['client' => $client_id, 'user' => $user, 'exp' => time() + MMRC_REFRESH_TTL];
    update_option('mmrc_refresh', $all, false);
    return ['access_token' => $access, 'token_type' => 'Bearer', 'expires_in' => MMRC_ACCESS_TTL, 'refresh_token' => $refresh, 'scope' => 'revenue:read'];
}

function mmrc_auth_header() {
    foreach (['HTTP_AUTHORIZATION', 'REDIRECT_HTTP_AUTHORIZATION'] as $k) if (!empty($_SERVER[$k])) return (string) $_SERVER[$k];
    if (function_exists('getallheaders')) foreach (getallheaders() as $n => $v) if (strtolower($n) === 'authorization') return (string) $v;
    return '';
}

/* ---------- MCP endpoint ---------- */

function mmrc_mcp() {
    $challenge = 'WWW-Authenticate: Bearer resource_metadata="' . mmrc_resource_meta_url() . '"';
    $h = mmrc_auth_header();
    $t = stripos($h, 'Bearer ') === 0 ? trim(substr($h, 7)) : '';
    $tok = $t ? get_transient('mmrc_at_' . hash('sha256', $t)) : false;
    if (!$tok || (int) $tok['gen'] !== (int) get_option('mmrc_gen', 1) || !user_can((int) $tok['user'], MMRC_CAP)) {
        mmrc_json(['error' => 'invalid_token'], 401, [$challenge]);
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') mmrc_json(['error' => 'method_not_allowed'], 405, ['Allow: POST']);

    $msg = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($msg)) mmrc_json(['jsonrpc' => '2.0', 'id' => null, 'error' => ['code' => -32700, 'message' => 'Parse error']], 400);
    $batch = array_keys($msg) === range(0, count($msg) - 1);
    $out = [];
    foreach ($batch ? $msg : [$msg] as $m) { $r = mmrc_rpc($m); if ($r !== null) $out[] = $r; }
    $GLOBALS['mmrc_in'] = implode(',', array_map(function ($m) { return is_array($m) ? (string) ($m['method'] ?? '?') : '?'; }, $batch ? $msg : [$msg]));
    if (!$out) { mmrc_log(202); status_header(202); exit; }
    mmrc_json($batch ? $out : $out[0]);
}

function mmrc_rpc($m) {
    if (!is_array($m) || !isset($m['method'])) return null;
    if (!array_key_exists('id', $m)) return null; // notification
    $id = $m['id'];
    $ok = function ($result) use ($id) { return ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]; };
    switch ($m['method']) {
        case 'initialize':
            $want = $m['params']['protocolVersion'] ?? '';
            $ver = in_array($want, ['2025-11-25', '2025-06-18', '2025-03-26', '2024-11-05'], true) ? $want : '2025-06-18';
            return $ok(['protocolVersion' => $ver, 'capabilities' => ['tools' => ['listChanged' => false]],
                'serverInfo' => ['name' => 'Markers and Minions Recurring', 'version' => MMRC_VERSION],
                'instructions' => 'Read-only counts of active resource subscribers and Thinking Space members, and monthly recurring revenue, from markersandminions.com.']);
        case 'ping':
            return $ok(new stdClass());
        case 'tools/list':
            return $ok(['tools' => [[
                'name' => 'get_recurring_revenue',
                'title' => 'Subscribers, members and monthly recurring revenue',
                'description' => 'Returns active paying resource subscribers and Thinking Space members on markersandminions.com, how many are in a free trial or cancelling, and monthly recurring revenue (MRR, before tax and fees; annual plans count as one twelfth) for each group and in total. No customer names or emails.',
                'inputSchema' => ['type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false],
                'annotations' => ['readOnlyHint' => true, 'openWorldHint' => false],
            ]]]);
        case 'tools/call':
            if (($m['params']['name'] ?? '') !== 'get_recurring_revenue') return ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => -32602, 'message' => 'Unknown tool']];
            $data = mmrc_numbers();
            return $ok(['content' => [['type' => 'text', 'text' => wp_json_encode($data)]], 'structuredContent' => $data, 'isError' => false]);
    }
    return ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => -32601, 'message' => 'Method not found']];
}

/* ---------- The numbers ---------- */

function mmrc_guess_group($name) {
    $n = strtolower($name);
    if (strpos($n, 'thinking space') !== false || strpos($n, 'founder') !== false) return 'members';
    if (strpos($n, 'spiral') !== false) return 'other';
    return 'subscribers';
}

function mmrc_group_of($product_id, $name) {
    $map = get_option('mmrc_groups', []);
    return $map[$product_id] ?? mmrc_guess_group($name);
}

function mmrc_monthly($amount, $period, $interval) {
    $interval = max(1, (int) $interval);
    switch ($period) {
        case 'day': return $amount * 365 / 12 / $interval;
        case 'week': return $amount * 52 / 12 / $interval;
        case 'year': return $amount / 12 / $interval;
        default: return $amount / $interval;
    }
}

function mmrc_numbers() {
    $empty = function ($label) { return ['label' => $label, 'count' => 0, 'mrr' => 0.0, 'trials' => 0, 'cancelling' => 0, '_people' => [], '_trial' => [], '_cancel' => []]; };
    $g = ['subscribers' => $empty('Resource subscribers'), 'members' => $empty('Thinking Space members'), 'other' => $empty('Other subscriptions')];
    $products = [];
    if (function_exists('wcs_get_subscriptions')) {
        $subs = wcs_get_subscriptions(['subscriptions_per_page' => -1, 'subscription_status' => ['active', 'pending-cancel']]);
        $now = time();
        foreach ($subs as $sub) {
            $items = $sub->get_items();
            $first = reset($items);
            if (!$first) continue;
            $pid = (int) $first->get_product_id();
            $name = $first->get_name();
            $key = mmrc_group_of($pid, $name);
            if ($key === 'ignore') continue;
            $who = (int) $sub->get_customer_id() ?: $sub->get_billing_email();
            if ($sub->has_status('pending-cancel')) { $g[$key]['_cancel'][$who] = 1; continue; }
            $trial_end = (int) $sub->get_time('trial_end');
            if ($trial_end > $now) { $g[$key]['_trial'][$who] = 1; continue; }
            $amount = (float) $sub->get_total() - (float) $sub->get_total_tax();
            $mrr = mmrc_monthly($amount, $sub->get_billing_period(), $sub->get_billing_interval());
            $g[$key]['_people'][$who] = 1;
            $g[$key]['mrr'] += $mrr;
            if (!isset($products[$pid])) $products[$pid] = ['product' => get_the_title($pid) ?: $name, 'group' => $key, 'count' => 0, 'mrr' => 0.0];
            $products[$pid]['count']++;
            $products[$pid]['mrr'] += $mrr;
        }
    }
    $total = 0.0;
    foreach ($g as $k => $v) {
        $g[$k]['count'] = count($v['_people']);
        $g[$k]['trials'] = count($v['_trial']);
        $g[$k]['cancelling'] = count($v['_cancel']);
        $g[$k]['mrr'] = round($v['mrr'], 2);
        $total += $v['mrr'];
        unset($g[$k]['_people'], $g[$k]['_trial'], $g[$k]['_cancel']);
    }
    foreach ($products as &$p) $p['mrr'] = round($p['mrr'], 2);
    usort($products, function ($a, $b) { return $b['mrr'] <=> $a['mrr']; });
    return [
        'as_of' => gmdate('c'),
        'currency' => function_exists('get_woocommerce_currency') ? get_woocommerce_currency() : 'USD',
        'subscribers' => $g['subscribers'],
        'members' => $g['members'],
        'other' => $g['other'],
        'total_mrr' => round($total, 2),
        'recurring_mrr' => round($g['subscribers']['mrr'] + $g['members']['mrr'], 2),
        'by_product' => array_values($products),
        'note' => 'Counts are unique paying people. MRR is before tax and payment fees; trials and cancelling subscriptions are not counted in MRR.',
    ];
}

/* ---------- Admin page: WooCommerce > Recurring Connector ---------- */

add_action('admin_menu', function () {
    add_submenu_page('woocommerce', 'Recurring Connector', 'Recurring Connector', MMRC_CAP, 'mmrc', 'mmrc_admin');
}, 99);

function mmrc_admin() {
    if (!current_user_can(MMRC_CAP)) return;
    if (!empty($_POST['mmrc_save']) && check_admin_referer('mmrc_admin')) {
        $map = [];
        foreach ((array) ($_POST['group'] ?? []) as $pid => $grp) {
            if (in_array($grp, ['subscribers', 'members', 'other', 'ignore'], true)) $map[(int) $pid] = $grp;
        }
        update_option('mmrc_groups', $map, false);
        echo '<div class="notice notice-success"><p>Saved.</p></div>';
    }
    if (!empty($_POST['mmrc_disconnect']) && check_admin_referer('mmrc_admin')) {
        update_option('mmrc_gen', (int) get_option('mmrc_gen', 1) + 1, false);
        delete_option('mmrc_refresh');
        delete_option('mmrc_clients');
        echo '<div class="notice notice-success"><p>Claude is disconnected. Connect again from Claude whenever you like.</p></div>';
    }
    $n = mmrc_numbers();
    $money = function ($v) { return function_exists('wc_price') ? wc_price($v) : '$' . number_format($v, 2); };
    $prods = function_exists('wc_get_products') ? wc_get_products(['type' => ['subscription', 'variable-subscription'], 'limit' => -1, 'status' => ['publish', 'private', 'draft']]) : [];
    $map = get_option('mmrc_groups', []);
    ?>
    <div class="wrap">
        <h1>Recurring Connector</h1>
        <p>Claude connector address (Claude &gt; Settings &gt; Connectors &gt; Add custom connector):</p>
        <p><input type="text" readonly value="<?php echo esc_attr(mmrc_mcp_url()); ?>" style="width:100%;max-width:560px" onclick="this.select()"></p>
        <h2>Right now</h2>
        <table class="widefat striped" style="max-width:720px">
            <thead><tr><th>Group</th><th>Paying people</th><th>In free trial</th><th>Cancelling</th><th>Monthly recurring</th></tr></thead>
            <tbody>
            <?php foreach (['subscribers', 'members', 'other'] as $k): $v = $n[$k]; ?>
                <tr><td><?php echo esc_html($v['label']); ?></td><td><?php echo (int) $v['count']; ?></td><td><?php echo (int) $v['trials']; ?></td><td><?php echo (int) $v['cancelling']; ?></td><td><?php echo $money($v['mrr']); ?></td></tr>
            <?php endforeach; ?>
            <tr><th>Total</th><th></th><th></th><th></th><th><?php echo $money($n['total_mrr']); ?></th></tr>
            </tbody>
        </table>
        <form method="post">
            <?php wp_nonce_field('mmrc_admin'); ?>
            <h2>Which group each subscription product counts in</h2>
            <p>Guessed from the product name. Change any that are wrong, then Save.</p>
            <table class="widefat striped" style="max-width:720px"><tbody>
            <?php foreach ($prods as $p): $pid = $p->get_id(); $cur = $map[$pid] ?? mmrc_guess_group($p->get_name()); ?>
                <tr><td><?php echo esc_html($p->get_name()); ?></td><td>
                    <select name="group[<?php echo (int) $pid; ?>]">
                        <?php foreach (['subscribers' => 'Resource subscribers', 'members' => 'Thinking Space members', 'other' => 'Other', 'ignore' => 'Leave out'] as $val => $lab): ?>
                            <option value="<?php echo esc_attr($val); ?>" <?php selected($cur, $val); ?>><?php echo esc_html($lab); ?></option>
                        <?php endforeach; ?>
                    </select></td></tr>
            <?php endforeach; ?>
            </tbody></table>
            <p><button class="button button-primary" name="mmrc_save" value="1">Save</button></p>
            <h2>Connection log</h2>
            <table class="widefat striped" style="max-width:1100px;font-size:12px"><tbody>
            <?php foreach (array_reverse(get_option('mmrc_log', [])) as $l): ?>
                <tr><td><?php echo esc_html($l['t']); ?></td><td><?php echo esc_html($l['req']); ?></td><td><?php echo (int) $l['status']; ?></td><td><?php echo esc_html($l['note']); ?></td><td><?php echo esc_html($l['in']); ?></td><td><?php echo esc_html($l['ua']); ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
            <h2>Disconnect</h2>
            <p><button class="button" name="mmrc_disconnect" value="1" onclick="return confirm('Disconnect Claude from this connector?')">Disconnect Claude</button></p>
        </form>
    </div>
    <?php
}
