<?php
/**
 * Al Bariq Store Owner Panel — Backend API Proxy for WooCommerce REST API v3
 */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

// Secure session cookie flags
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'lifetime' => 86400 * 7,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

// -----------------------------------------------------------------------------
// Helpers
// -----------------------------------------------------------------------------

function json_response(array $payload, int $status = 200): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function load_panel_data(): array {
    if (!file_exists(PANEL_DATA_FILE)) {
        return [
            'admin_user' => DEFAULT_ADMIN_USER,
            'admin_pass_hash' => DEFAULT_ADMIN_PASS_HASH,
            'wc_store_url' => WC_STORE_URL,
            'wc_consumer_key' => WC_CONSUMER_KEY,
            'wc_consumer_secret' => WC_CONSUMER_SECRET,
            'attempts' => [],
        ];
    }
    $raw = @file_get_contents(PANEL_DATA_FILE);
    $data = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($data)) {
        $data = [];
    }
    return array_merge([
        'admin_user' => DEFAULT_ADMIN_USER,
        'admin_pass_hash' => DEFAULT_ADMIN_PASS_HASH,
        'wc_store_url' => WC_STORE_URL,
        'wc_consumer_key' => WC_CONSUMER_KEY,
        'wc_consumer_secret' => WC_CONSUMER_SECRET,
        'attempts' => [],
    ], $data);
}

function save_panel_data(array $data): bool {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return @file_put_contents(PANEL_DATA_FILE, $json, LOCK_EX) !== false;
}

function get_client_ip(): string {
    return (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function is_rate_limited(array &$data): bool {
    $ip = get_client_ip();
    $now = time();
    $entry = $data['attempts'][$ip] ?? ['count' => 0, 'locked_until' => 0];
    if (($entry['locked_until'] ?? 0) > $now) {
        return true;
    }
    if (($entry['locked_until'] ?? 0) > 0 && $entry['locked_until'] <= $now) {
        unset($data['attempts'][$ip]);
    }
    return false;
}

function record_failed_attempt(array &$data): void {
    $ip = get_client_ip();
    $now = time();
    $entry = $data['attempts'][$ip] ?? ['count' => 0, 'locked_until' => 0];
    $entry['count'] = (int)$entry['count'] + 1;
    if ($entry['count'] >= MAX_LOGIN_ATTEMPTS) {
        $entry['locked_until'] = $now + LOCKOUT_SECONDS;
        $entry['count'] = 0;
    }
    $data['attempts'][$ip] = $entry;
    save_panel_data($data);
}

function clear_failed_attempts(array &$data): void {
    $ip = get_client_ip();
    if (isset($data['attempts'][$ip])) {
        unset($data['attempts'][$ip]);
        save_panel_data($data);
    }
}

function is_action_rate_limited(array &$data, string $bucket, int $maxAttempts = 10, int $windowSeconds = 600): bool {
    $ip = get_client_ip();
    $now = time();
    if (!isset($data['rate_limits']) || !is_array($data['rate_limits'])) {
        $data['rate_limits'] = [];
    }
    $key = $bucket . ':' . $ip;
    $entry = $data['rate_limits'][$key] ?? ['count' => 0, 'reset_at' => $now + $windowSeconds];
    if (($entry['reset_at'] ?? 0) <= $now) {
        $entry = ['count' => 0, 'reset_at' => $now + $windowSeconds];
    }
    if ((int)$entry['count'] >= $maxAttempts) {
        return true;
    }
    $entry['count'] = (int)$entry['count'] + 1;
    $data['rate_limits'][$key] = $entry;
    if (count($data['rate_limits']) > 500) {
        foreach ($data['rate_limits'] as $k => $v) {
            if (($v['reset_at'] ?? 0) <= $now) unset($data['rate_limits'][$k]);
        }
    }
    save_panel_data($data);
    return false;
}

function is_safe_public_https_url(string $url): bool {
    $parts = parse_url($url);
    if (!is_array($parts) || strtolower((string)($parts['scheme'] ?? '')) !== 'https') {
        return false;
    }
    $host = strtolower((string)($parts['host'] ?? ''));
    if ($host === '' || $host === 'localhost' || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
        return false;
    }
    $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
    if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
        return false;
    }
    // Reject private, reserved, loopback, and link-local ranges (SSRF guard)
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
        return false;
    }
    return true;
}

function ensure_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return (string)$_SESSION['csrf_token'];
}

function require_csrf(): void {
    $header = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';
    if ($expected === '' || !hash_equals($expected, $header)) {
        json_response(['ok' => false, 'error' => 'Invalid security token (CSRF). Please refresh.'], 403);
    }
}

function require_auth(): void {
    if (empty($_SESSION['albariq_admin_auth'])) {
        json_response(['ok' => false, 'error' => 'Unauthorized'], 401);
    }
    // Release session file lock on read requests so parallel API calls execute concurrently
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && session_status() === PHP_SESSION_ACTIVE) {
        @session_write_close();
    }
}

function panel_cache_dir(): string {
    $dir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'abq_panel_cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    return $dir;
}

function panel_cache_get(string $key, int $ttl = 45): ?array {
    if (!empty($_GET['fresh'])) {
        return null;
    }
    $file = panel_cache_dir() . DIRECTORY_SEPARATOR . preg_replace('/[^a-zA-Z0-9_-]/', '_', $key) . '.json';
    if (!is_file($file)) {
        return null;
    }
    $age = time() - (int)@filemtime($file);
    if ($age < 0 || $age > $ttl) {
        return null;
    }
    $raw = @file_get_contents($file);
    $dec = $raw ? json_decode($raw, true) : null;
    return is_array($dec) ? $dec : null;
}

function panel_cache_set(string $key, array $val): void {
    $file = panel_cache_dir() . DIRECTORY_SEPARATOR . preg_replace('/[^a-zA-Z0-9_-]/', '_', $key) . '.json';
    @file_put_contents($file, json_encode($val, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
}

function panel_cache_flush(): void {
    $files = @glob(panel_cache_dir() . DIRECTORY_SEPARATOR . '*.json');
    if (is_array($files)) {
        foreach ($files as $f) {
            @unlink($f);
        }
    }
}

function wc_credentials(array $data): array {
    $url = rtrim((string)(WC_STORE_URL !== '' ? ($data['wc_store_url'] ?: WC_STORE_URL) : $data['wc_store_url']), '/');
    $ck = trim((string)(WC_CONSUMER_KEY !== '' ? WC_CONSUMER_KEY : ($data['wc_consumer_key'] ?? '')));
    $cs = trim((string)(WC_CONSUMER_SECRET !== '' ? WC_CONSUMER_SECRET : ($data['wc_consumer_secret'] ?? '')));
    return [$url, $ck, $cs];
}

function wc_configured(array $data): bool {
    [$url, $ck, $cs] = wc_credentials($data);
    return $url !== '' && $ck !== '' && $cs !== '';
}

function log_panel_error(array &$data, string $category, string $title, string $reason, string $fixStep, array $meta = []): void {
    $allowed = ['payment', 'shipping', 'ux'];
    $cat = in_array($category, $allowed, true) ? $category : 'ux';
    if (!isset($data['error_logs']) || !is_array($data['error_logs'])) {
        $data['error_logs'] = [];
    }
    $entry = [
        'id' => bin2hex(random_bytes(6)),
        'category' => $cat,
        'title' => substr(trim($title), 0, 140),
        'reason' => substr(trim($reason), 0, 400),
        'fix_step' => substr(trim($fixStep), 0, 400),
        'order_number' => substr(trim((string)($meta['order_number'] ?? '')), 0, 40),
        'page' => substr(trim((string)($meta['page'] ?? '')), 0, 140),
        'created_at' => gmdate('c'),
        'resolved' => false,
    ];
    array_unshift($data['error_logs'], $entry);
    if (count($data['error_logs']) > 150) {
        $data['error_logs'] = array_slice($data['error_logs'], 0, 150);
    }
}

function paymennt_request(array $cfg, string $method, string $path, ?array $body = null): array {
    $apiKey = trim((string)($cfg['api_key'] ?? ''));
    $apiSecret = trim((string)($cfg['api_secret'] ?? ''));
    $mode = (($cfg['mode'] ?? 'test') === 'live') ? 'live' : 'test';
    if ($apiKey === '' || $apiSecret === '') {
        return ['ok' => false, 'status' => 424, 'error' => 'Paymennt API Key / Secret are missing.'];
    }
    $base = ($mode === 'live') ? 'https://api.paymennt.com/mer/v2.0/' : 'https://api.test.paymennt.com/mer/v2.0/';
    $url = $base . ltrim($path, '/');
    $ch = curl_init($url);
    $headers = [
        'Accept: application/json',
        'X-Paymennt-Api-Key: ' . $apiKey,
        'X-Paymennt-Api-Secret: ' . $apiSecret,
    ];
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    if ($body !== null) {
        $headers[] = 'Content-Type: application/json';
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($raw === false) {
        return ['ok' => false, 'status' => 502, 'error' => 'Paymennt connection failed: ' . $err];
    }
    $decoded = json_decode($raw, true);
    $ok = ($status >= 200 && $status < 300) && (!is_array($decoded) || !isset($decoded['success']) || $decoded['success'] !== false);
    $msg = is_array($decoded) ? (string)($decoded['message'] ?? $decoded['error'] ?? '') : '';
    return ['ok' => $ok, 'status' => $status, 'data' => $decoded, 'error' => $ok ? null : ($msg ?: ('HTTP ' . $status))];
}

function wc_request(array $data, string $method, string $endpoint, ?array $body = null, array $query = []): array {
    [$baseUrl, $ck, $cs] = wc_credentials($data);
    if ($baseUrl === '' || $ck === '' || $cs === '') {
        return ['ok' => false, 'status' => 424, 'error' => 'WooCommerce API keys are not configured yet.'];
    }

    $url = $baseUrl . '/wp-json/wc/v3/' . ltrim($endpoint, '/');
    if (!empty($query)) {
        $url .= '?' . http_build_query($query);
    }

    $ch = curl_init($url);
    $headers = ['Accept: application/json'];
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
    curl_setopt($ch, CURLOPT_USERPWD, $ck . ':' . $cs);
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_TIMEOUT, 25);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

    $responseHeaders = [];
    curl_setopt($ch, CURLOPT_HEADERFUNCTION, static function ($curl, $header) use (&$responseHeaders) {
        $len = strlen($header);
        $parts = explode(':', $header, 2);
        if (count($parts) === 2) {
            $responseHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
        }
        return $len;
    });

    if ($body !== null) {
        $encoded = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encoded);
        $headers[] = 'Content-Type: application/json';
    }

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $err = curl_error($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno !== 0) {
        error_log('Al Bariq WC connection error: errno=' . $errno);
        return ['ok' => false, 'status' => 502, 'error' => 'Upstream connection error. Please try again.'];
    }

    $decoded = is_string($raw) ? json_decode($raw, true) : null;
    if ($status >= 400) {
        $msg = is_array($decoded) && !empty($decoded['message'])
            ? (string)$decoded['message']
            : ('WooCommerce API returned HTTP ' . $status);
        return ['ok' => false, 'status' => $status, 'error' => $msg];
    }

    return [
        'ok' => true,
        'status' => $status,
        'data' => $decoded,
        'total' => isset($responseHeaders['x-wp-total']) ? (int)$responseHeaders['x-wp-total'] : null,
        'total_pages' => isset($responseHeaders['x-wp-totalpages']) ? (int)$responseHeaders['x-wp-totalpages'] : null,
    ];
}

// -----------------------------------------------------------------------------
// Routing
// -----------------------------------------------------------------------------

$action = (string)($_GET['action'] ?? '');
$method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$data = load_panel_data();

switch ($action) {
    case 'me': {
        $needsSetup = empty($data['admin_pass_hash']);
        $authenticated = !$needsSetup && !empty($_SESSION['albariq_admin_auth']);
        json_response([
            'ok' => true,
            'authenticated' => $authenticated,
            'needs_setup' => $needsSetup,
            'username' => $authenticated ? (string)$data['admin_user'] : null,
            'wc_configured' => wc_configured($data),
            'store_url' => wc_credentials($data)[0],
            'currency' => STORE_CURRENCY,
            'csrf' => ensure_csrf(),
        ]);
    }

    case 'setup': {
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        if (!empty($data['admin_pass_hash'])) {
            json_response(['ok' => false, 'error' => 'Already initialized.'], 400);
        }
        require_csrf();
        $body = read_json_body();
        $user = trim((string)($body['username'] ?? DEFAULT_ADMIN_USER));
        $pass = (string)($body['password'] ?? '');
        if ($user === '' || strlen($pass) < 6) {
            json_response(['ok' => false, 'error' => 'Username is required and password must be at least 6 characters.'], 400);
        }
        $data['admin_user'] = $user;
        $data['admin_pass_hash'] = password_hash($pass, PASSWORD_DEFAULT);
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save panel data file. Check folder write permissions.'], 500);
        }
        session_regenerate_id(true);
        $_SESSION['albariq_admin_auth'] = true;
        json_response([
            'ok' => true,
            'username' => $user,
            'csrf' => ensure_csrf(),
        ]);
    }

    case 'login': {
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        if (empty($data['admin_pass_hash'])) {
            json_response(['ok' => false, 'error' => 'Panel not initialized yet.'], 400);
        }
        if (is_rate_limited($data)) {
            json_response(['ok' => false, 'error' => 'Too many failed attempts. Please wait 5 minutes.'], 429);
        }
        $body = read_json_body();
        $user = trim((string)($body['username'] ?? ''));
        $pass = (string)($body['password'] ?? '');
        if (!hash_equals((string)$data['admin_user'], $user) || !password_verify($pass, (string)$data['admin_pass_hash'])) {
            record_failed_attempt($data);
            json_response(['ok' => false, 'error' => 'Invalid username or password.'], 401);
        }
        clear_failed_attempts($data);
        session_regenerate_id(true);
        $_SESSION['albariq_admin_auth'] = true;
        json_response([
            'ok' => true,
            'username' => (string)$data['admin_user'],
            'wc_configured' => wc_configured($data),
            'csrf' => ensure_csrf(),
        ]);
    }

    case 'logout': {
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', $params['secure'], $params['httponly']);
        }
        session_destroy();
        json_response(['ok' => true]);
    }

    case 'change_password': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        if (is_rate_limited($data)) {
            json_response(['ok' => false, 'error' => 'Too many attempts. Please wait 5 minutes.'], 429);
        }
        $body = read_json_body();
        $current = (string)($body['current_password'] ?? '');
        $newPass = (string)($body['new_password'] ?? '');
        if (!password_verify($current, (string)$data['admin_pass_hash'])) {
            record_failed_attempt($data);
            json_response(['ok' => false, 'error' => 'Current password is incorrect.'], 400);
        }
        if (strlen($newPass) < 6) {
            json_response(['ok' => false, 'error' => 'New password must be at least 6 characters.'], 400);
        }
        clear_failed_attempts($data);
        $data['admin_pass_hash'] = password_hash($newPass, PASSWORD_DEFAULT);
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save new password.'], 500);
        }
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
        json_response(['ok' => true, 'csrf' => $_SESSION['csrf_token']]);
    }

    case 'save_wc_settings': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $storeUrl = rtrim(trim((string)($body['store_url'] ?? 'https://albariq.ae')), '/');
        $ck = trim((string)($body['consumer_key'] ?? ''));
        $cs = trim((string)($body['consumer_secret'] ?? ''));
        if ($storeUrl === '' || $ck === '' || $cs === '') {
            json_response(['ok' => false, 'error' => 'Store URL, Consumer Key, and Consumer Secret are all required.'], 400);
        }
        if (!is_safe_public_https_url($storeUrl)) {
            json_response(['ok' => false, 'error' => 'Store URL must be a valid public https:// address.'], 400);
        }
        $data['wc_store_url'] = $storeUrl;
        $data['wc_consumer_key'] = $ck;
        $data['wc_consumer_secret'] = $cs;
        // Verify connection immediately
        $test = wc_request($data, 'GET', 'products', null, ['per_page' => 1]);
        if (!$test['ok']) {
            json_response(['ok' => false, 'error' => 'Could not connect: ' . $test['error']], 400);
        }
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Connected, but failed to save data.json.'], 500);
        }
        json_response(['ok' => true, 'total_products' => $test['total'] ?? 0]);
    }

    case 'dashboard': {
        require_auth();
        if (!wc_configured($data)) {
            json_response(['ok' => true, 'wc_configured' => false]);
        }
        $cached = panel_cache_get('dashboard', 45);
        if ($cached !== null) {
            json_response($cached);
        }
        $productsRes = wc_request($data, 'GET', 'products', null, ['per_page' => 100, 'status' => 'any']);
        $ordersRes = wc_request($data, 'GET', 'orders', null, ['per_page' => 15, 'orderby' => 'date', 'order' => 'desc']);
        if (!$productsRes['ok']) {
            json_response(['ok' => false, 'error' => $productsRes['error']], $productsRes['status']);
        }
        $products = is_array($productsRes['data']) ? $productsRes['data'] : [];
        $orders = ($ordersRes['ok'] && is_array($ordersRes['data'])) ? $ordersRes['data'] : [];

        $lowStock = [];
        $outOfStock = 0;
        $inStock = 0;
        foreach ($products as $p) {
            $status = (string)($p['stock_status'] ?? 'instock');
            $qty = isset($p['stock_quantity']) && $p['stock_quantity'] !== null ? (int)$p['stock_quantity'] : null;
            if ($status === 'outofstock') {
                $outOfStock++;
                $lowStock[] = [
                    'id' => $p['id'],
                    'name' => $p['name'],
                    'stock_status' => $status,
                    'stock_quantity' => $qty,
                    'price' => $p['price'] ?? '',
                ];
            } else {
                $inStock++;
                if ($qty !== null && $qty <= LOW_STOCK_THRESHOLD) {
                    $lowStock[] = [
                        'id' => $p['id'],
                        'name' => $p['name'],
                        'stock_status' => $status,
                        'stock_quantity' => $qty,
                        'price' => $p['price'] ?? '',
                    ];
                }
            }
        }

        $salesTotal = 0.0;
        $processingCount = 0;
        foreach ($orders as $o) {
            $st = (string)($o['status'] ?? '');
            if (in_array($st, ['processing', 'completed', 'on-hold'], true)) {
                $salesTotal += (float)($o['total'] ?? 0);
            }
            if ($st === 'processing') {
                $processingCount++;
            }
        }

        $dashPayload = [
            'ok' => true,
            'wc_configured' => true,
            'currency' => STORE_CURRENCY,
            'stats' => [
                'total_products' => (int)($productsRes['total'] ?? count($products)),
                'in_stock' => $inStock,
                'out_of_stock' => $outOfStock,
                'low_stock_count' => count($lowStock),
                'recent_orders_count' => count($orders),
                'processing_orders' => $processingCount,
                'recent_sales_total' => round($salesTotal, 2),
            ],
            'low_stock' => array_slice($lowStock, 0, 10),
            'recent_orders' => array_slice($orders, 0, 8),
            'products_snapshot' => $products,
        ];
        panel_cache_set('dashboard', $dashPayload);
        json_response($dashPayload);
    }

    case 'categories': {
        require_auth();
        if (!wc_configured($data)) {
            json_response(['ok' => true, 'wc_configured' => false, 'categories' => []]);
        }
        $cachedCats = panel_cache_get('categories', 90);
        if ($cachedCats !== null) {
            json_response($cachedCats);
        }
        $res = wc_request($data, 'GET', 'products/categories', null, ['per_page' => 100, 'hide_empty' => false]);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        $cats = array_map(static function ($c) {
            if (is_array($c) && isset($c['name'])) {
                $c['name'] = html_entity_decode((string)$c['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
            return $c;
        }, is_array($res['data'] ?? null) ? $res['data'] : []);
        $catPayload = ['ok' => true, 'categories' => $cats];
        panel_cache_set('categories', $catPayload);
        json_response($catPayload);
    }

    case 'products': {
        require_auth();
        if (!wc_configured($data)) {
            json_response(['ok' => true, 'wc_configured' => false, 'products' => [], 'total' => 0, 'total_pages' => 0]);
        }
        $query = [
            'page' => max(1, (int)($_GET['page'] ?? 1)),
            'per_page' => min(100, max(1, (int)($_GET['per_page'] ?? 50))),
            'status' => 'any',
        ];
        if (!empty($_GET['search'])) {
            $query['search'] = trim((string)$_GET['search']);
        }
        if (!empty($_GET['category'])) {
            $query['category'] = trim((string)$_GET['category']);
        }
        if (!empty($_GET['stock_status']) && in_array($_GET['stock_status'], ['instock', 'outofstock', 'onbackorder'], true)) {
            $query['stock_status'] = $_GET['stock_status'];
        }
        $cacheKey = 'products_' . md5(json_encode($query));
        if (empty($query['search'])) {
            $cachedProds = panel_cache_get($cacheKey, 45);
            if ($cachedProds !== null) {
                json_response($cachedProds);
            }
        }
        $res = wc_request($data, 'GET', 'products', null, $query);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        $prodPayload = [
            'ok' => true,
            'wc_configured' => true,
            'products' => $res['data'] ?? [],
            'total' => $res['total'] ?? count($res['data'] ?? []),
            'total_pages' => $res['total_pages'] ?? 1,
        ];
        if (empty($query['search'])) {
            panel_cache_set($cacheKey, $prodPayload);
        }
        json_response($prodPayload);
    }

    case 'update_product': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (int)($body['id'] ?? 0);
        if ($id <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid product ID.'], 400);
        }
        $allowed = [];
        foreach (['name', 'regular_price', 'sale_price', 'sku', 'weight', 'description', 'short_description', 'stock_status', 'status'] as $field) {
            if (array_key_exists($field, $body)) {
                $allowed[$field] = (string)$body[$field];
            }
        }
        if (array_key_exists('manage_stock', $body)) {
            $allowed['manage_stock'] = (bool)$body['manage_stock'];
        }
        if (array_key_exists('stock_quantity', $body)) {
            $allowed['stock_quantity'] = ($body['stock_quantity'] === '' || $body['stock_quantity'] === null)
                ? null
                : max(0, (int)$body['stock_quantity']);
        }
        if (array_key_exists('categories', $body) && is_array($body['categories'])) {
            $allowed['categories'] = array_map(static fn($cid) => ['id' => (int)$cid], $body['categories']);
        }
        $meta = [];
        foreach (['name_ar' => '_albariq_name_ar', 'name_en' => '_albariq_name_en', 'desc_ar' => '_albariq_desc_ar', 'desc_en' => '_albariq_desc_en', 'notes_en' => '_albariq_notes_en', 'notes_ar' => '_albariq_notes_ar'] as $inKey => $metaKey) {
            if (array_key_exists($inKey, $body)) {
                $meta[] = ['key' => $metaKey, 'value' => (string)$body[$inKey]];
            }
        }
        if (!empty($meta)) {
            $allowed['meta_data'] = $meta;
        }
        if (!empty($body['image_url'])) {
            $imgUrl = trim((string)$body['image_url']);
            if (!preg_match('#^https://#i', $imgUrl)) {
                json_response(['ok' => false, 'error' => 'Image URL must start with https://'], 400);
            }
            $allowed['images'] = [['src' => $imgUrl]];
        }
        $res = wc_request($data, 'PUT', 'products/' . $id, $allowed);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        panel_cache_flush();
        json_response(['ok' => true, 'product' => $res['data']]);
    }

    case 'create_product': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $nameEn = trim((string)($body['name_en'] ?? ''));
        $nameAr = trim((string)($body['name_ar'] ?? ''));
        $name = trim((string)($body['name'] ?? ($nameEn !== '' ? $nameEn : $nameAr)));
        if ($name === '') {
            json_response(['ok' => false, 'error' => 'Product name is required.'], 400);
        }
        $payload = [
            'name' => $name,
            'type' => 'simple',
            'status' => in_array(($body['status'] ?? 'publish'), ['publish', 'draft'], true) ? $body['status'] : 'publish',
            'regular_price' => (string)($body['regular_price'] ?? ''),
            'sale_price' => (string)($body['sale_price'] ?? ''),
            'sku' => (string)($body['sku'] ?? ''),
            'weight' => (string)($body['weight'] ?? ''),
            'description' => (string)($body['description'] ?? ($body['desc_en'] ?? $body['desc_ar'] ?? '')),
            'short_description' => (string)($body['short_description'] ?? ''),
            'stock_status' => in_array(($body['stock_status'] ?? 'instock'), ['instock', 'outofstock', 'onbackorder'], true) ? $body['stock_status'] : 'instock',
        ];
        if (!empty($body['manage_stock'])) {
            $payload['manage_stock'] = true;
            $payload['stock_quantity'] = max(0, (int)($body['stock_quantity'] ?? 0));
        }
        if (!empty($body['categories']) && is_array($body['categories'])) {
            $payload['categories'] = array_map(static fn($cid) => ['id' => (int)$cid], $body['categories']);
        }
        if (!empty($body['image_url'])) {
            $imgUrl = trim((string)$body['image_url']);
            if (!preg_match('#^https://#i', $imgUrl)) {
                json_response(['ok' => false, 'error' => 'Image URL must start with https://'], 400);
            }
            $payload['images'] = [['src' => $imgUrl]];
        }
        $meta = [];
        foreach (['name_ar' => '_albariq_name_ar', 'name_en' => '_albariq_name_en', 'desc_ar' => '_albariq_desc_ar', 'desc_en' => '_albariq_desc_en', 'notes_en' => '_albariq_notes_en', 'notes_ar' => '_albariq_notes_ar'] as $inKey => $metaKey) {
            if (!empty($body[$inKey])) {
                $meta[] = ['key' => $metaKey, 'value' => (string)$body[$inKey]];
            }
        }
        if (!empty($meta)) {
            $payload['meta_data'] = $meta;
        }
        $res = wc_request($data, 'POST', 'products', $payload);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        panel_cache_flush();
        json_response(['ok' => true, 'product' => $res['data']]);
    }

    case 'delete_product': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (int)($body['id'] ?? 0);
        if ($id <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid product ID.'], 400);
        }
        $res = wc_request($data, 'DELETE', 'products/' . $id, null, ['force' => 'true']);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        panel_cache_flush();
        json_response(['ok' => true, 'deleted_id' => $id]);
    }

    case 'orders': {
        require_auth();
        if (!wc_configured($data)) {
            json_response(['ok' => true, 'wc_configured' => false, 'orders' => []]);
        }
        $query = [
            'page' => max(1, (int)($_GET['page'] ?? 1)),
            'per_page' => min(100, max(1, (int)($_GET['per_page'] ?? 30))),
            'orderby' => 'date',
            'order' => 'desc',
        ];
        if (!empty($_GET['status']) && $_GET['status'] !== 'any') {
            $query['status'] = trim((string)$_GET['status']);
        }
        $ordKey = 'orders_' . md5(json_encode($query));
        $cachedOrd = panel_cache_get($ordKey, 30);
        if ($cachedOrd !== null) {
            json_response($cachedOrd);
        }
        $res = wc_request($data, 'GET', 'orders', null, $query);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        $ordPayload = [
            'ok' => true,
            'wc_configured' => true,
            'orders' => $res['data'] ?? [],
            'total' => $res['total'] ?? count($res['data'] ?? []),
        ];
        panel_cache_set($ordKey, $ordPayload);
        json_response($ordPayload);
    }

    case 'update_order_status': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (int)($body['id'] ?? 0);
        $status = trim((string)($body['status'] ?? ''));
        $allowedStatuses = ['pending', 'processing', 'on-hold', 'completed', 'cancelled', 'refunded'];
        if ($id <= 0 || !in_array($status, $allowedStatuses, true)) {
            json_response(['ok' => false, 'error' => 'Invalid order ID or status.'], 400);
        }
        $res = wc_request($data, 'PUT', 'orders/' . $id, ['status' => $status]);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        json_response(['ok' => true, 'order' => $res['data']]);
    }

    case 'integrations': {
        require_auth();
        $defaults = [
            'paymennt' => [
                'connected' => true,
                'status_key' => 'pendingKeys',
                'mode' => 'test',
                'api_key' => '',
                'api_secret' => '',
                'webhook_secret' => '',
            ],
            'quiqup' => [
                'connected' => true,
                'status_key' => 'connected',
                'mode' => 'live',
                'pickup_address' => 'Al Yousufi Bldg - Shop No. 9 Corniche St - Al Majaz 2 - Sharjah',
                'pickup_phone' => '+971552176976',
                'api_key' => '',
                'api_secret' => '',
                'next_day_rate' => '20',
                'same_day_rate' => '35',
            ],
            'whatsapp' => [
                'connected' => true,
                'status_key' => 'connected',
                'mode' => 'live',
                'phone' => '+971552176976',
                'template' => "مرحباً {customer} 🌟\nتم تأكيد طلبك من *Al Bariq Oud & Bokhour*\nرقم الطلب: #{order}\nالرقم المرجعي: {ref}\nرقم التتبع: {tracking}\nالإجمالي: {total}",
            ],
        ];
        $saved = is_array($data['integrations'] ?? null) ? $data['integrations'] : [];
        $merged = [];
        foreach ($defaults as $k => $def) {
            $row = array_merge($def, is_array($saved[$k] ?? null) ? $saved[$k] : []);
            // Mask secrets when returning to browser
            $row['has_api_key'] = !empty($row['api_key']);
            $row['has_api_secret'] = !empty($row['api_secret']);
            $row['has_webhook_secret'] = !empty($row['webhook_secret']);
            if (!empty($row['api_key'])) {
                $row['api_key_masked'] = substr((string)$row['api_key'], 0, 4) . '••••' . substr((string)$row['api_key'], -4);
            } else {
                $row['api_key_masked'] = '';
            }
            unset($row['api_key'], $row['api_secret'], $row['webhook_secret']);
            $merged[$k] = $row;
        }
        json_response(['ok' => true, 'integrations' => $merged]);
    }

    case 'save_integration_config': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (string)($body['id'] ?? '');
        if (!in_array($id, ['paymennt', 'quiqup', 'whatsapp'], true)) {
            json_response(['ok' => false, 'error' => 'Invalid integration ID.'], 400);
        }
        if (!isset($data['integrations']) || !is_array($data['integrations'])) {
            $data['integrations'] = [];
        }
        $prev = is_array($data['integrations'][$id] ?? null) ? $data['integrations'][$id] : [];
        $next = $prev;
        $next['mode'] = in_array(($body['mode'] ?? ($prev['mode'] ?? 'test')), ['test', 'live'], true)
            ? ($body['mode'] ?? ($prev['mode'] ?? 'test'))
            : 'test';
        if (array_key_exists('connected', $body)) {
            $next['connected'] = (bool)$body['connected'];
        } else {
            $next['connected'] = $prev['connected'] ?? true;
        }
        // Only overwrite secrets if non-empty new value provided
        foreach (['api_key', 'api_secret', 'webhook_secret'] as $secretField) {
            if (isset($body[$secretField]) && trim((string)$body[$secretField]) !== '') {
                $next[$secretField] = trim((string)$body[$secretField]);
            }
        }
        foreach (['pickup_address', 'pickup_phone', 'next_day_rate', 'same_day_rate', 'phone', 'template'] as $plainField) {
            if (array_key_exists($plainField, $body)) {
                $next[$plainField] = trim((string)$body[$plainField]);
            }
        }
        if ($id === 'paymennt') {
            $next['status_key'] = (!empty($next['api_key']) && !empty($next['api_secret'])) ? 'connected' : 'pendingKeys';
        } else {
            $next['status_key'] = 'connected';
        }
        $next['updated_at'] = gmdate('c');
        $data['integrations'][$id] = $next;
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save integration settings.'], 500);
        }
        json_response(['ok' => true, 'id' => $id, 'mode' => $next['mode'], 'status_key' => $next['status_key']]);
    }

    case 'toggle_integration': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (string)($body['id'] ?? '');
        $allowedIds = ['paymennt', 'quiqup', 'whatsapp'];
        if (!in_array($id, $allowedIds, true)) {
            json_response(['ok' => false, 'error' => 'Invalid integration ID.'], 400);
        }
        $connected = (bool)($body['connected'] ?? false);
        if (!isset($data['integrations']) || !is_array($data['integrations'])) {
            $data['integrations'] = [];
        }
        $prev = is_array($data['integrations'][$id] ?? null) ? $data['integrations'][$id] : [];
        $defaultStatus = ($id === 'paymennt') ? 'pendingKeys' : 'connected';
        $data['integrations'][$id] = array_merge($prev, [
            'connected' => $connected,
            'status_key' => $prev['status_key'] ?? $defaultStatus,
            'updated_at' => gmdate('c'),
        ]);
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save integration state.'], 500);
        }
        json_response(['ok' => true, 'id' => $id, 'integration' => $data['integrations'][$id]]);
    }

    case 'order_meta': {
        require_auth();
        $printed = is_array($data['printed_orders'] ?? null) ? $data['printed_orders'] : [];
        $tracking = is_array($data['order_tracking'] ?? null) ? $data['order_tracking'] : [];
        json_response(['ok' => true, 'printed_orders' => $printed, 'order_tracking' => $tracking]);
    }

    case 'mark_order_printed': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (string)(int)($body['id'] ?? 0);
        if ((int)$id <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid order ID.'], 400);
        }
        if (!isset($data['printed_orders']) || !is_array($data['printed_orders'])) {
            $data['printed_orders'] = [];
        }
        $data['printed_orders'][$id] = gmdate('c');
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save print status.'], 500);
        }
        json_response(['ok' => true, 'id' => $id, 'printed_at' => $data['printed_orders'][$id]]);
    }

    case 'save_order_tracking': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (string)(int)($body['id'] ?? 0);
        if ((int)$id <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid order ID.'], 400);
        }
        if (!isset($data['order_tracking']) || !is_array($data['order_tracking'])) {
            $data['order_tracking'] = [];
        }
        $data['order_tracking'][$id] = [
            'ref' => trim((string)($body['ref'] ?? '')),
            'tracking' => trim((string)($body['tracking'] ?? '')),
            'updated_at' => gmdate('c'),
        ];
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save tracking info.'], 500);
        }
        json_response(['ok' => true, 'id' => $id, 'info' => $data['order_tracking'][$id]]);
    }

    case 'create_category': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $name = trim((string)($body['name'] ?? ''));
        if ($name === '') {
            json_response(['ok' => false, 'error' => 'Category name is required.'], 400);
        }
        $existingRes = wc_request($data, 'GET', 'products/categories', null, ['per_page' => 100, 'hide_empty' => false]);
        if ($existingRes['ok'] && is_array($existingRes['data'])) {
            foreach ($existingRes['data'] as $cat) {
                if (strcasecmp(trim((string)($cat['name'] ?? '')), $name) === 0) {
                    json_response(['ok' => true, 'category' => $cat, 'existed' => true]);
                }
            }
        }
        $res = wc_request($data, 'POST', 'products/categories', ['name' => $name]);
        if (!$res['ok']) {
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }
        json_response(['ok' => true, 'category' => $res['data'], 'existed' => false]);
    }

    case 'import_catalog': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        set_time_limit(180);

        $categoriesDef = [
            'signature' => 'Signature Collection',
            'women'     => 'Women',
            'men'       => 'Men',
            'unisex'    => 'Unisex',
            'air'       => 'Air Fresheners',
            'sprays'    => 'All-Over Sprays',
            'mokhamrya' => 'Mokhamrya',
            'oud'       => 'Oud & Incense',
            'lotion'    => 'Body Lotion',
        ];

        $productsDef = [
            [1, 'Rosa', 'signature', 'EDP', 20],
            [2, 'Dehn Al Oud', 'signature', '12 ml', 15],
            [3, 'Royal Bokhour', 'signature', '50 g', 25],
            [4, 'Cambodian Oud', 'signature', '50 g', 12],
            [5, 'Royal Patchouli', 'women', '', 20],
            [6, 'Freedom', 'women', '', 20],
            [7, 'Peony', 'women', '', 20],
            [8, 'Iris', 'women', '', 20],
            [9, 'Crystal', 'women', '', 20],
            [10, 'Yakut', 'women', '', 20],
            [11, 'Pure', 'women', '', 20],
            [12, 'Velvet', 'women', '', 20],
            [13, 'Bloom', 'women', '', 20],
            [14, 'White', 'women', '', 20],
            [15, 'Glow', 'women', '', 20],
            [16, 'Vanora', 'women', '', 20],
            [17, 'Sky', 'men', '', 20],
            [18, 'Vano', 'men', '', 20],
            [19, 'Blue Night', 'men', '', 20],
            [20, 'Aman', 'men', '', 20],
            [21, 'Royal Amber', 'men', '', 20],
            [22, 'Aseel', 'men', '', 20],
            [23, 'Zafran', 'men', '', 20],
            [24, 'Terra', 'men', '', 20],
            [25, 'Red Wood', 'men', '', 20],
            [26, 'Wave', 'men', '', 20],
            [27, 'Ocean', 'men', '', 20],
            [28, 'Ember', 'men', '', 20],
            [29, 'River', 'unisex', '', 20],
            [30, 'Elegante', 'unisex', '', 20],
            [31, 'Oud Mood', 'unisex', '', 20],
            [32, 'Ofuq', 'unisex', '', 20],
            [33, 'Bidayah', 'unisex', '', 20],
            [34, 'Amber', 'unisex', '', 20],
            [35, 'Pure Vanilla', 'unisex', '', 20],
            [36, 'Aura', 'unisex', '', 20],
            [37, 'Voira', 'unisex', '', 20],
            [38, 'Vanilya', 'unisex', '', 20],
            [39, 'Royal Oud', 'unisex', '', 20],
            [40, 'Orman', 'unisex', '', 20],
            [41, 'Bella', 'unisex', '', 20],
            [42, 'Signature', 'unisex', '', 20],
            [43, 'Bukhoor Air Freshener', 'air', '', 25],
            [44, 'Fresh Vanilla Air Freshener', 'air', '', 25],
            [45, 'Crest Air Freshener', 'air', '', 25],
            [46, 'Lime Air Freshener', 'air', '', 25],
            [47, 'Vanora All-Over Spray', 'sprays', '', 20],
            [48, 'Dukhoon All-Over Spray', 'sprays', '', 20],
            [49, 'Sweet All-Over Spray', 'sprays', '', 20],
            [50, 'Vanilya All-Over Spray', 'sprays', '', 20],
            [51, 'Glow All-Over Spray', 'sprays', '', 20],
            [52, 'Vanilya Mokhamrya', 'mokhamrya', '', 20],
            [53, 'Coco Mokhamrya', 'mokhamrya', '', 20],
            [54, 'Glow Mokhamrya', 'mokhamrya', '', 20],
            [55, 'Majlis Oud', 'oud', '', 15],
            [56, 'Royal Oud Incense', 'oud', '', 15],
            [57, 'Ember Oud', 'oud', '', 15],
            [58, 'Amber Oud', 'oud', '', 15],
            [59, 'Vanilla Body Lotion', 'lotion', '', 20],
            [60, 'Coconut Body Lotion', 'lotion', '', 20],
        ];

        // 1. Ensure categories exist
        $existingCatsRes = wc_request($data, 'GET', 'products/categories', null, ['per_page' => 100, 'hide_empty' => false]);
        $catMap = [];
        if ($existingCatsRes['ok'] && is_array($existingCatsRes['data'])) {
            foreach ($existingCatsRes['data'] as $cat) {
                $catMap[strtolower(trim((string)($cat['name'] ?? '')))] = (int)$cat['id'];
            }
        }
        $catIds = [];
        $catsCreated = 0;
        foreach ($categoriesDef as $slug => $label) {
            $key = strtolower($label);
            if (isset($catMap[$key])) {
                $catIds[$slug] = $catMap[$key];
            } else {
                $cr = wc_request($data, 'POST', 'products/categories', ['name' => $label]);
                if ($cr['ok'] && isset($cr['data']['id'])) {
                    $catIds[$slug] = (int)$cr['data']['id'];
                    $catsCreated++;
                }
            }
        }

        // 2. Fetch existing SKUs so we never duplicate products
        $existingProdRes = wc_request($data, 'GET', 'products', null, ['per_page' => 100, 'status' => 'any']);
        $existingSkus = [];
        if ($existingProdRes['ok'] && is_array($existingProdRes['data'])) {
            foreach ($existingProdRes['data'] as $ep) {
                $s = trim((string)($ep['sku'] ?? ''));
                if ($s !== '') $existingSkus[$s] = true;
            }
        }

        // 3. Batch create missing products (WooCommerce supports up to 100 per batch)
        $toCreate = [];
        $skipped = 0;
        foreach ($productsDef as $row) {
            [$num, $name, $catSlug, $size, $qty] = $row;
            $sku = 'ABQ-' . str_pad((string)$num, 4, '0', STR_PAD_LEFT);
            if (isset($existingSkus[$sku])) {
                $skipped++;
                continue;
            }
            $item = [
                'name' => $size !== '' ? ($name . ' (' . $size . ')') : $name,
                'type' => 'simple',
                'status' => 'publish',
                'sku' => $sku,
                'regular_price' => '',
                'weight' => '0.5',
                'manage_stock' => true,
                'stock_quantity' => $qty,
                'stock_status' => 'instock',
            ];
            if (isset($catIds[$catSlug])) {
                $item['categories'] = [['id' => $catIds[$catSlug]]];
            }
            $toCreate[] = $item;
        }

        $created = 0;
        $errors = [];
        if (!empty($toCreate)) {
            $batchRes = wc_request($data, 'POST', 'products/batch', ['create' => $toCreate]);
            if (!$batchRes['ok']) {
                json_response(['ok' => false, 'error' => $batchRes['error'], 'cats_created' => $catsCreated], $batchRes['status']);
            }
            $createdList = $batchRes['data']['create'] ?? [];
            foreach ($createdList as $cl) {
                if (!empty($cl['id'])) $created++;
                elseif (!empty($cl['error'])) $errors[] = $cl['error'];
            }
        }

        json_response([
            'ok' => true,
            'cats_created' => $catsCreated,
            'products_created' => $created,
            'products_skipped' => $skipped,
            'errors' => array_slice($errors, 0, 5),
        ]);
    }

    case 'sync_catalog_media': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        set_time_limit(180);

        $asset = 'https://albariq.ae/images/';
        $skuMedia = [
            // Signature Collection
            'ABQ-0001' => [$asset . 's_pedestal.webp', 'Rose, peony, soft fruits, musk, woods', 'ورد، فاوانيا، فواكه ناعمة، مسك، أخشاب', 'روزا — ماء عطر'],
            'ABQ-0002' => [$asset . 'c_dehn.webp', 'Pure Dehn Al Oud Oil — 12 ml', 'دهن العود الصافي — ١٢ مل', 'دهن العود (12 مل)'],
            'ABQ-0003' => [$asset . 'c_bokhour.webp', 'Royal Bokhour — 50 g', 'بخور ملكي فاخر — ٥٠ غ', 'بخور ملكي (50 غ)'],
            'ABQ-0004' => [$asset . 'c_cambodian.webp', 'Cambodian Oud — 50 g', 'عود كمبودي أصلي — ٥٠ غ', 'عود كمبودي (50 غ)'],
            // Women (0005-0016)
            'ABQ-0005' => [$asset . 'b_women.webp', 'Orange, bergamot, grapefruit, rose, jasmine, patchouli, vetiver, vanilla, white musk', 'البرتقال، البرغموت، الجريب فروت، الورد، الياسمين، الباتشولي، الفيتيفر، الفانيلا، المسك الأبيض', 'رويال باتشولي'],
            'ABQ-0006' => [$asset . 'b_women.webp', 'Lavender, mandarin orange, blackcurrant, petitgrain, orange blossom, jasmine, vanilla, cedar, musk, ambergris', 'الخزامى، اليوسفي، الكشمش الأسود، البيتيغرين، زهر البرتقال، الياسمين، الفانيلا، خشب الأرز، المسك، عنبر رمادي', 'فريدوم'],
            'ABQ-0007' => [$asset . 'b_women.webp', 'Peony, citrus, rose, osmanthus, sandalwood, patchouli', 'الفاوانيا، الحمضيات، الورد، الأوسمانثوس، خشب الصندل، الباتشولي', 'بيوني'],
            'ABQ-0008' => [$asset . 'b_women.webp', 'Blackcurrant, pear, iris, jasmine, orange blossom, praline, vanilla, patchouli, tonka bean', 'الكشمش الأسود، الكمثرى، السوسن، الياسمين، زهر البرتقال، البرالين، الفانيلا، الباتشولي، حبوب التونكا', 'أيريس'],
            'ABQ-0009' => [$asset . 'b_women.webp', 'Fresh citrus, green notes, florals, woods, musk', 'الحمضيات، أزهار، أخشاب، المسك', 'كريستال'],
            'ABQ-0010' => [$asset . 'b_women.webp', 'Blackcurrant, pear, rose, freesia, vanilla, patchouli, ambroxan, woods', 'الكشمش الأسود، الكمثرى، الورد، الفريزيا، الفانيلا، الباتشولي، أمبروكسان، الأخشاب', 'ياقوت'],
            'ABQ-0011' => [$asset . 'b_women.webp', 'Lychee, pear, bergamot, pink pepper, Turkish rose, oud, incense, vanilla, amber, musk, woods', 'الليتشي، الكمثرى، البرغموت، الفلفل الوردي، الورد التركي، العود، البخور، الفانيلا، العنبر، المسك', 'بيور'],
            'ABQ-0012' => [$asset . 'b_women.webp', 'Bergamot, mandarin, peony, rose water, ylang-ylang, vanilla, tonka bean, musk', 'البرغموت، اليوسفي، الفاوانيا، ماء الورد، الإيلنغ، الفانيلا، حبوب التونكا، المسك', 'فيلفت'],
            'ABQ-0013' => [$asset . 'b_women.webp', 'Lychee, rhubarb, bergamot, nutmeg, Turkish rose, peony, musk, cashmeran, cedar, vetiver', 'الليتشي، البرغموت، جوزة الطيب، الورد التركي، الفاوانيا، المسك، خشب الأرز، الفيتيفر', 'بلوم'],
            'ABQ-0014' => [$asset . 'b_women.webp', 'Aldehydes, white peach, bergamot, mandarin, orange blossom, lily-of-the-valley, vetiver, musk, ambroxan, woods', 'الألدهيدات، الخوخ الأبيض، البرغموت، اليوسفي، زهر البرتقال، زنبق الوادي، الفيتيفر، المسك', 'وايت'],
            'ABQ-0015' => [$asset . 'b_women.webp', 'Sicilian orange, bergamot, lemon, fruits, white musk, Madagascar vanilla, amber', 'البرتقال الصقلي، البرغموت، الليمون، المسك الأبيض، فانيلا مدغشقر، العنبر', 'جلو'],
            'ABQ-0016' => [$asset . 'b_women.webp', 'Orange blossom, bergamot, tuberose, Indian jasmine, Madagascar vanilla, white musk, cedar', 'زهر البرتقال، البرغموت، مسك الروم، الياسمين الهندي، فانيلا مدغشقر، المسك الأبيض، خشب الأرز', 'فانورا'],
            // Men (0017-0028)
            'ABQ-0017' => [$asset . 'm_man.webp', 'Apple, ginger, bergamot, sage, juniper berries, geranium, amberwood, tonka bean, cedar, vetiver', 'التفاح، الزنجبيل، البرغموت، الميرمية، توت العرعر، إبرة الراعي، أخشاب عنبرية، حبوب التونكا، خشب الأرز، الفيتيفر', 'سكاي'],
            'ABQ-0018' => [$asset . 'm_man.webp', 'Orange blossom, bergamot, cinnamon, cardamom, vanilla, elemi, praline, ambroxan, guaiac wood, musk', 'زهر البرتقال، البرغموت، القرفة، الهيل، الفانيلا، البرالين، أمبروكسان، المسك', 'فانو'],
            'ABQ-0019' => [$asset . 'm_man.webp', 'Grapefruit, lemon, mint, pink pepper, ginger, jasmine, nutmeg, incense, cedar, sandalwood, patchouli', 'الجريب فروت، الليمون، النعناع، الفلفل الوردي، الزنجبيل، الياسمين، جوزة الطيب، البخور، خشب الصندل', 'بلو نايت'],
            'ABQ-0020' => [$asset . 'm_man.webp', 'Lavender, mint, vanilla, benzoin, honey, tobacco, tonka bean', 'الخزامى، النعناع، الفانيلا، البنزوين، العسل، التبغ، حبوب التونكا', 'أمان'],
            'ABQ-0021' => [$asset . 'm_man.webp', 'Orange blossom, nutmeg, pimento, orris, osmanthus, vanilla, ambrofix, benzoin, patchouli', 'زهر البرتقال، جوزة الطيب، جذور السوسن، الأوسمانثوس، الفانيلا، البنزوين، الباتشولي', 'رويال عنبر'],
            'ABQ-0022' => [$asset . 'm_man.webp', 'Cardamom, jasmine sambac, leather, patchouli, amber, moss', 'الهيل، الياسمين، الجلد، الباتشولي، العنبر، طحلب البلوط', 'أصيل'],
            'ABQ-0023' => [$asset . 'm_man.webp', 'Saffron, juniper berries, pomelo, leather, black violet, raspberry, vetiver', 'الزعفران، توت العرعر، البوميلو، الجلد، البنفسج الداكن، التوت، الفيتيفر', 'زعفران'],
            'ABQ-0024' => [$asset . 'm_man.webp', 'Orange, grapefruit, pepper, pelargonium, vetiver, cedar, patchouli, benzoin', 'البرتقال، الجريب فروت، الفلفل، الفيتيفر، خشب الأرز، الباتشولي، البنزوين', 'تيرا'],
            'ABQ-0025' => [$asset . 'm_man.webp', 'Bergamot, blackcurrant, apple, pineapple, birch, patchouli, jasmine, rose, musk, oakmoss, ambergris, vanilla', 'البرغموت، الكشمش الأسود، التفاح، الأناناس، البتولا، الباتشولي، الياسمين، الورد، المسك، الفانيلا', 'ريد وود'],
            'ABQ-0026' => [$asset . 'm_man.webp', 'Cinnamon, nutmeg, cardamom, grapefruit, lavender, licorice, sandalwood, amber, patchouli', 'القرفة، جوزة الطيب، الهيل، الجريب فروت، الخزامى، خشب الصندل، العنبر، الباتشولي', 'ويف'],
            'ABQ-0027' => [$asset . 'm_man.webp', 'Bergamot, marine notes, jasmine, rosemary, persimmon, patchouli, cedar, white musk', 'البرغموت، نغمات بحرية، الياسمين، إكليل الجبل، الكاكي، الباتشولي، خشب الأرز، المسك الأبيض', 'أوشن'],
            'ABQ-0028' => [$asset . 'm_man.webp', 'Pink pepper, juniper, violet, toffee, cinnamon, lavender, sage, vanilla, tonka bean, amber, suede', 'الفلفل الوردي، العرعر، البنفسج، القرفة، الخزامى، الميرمية، الفانيلا، حبوب التونكا، العنبر', 'إمبر'],
            // Unisex (0029-0042)
            'ABQ-0029' => [$asset . 'm_unisex.webp', 'Lemon, saffron, black pepper, sage, Turkish rose, patchouli, cedar', 'الليمون، الزعفران، الفلفل الأسود، الميرمية، الورد التركي، الباتشولي، خشب الأرز', 'ريفر'],
            'ABQ-0030' => [$asset . 'm_unisex.webp', 'Violet leaf, coriander, bergamot, rose, black pepper, lily-of-the-valley, patchouli, vanilla, ambergris', 'البرغموت، الورد، الفلفل الأسود، زنبق الوادي، الباتشولي، الفانيلا، عنبر رمادي', 'إليغانت'],
            'ABQ-0031' => [$asset . 'm_unisex.webp', 'Bulgarian rose, violet, strawberry, Turkish rose, oud, vanilla, amber, benzoin, caramel, cedar', 'الورد البلغاري، البنفسج، الفراولة، الورد التركي، العود، الفانيلا، العنبر، الكراميل، خشب الأرز', 'عود مود'],
            'ABQ-0032' => [$asset . 'm_unisex.webp', 'Citron, bergamot, orange, neroli, ginger, cinnamon, black tea, ambroxan, guaiac wood, olibanum', 'البرغموت، البرتقال، الزنجبيل، القرفة، أمبروكسان، الأخشاب', 'أفق'],
            'ABQ-0033' => [$asset . 'm_unisex.webp', 'Amber, woods, spices, florals, musk', 'العنبر، الأخشاب، التوابل، أزهار، المسك', 'بداية'],
            'ABQ-0034' => [$asset . 'm_unisex.webp', 'Labdanum, rose, saffron, patchouli, oud, sandalwood, cedar', 'الورد، الزعفران، الباتشولي، العود، خشب الصندل، خشب الأرز', 'عنبر'],
            'ABQ-0035' => [$asset . 'm_unisex.webp', 'Coconut powder, heliotrope, Madagascar vanilla, vanilla absolute, white musk, palo santo, lactones', 'بودرة جوز الهند، الهليوتروب، فانيلا مدغشقر، خلاصة الفانيلا، المسك الأبيض', 'بيور فانيلا'],
            'ABQ-0036' => [$asset . 'm_unisex.webp', 'Pineapple, grapefruit, bergamot, cedar, patchouli, jasmine, oakmoss, woody notes', 'الأناناس، الجريب فروت، البرغموت، خشب الأرز، الباتشولي، الياسمين، طحلب البلوط', 'أورا'],
            'ABQ-0037' => [$asset . 'm_unisex.webp', 'Mandarin orange, Sicilian orange, bergamot, ginger, ambergris', 'اليوسفي، البرتقال الصقلي، البرغموت، الزنجبيل، عنبر رمادي', 'فويرا'],
            'ABQ-0038' => [$asset . 'm_unisex.webp', 'Vanilla orchid, jasmine, brown sugar, tonka bean, amber, amberwood, musk, patchouli', 'الياسمين، حبوب التونكا، العنبر، أخشاب عنبرية، المسك، الباتشولي', 'فانيليا'],
            'ABQ-0039' => [$asset . 'm_unisex.webp', 'Saffron, nutmeg, lavender, oud, patchouli, musk', 'الزعفران، جوزة الطيب، الخزامى، العود، الباتشولي، المسك', 'رويال عود'],
            'ABQ-0040' => [$asset . 'm_unisex.webp', 'Rosewood, cardamom, Sichuan pepper, oud, sandalwood, vetiver, tonka bean, vanilla, amber', 'الهيل، العود، خشب الصندل، الفيتيفر، حبوب التونكا، الفانيلا، العنبر', 'أورمان'],
            'ABQ-0041' => [$asset . 'm_unisex.webp', 'Caramel, coumarin, honey, vanilla, white musk', 'الكراميل، الكومارين، العسل، الفانيلا، المسك الأبيض', 'بيلا'],
            'ABQ-0042' => [$asset . 'm_unisex.webp', 'Raspberry, rose, oud, benzoin, amberwood, incense, birch', 'التوت، الورد، العود، البنزوين، أخشاب عنبرية، البخور، البتولا', 'سيجنتشر'],
            // Air Fresheners (0043-0046)
            'ABQ-0043' => [$asset . 'o_air_bukhoor.webp', 'Bukhoor home air freshener', 'معطر جو برائحة البخور العربي', 'معطر جو بخور'],
            'ABQ-0044' => [$asset . 'o_air_fresh_vanilla.webp', 'Fresh Vanilla home air freshener', 'معطر جو برائحة الفانيلا المنعشة', 'معطر جو فانيلا'],
            'ABQ-0045' => [$asset . 'o_air_crest.webp', 'Crest home air freshener', 'معطر جو كريست المنعش', 'معطر جو كريست'],
            'ABQ-0046' => [$asset . 'o_air_lime.webp', 'Lime home air freshener', 'معطر جو برائحة الليمون المنعش', 'معطر جو لايم'],
            // Sprays (0047-0051)
            'ABQ-0047' => [$asset . 'm_spray.webp', 'Vanora all-over body & fabric spray', 'سبراي معطر للجسم والأقمشة — فانورا', 'سبراي فانورا'],
            'ABQ-0048' => [$asset . 'm_spray.webp', 'Dukhoon all-over body & fabric spray', 'سبراي معطر للجسم والأقمشة — دخون', 'سبراي دخون'],
            'ABQ-0049' => [$asset . 'm_spray.webp', 'Sweet all-over body & fabric spray', 'سبراي معطر للجسم والأقمشة — سويت', 'سبراي سويت'],
            'ABQ-0050' => [$asset . 'm_spray.webp', 'Vanilya all-over body & fabric spray', 'سبراي معطر للجسم والأقمشة — فانيليا', 'سبراي فانيليا'],
            'ABQ-0051' => [$asset . 'm_spray.webp', 'Glow all-over body & fabric spray', 'سبراي معطر للجسم والأقمشة — جلو', 'سبراي جلو'],
            // Mokhamrya (0052-0054)
            'ABQ-0052' => [$asset . 'm_drops.webp', 'Vanilya luxurious hair & body mokhamrya', 'مخمرية فاخرة للشعر والجسم — فانيليا', 'مخمرية فانيليا'],
            'ABQ-0053' => [$asset . 'm_drops.webp', 'Coco luxurious hair & body mokhamrya', 'مخمرية فاخرة للشعر والجسم — جوز الهند', 'مخمرية كوكو'],
            'ABQ-0054' => [$asset . 'm_drops.webp', 'Glow luxurious hair & body mokhamrya', 'مخمرية فاخرة للشعر والجسم — جلو', 'مخمرية جلو'],
            // Oud & Incense (0055-0058)
            'ABQ-0055' => [$asset . 'm_oud.webp', 'Majlis Oud incense blend', 'عود المجلس الفاخر للبخور', 'عود المجلس'],
            'ABQ-0056' => [$asset . 'm_oud.webp', 'Royal Oud incense blend', 'عود ملكي فاخر للبخور', 'عود ملكي'],
            'ABQ-0057' => [$asset . 'm_oud.webp', 'Ember Oud incense blend', 'عود إمبر الدافئ للبخور', 'عود إمبر'],
            'ABQ-0058' => [$asset . 'm_oud.webp', 'Amber Oud incense blend', 'عود العنبر الفاخر للبخور', 'عود العنبر'],
            // Body Lotion (0059-0060)
            'ABQ-0059' => [$asset . 's_pedestal.webp', 'Vanilla perfumed body lotion', 'لوشن معطر للجسم — فانيلا', 'لوشن فانيلا'],
            'ABQ-0060' => [$asset . 's_pedestal.webp', 'Coconut perfumed body lotion', 'لوشن معطر للجسم — جوز الهند', 'لوشن جوز الهند'],
        ];

        $prodRes = wc_request($data, 'GET', 'products', null, ['per_page' => 100, 'status' => 'any']);
        if (!$prodRes['ok'] || !is_array($prodRes['data'])) {
            json_response(['ok' => false, 'error' => $prodRes['error'] ?? 'Failed to load products'], 502);
        }

        $updates = [];
        foreach ($prodRes['data'] as $p) {
            $sku = trim((string)($p['sku'] ?? ''));
            if (!isset($skuMedia[$sku])) continue;
            [$img, $notesEn, $notesAr, $nameAr] = $skuMedia[$sku];
            $updates[] = [
                'id' => (int)$p['id'],
                'images' => [['src' => $img]],
                'description' => $notesAr . "\n\n" . $notesEn,
                'short_description' => $notesAr,
                'meta_data' => [
                    ['key' => '_albariq_name_ar', 'value' => $nameAr],
                    ['key' => '_albariq_name_en', 'value' => (string)($p['name'] ?? '')],
                    ['key' => '_albariq_notes_en', 'value' => $notesEn],
                    ['key' => '_albariq_notes_ar', 'value' => $notesAr],
                    ['key' => '_albariq_image_url', 'value' => $img],
                ],
            ];
        }

        $updated = 0;
        $errors = [];
        if (!empty($updates)) {
            $batchRes = wc_request($data, 'POST', 'products/batch', ['update' => $updates]);
            if (!$batchRes['ok']) {
                json_response(['ok' => false, 'error' => $batchRes['error']], $batchRes['status']);
            }
            foreach (($batchRes['data']['update'] ?? []) as $u) {
                if (!empty($u['id'])) $updated++;
                elseif (!empty($u['error'])) $errors[] = $u['error'];
            }
        }
        json_response(['ok' => true, 'updated' => $updated, 'errors' => array_slice($errors, 0, 5)]);
    }

    case 'upload_image': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        if (empty($_FILES['image']) || !is_uploaded_file($_FILES['image']['tmp_name'])) {
            json_response(['ok' => false, 'error' => 'No image file uploaded.'], 400);
        }
        $file = $_FILES['image'];
        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > 8 * 1024 * 1024) {
            json_response(['ok' => false, 'error' => 'Image must be between 1 byte and 8 MB.'], 400);
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($file['tmp_name']);
        $mimeMap = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];
        if (!isset($mimeMap[$mime]) || @getimagesize($file['tmp_name']) === false) {
            json_response(['ok' => false, 'error' => 'Only valid JPG, PNG, WebP, or GIF images are allowed.'], 400);
        }
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true)) {
            json_response(['ok' => false, 'error' => 'Could not create uploads directory.'], 500);
        }
        $htaccessPath = $uploadDir . '/.htaccess';
        if (!file_exists($htaccessPath)) {
            @file_put_contents($htaccessPath, "Options -Indexes -ExecCGI\n<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|php8|phar|pl|py|cgi|sh)$\">\n    Require all denied\n</FilesMatch>\n");
        }
        $filename = 'abq_' . gmdate('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $mimeMap[$mime];
        $dest = $uploadDir . '/' . $filename;
        if (!@move_uploaded_file($file['tmp_name'], $dest)) {
            json_response(['ok' => false, 'error' => 'Failed to save uploaded image.'], 500);
        }
        $scheme = $isHttps ? 'https' : 'http';
        $rawHost = (string)($_SERVER['HTTP_HOST'] ?? 'albariq.ae');
        $host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $rawHost);
        if ($host === '') $host = 'albariq.ae';
        $basePath = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/panel/api.php'))), '/');
        $url = $scheme . '://' . $host . $basePath . '/uploads/' . $filename;
        json_response(['ok' => true, 'url' => $url, 'filename' => $filename]);
    }

    case 'export_backup': {
        require_auth();
        $catsRes = wc_request($data, 'GET', 'products/categories', null, ['per_page' => 100, 'hide_empty' => false]);
        $prodsRes = wc_request($data, 'GET', 'products', null, ['per_page' => 100, 'status' => 'any']);
        $ordersRes = wc_request($data, 'GET', 'orders', null, ['per_page' => 100, 'orderby' => 'date', 'order' => 'desc']);

        $cats = ($catsRes['ok'] && is_array($catsRes['data'])) ? $catsRes['data'] : [];
        $prods = ($prodsRes['ok'] && is_array($prodsRes['data'])) ? $prodsRes['data'] : [];
        $orders = ($ordersRes['ok'] && is_array($ordersRes['data'])) ? $ordersRes['data'] : [];

        // Strip sensitive credentials from backup
        json_response([
            'ok' => true,
            'exported_at' => gmdate('c'),
            'store_url' => wc_credentials($data)[0],
            'currency' => STORE_CURRENCY,
            'categories_count' => count($cats),
            'products_count' => count($prods),
            'orders_count' => count($orders),
            'categories' => $cats,
            'products' => $prods,
            'orders' => $orders,
        ]);
    }

    case 'public_reviews': {
        $reviews = is_array($data['reviews'] ?? null) ? $data['reviews'] : [];
        $approved = array_values(array_filter($reviews, static fn($r) => ($r['status'] ?? 'pending') === 'approved'));
        json_response(['ok' => true, 'reviews' => $approved]);
    }

    case 'submit_review': {
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        if (is_action_rate_limited($data, 'review', 10, 600)) {
            json_response(['ok' => false, 'error' => 'Too many submissions. Please try again later.'], 429);
        }
        $body = read_json_body();
        $name = trim((string)($body['name'] ?? ''));
        $comment = trim((string)($body['comment'] ?? ''));
        $rating = max(1, min(5, (int)($body['rating'] ?? 5)));
        $product = trim((string)($body['product'] ?? ''));
        if ($name === '' || $comment === '') {
            json_response(['ok' => false, 'error' => 'Name and review comment are required.'], 400);
        }
        if (!isset($data['reviews']) || !is_array($data['reviews'])) $data['reviews'] = [];
        $entry = [
            'id' => 'rev_' . bin2hex(random_bytes(5)),
            'name' => mb_substr($name, 0, 80),
            'rating' => $rating,
            'product' => mb_substr($product, 0, 100),
            'comment' => mb_substr($comment, 0, 600),
            'status' => 'pending',
            'created_at' => gmdate('c'),
        ];
        array_unshift($data['reviews'], $entry);
        if (count($data['reviews']) > 500) {
            $data['reviews'] = array_slice($data['reviews'], 0, 500);
        }
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save review.'], 500);
        }
        json_response(['ok' => true, 'review' => $entry]);
    }

    case 'submit_complaint': {
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        if (is_action_rate_limited($data, 'complaint', 10, 600)) {
            json_response(['ok' => false, 'error' => 'Too many submissions. Please try again later.'], 429);
        }
        $body = read_json_body();
        $name = trim((string)($body['name'] ?? ''));
        $phone = trim((string)($body['phone'] ?? ''));
        $message = trim((string)($body['message'] ?? ''));
        if ($name === '' || $message === '') {
            json_response(['ok' => false, 'error' => 'Name and message are required.'], 400);
        }
        if (!isset($data['complaints']) || !is_array($data['complaints'])) $data['complaints'] = [];
        $entry = [
            'id' => 'cmp_' . bin2hex(random_bytes(5)),
            'name' => mb_substr($name, 0, 80),
            'phone' => mb_substr($phone, 0, 30),
            'subject' => mb_substr(trim((string)($body['subject'] ?? 'Complaint')), 0, 100),
            'message' => mb_substr($message, 0, 1000),
            'status' => 'open',
            'created_at' => gmdate('c'),
        ];
        array_unshift($data['complaints'], $entry);
        if (count($data['complaints']) > 500) {
            $data['complaints'] = array_slice($data['complaints'], 0, 500);
        }
        if (!save_panel_data($data)) {
            json_response(['ok' => false, 'error' => 'Could not save complaint.'], 500);
        }
        json_response(['ok' => true, 'complaint' => $entry]);
    }

    case 'admin_feedback': {
        require_auth();
        json_response([
            'ok' => true,
            'reviews' => is_array($data['reviews'] ?? null) ? $data['reviews'] : [],
            'complaints' => is_array($data['complaints'] ?? null) ? $data['complaints'] : [],
        ]);
    }

    case 'moderate_review': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (string)($body['id'] ?? '');
        $op = (string)($body['op'] ?? '');
        $reviews = is_array($data['reviews'] ?? null) ? $data['reviews'] : [];
        if ($op === 'delete') {
            $reviews = array_values(array_filter($reviews, static fn($r) => ($r['id'] ?? '') !== $id));
        } elseif (in_array($op, ['approve', 'pending', 'reject'], true)) {
            foreach ($reviews as &$r) {
                if (($r['id'] ?? '') === $id) {
                    $r['status'] = ($op === 'approve') ? 'approved' : $op;
                }
            }
            unset($r);
        } else {
            json_response(['ok' => false, 'error' => 'Invalid operation.'], 400);
        }
        $data['reviews'] = $reviews;
        save_panel_data($data);
        json_response(['ok' => true, 'reviews' => $reviews]);
    }

    case 'moderate_complaint': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = (string)($body['id'] ?? '');
        $op = (string)($body['op'] ?? '');
        $complaints = is_array($data['complaints'] ?? null) ? $data['complaints'] : [];
        if ($op === 'delete') {
            $complaints = array_values(array_filter($complaints, static fn($c) => ($c['id'] ?? '') !== $id));
        } elseif (in_array($op, ['resolved', 'open'], true)) {
            foreach ($complaints as &$c) {
                if (($c['id'] ?? '') === $id) {
                    $c['status'] = $op;
                }
            }
            unset($c);
        }
        $data['complaints'] = $complaints;
        save_panel_data($data);
        json_response(['ok' => true, 'complaints' => $complaints]);
    }

    case 'public_catalog': {
        // Lightweight public product catalog for single-page storefront cart & checkout
        if (!wc_configured($data)) {
            json_response(['ok' => true, 'products' => []]);
        }
        $cachedCat = panel_cache_get('public_catalog', 25);
        if ($cachedCat !== null) {
            json_response($cachedCat);
        }
        $res = wc_request($data, 'GET', 'products', null, ['per_page' => 100, 'status' => 'publish']);
        $items = [];
        if ($res['ok'] && is_array($res['data'])) {
            foreach ($res['data'] as $p) {
                $meta = is_array($p['meta_data'] ?? null) ? $p['meta_data'] : [];
                $find = static function (string $k) use ($meta): string {
                    foreach ($meta as $m) {
                        if (($m['key'] ?? '') === $k) return (string)($m['value'] ?? '');
                    }
                    return '';
                };
                $regPrice = (string)($p['regular_price'] ?? '');
                $salePrice = (string)($p['sale_price'] ?? '');
                $effPrice = (string)($p['price'] !== '' ? $p['price'] : ($salePrice !== '' ? $salePrice : $regPrice));
                $items[] = [
                    'id' => (int)$p['id'],
                    'sku' => (string)($p['sku'] ?? ''),
                    'name' => (string)($p['name'] ?? ''),
                    'name_ar' => $find('_albariq_name_ar'),
                    'notes_ar' => $find('_albariq_notes_ar'),
                    'notes_en' => $find('_albariq_notes_en'),
                    'price' => $effPrice,
                    'regular_price' => $regPrice,
                    'sale_price' => $salePrice,
                    'on_sale' => !empty($p['on_sale']) && $salePrice !== '',
                    'image' => $p['images'][0]['src'] ?? $find('_albariq_image_url'),
                    'category' => $p['categories'][0]['name'] ?? '',
                    'stock_status' => (string)($p['stock_status'] ?? 'instock'),
                ];
            }
        }
        $catOut = ['ok' => true, 'products' => $items];
        panel_cache_set('public_catalog', $catOut);
        json_response($catOut);
    }

    case 'store_settings': {
        $s = is_array($data['store_settings'] ?? null) ? $data['store_settings'] : [];
        json_response([
            'ok' => true,
            'free_shipping_threshold' => (float)($s['free_shipping_threshold'] ?? 500),
            'next_day_rate' => (float)($s['next_day_rate'] ?? 20),
            'same_day_rate' => (float)($s['same_day_rate'] ?? 35),
        ]);
    }

    case 'save_store_settings': {
        require_auth();
        if ($method !== 'POST') json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        require_csrf();
        $body = read_json_body();
        $data['store_settings'] = [
            'free_shipping_threshold' => max(0, (float)($body['free_shipping_threshold'] ?? 500)),
            'next_day_rate' => max(0, (float)($body['next_day_rate'] ?? 20)),
            'same_day_rate' => max(0, (float)($body['same_day_rate'] ?? 35)),
        ];
        if (!save_panel_data($data)) json_response(['ok' => false, 'error' => 'Could not save settings.'], 500);
        json_response(['ok' => true, 'store_settings' => $data['store_settings']]);
    }

    case 'customer_orders': {
        if ($method !== 'POST') json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        if (is_action_rate_limited($data, 'order_lookup', 10, 600)) {
            json_response(['ok' => false, 'error' => 'Too many lookup attempts. Please wait a few minutes.'], 429);
        }
        $body = read_json_body();
        $rawPhone = preg_replace('/\D+/', '', (string)($body['phone'] ?? ''));
        $orderNumber = ltrim(trim((string)($body['order_number'] ?? '')), '#');
        if (!preg_match('/^(?:9715\d{8}|05\d{8}|5\d{8})$/', $rawPhone)) {
            json_response(['ok' => false, 'error' => 'Enter a valid UAE phone number (+971 5X XXX XXXX).'], 400);
        }
        if ($orderNumber === '' || !preg_match('/^[A-Za-z0-9\-]{1,32}$/', $orderNumber)) {
            json_response(['ok' => false, 'error' => 'Order number is required along with your phone number.'], 400);
        }
        $normPhone = substr($rawPhone, -9);
        $res = wc_request($data, 'GET', 'orders', null, ['per_page' => 50, 'orderby' => 'date', 'order' => 'desc']);
        $matches = [];
        if ($res['ok'] && is_array($res['data'])) {
            foreach ($res['data'] as $o) {
                $num = (string)($o['number'] ?? $o['id'] ?? '');
                if ($num === '' || !hash_equals($orderNumber, $num)) {
                    continue;
                }
                $p1 = preg_replace('/\D+/', '', (string)($o['billing']['phone'] ?? ''));
                $p2 = preg_replace('/\D+/', '', (string)($o['shipping']['phone'] ?? ''));
                $p1Ok = ($p1 !== '' && strlen($p1) >= 9 && hash_equals(substr($p1, -9), $normPhone));
                $p2Ok = ($p2 !== '' && strlen($p2) >= 9 && hash_equals(substr($p2, -9), $normPhone));
                if ($p1Ok || $p2Ok) {
                    $matches[] = [
                        'number' => $num,
                        'status' => $o['status'] ?? '',
                        'total' => $o['total'] ?? '0',
                        'currency' => $o['currency'] ?? 'AED',
                        'date' => substr((string)($o['date_created'] ?? ''), 0, 10),
                        'items' => array_map(static fn($it) => ($it['name'] ?? '') . ' × ' . ($it['quantity'] ?? 1), is_array($o['line_items'] ?? null) ? $o['line_items'] : []),
                    ];
                }
            }
        }
        json_response(['ok' => true, 'orders' => $matches]);
    }

    case 'public_checkout': {
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        if (is_action_rate_limited($data, 'checkout', 12, 600)) {
            json_response(['ok' => false, 'error' => 'Too many checkout attempts. Please wait a few minutes.'], 429);
        }
        $body = read_json_body();
        $name = trim((string)($body['name'] ?? ''));
        $phone = trim((string)($body['phone'] ?? ''));
        $digits = preg_replace('/\D+/', '', $phone);
        // UAE phone validation: +9715XXXXXXXX (12 digits) or 05XXXXXXXX (10 digits) or 5XXXXXXXX (9 digits)
        if (!preg_match('/^(?:9715\d{8}|05\d{8}|5\d{8})$/', $digits)) {
            json_response(['ok' => false, 'error' => 'Please enter a valid UAE mobile number (+971 5X XXX XXXX).'], 400);
        }
        $email = trim((string)($body['email'] ?? 'guest@albariq.ae'));
        $emirate = trim((string)($body['emirate'] ?? 'Sharjah'));
        $street = trim((string)($body['street'] ?? ''));
        $building = trim((string)($body['building'] ?? ''));
        $address = trim((string)($body['address'] ?? ($street . ($building !== '' ? ', ' . $building : ''))));
        $shipping = trim((string)($body['shipping'] ?? 'next_day'));
        $items = is_array($body['items'] ?? null) ? $body['items'] : [];
        if ($name === '' || $address === '' || empty($items)) {
            json_response(['ok' => false, 'error' => 'Missing required checkout fields.'], 400);
        }
        $lineItems = [];
        $requestedIds = [];
        $qtyById = [];
        foreach ($items as $it) {
            if (!is_array($it)) continue;
            $pid = (int)($it['id'] ?? 0);
            $qty = (int)($it['qty'] ?? 0);
            if ($pid <= 0 || $qty < 1 || $qty > 50) {
                json_response(['ok' => false, 'error' => 'Invalid product or quantity (1-50).'], 400);
            }
            $requestedIds[$pid] = $pid;
            $qtyById[$pid] = ($qtyById[$pid] ?? 0) + $qty;
            if ($qtyById[$pid] > 50) {
                json_response(['ok' => false, 'error' => 'Maximum quantity per product is 50.'], 400);
            }
        }
        if (empty($requestedIds)) {
            json_response(['ok' => false, 'error' => 'No valid cart items.'], 400);
        }
        // SECURITY FIX: Always compute subtotal server-side from authoritative WooCommerce prices (never trust client price!)
        $prodRes = wc_request($data, 'GET', 'products', null, [
            'include' => implode(',', array_values($requestedIds)),
            'per_page' => count($requestedIds),
            'status' => 'publish',
        ]);
        if (!$prodRes['ok'] || !is_array($prodRes['data'])) {
            json_response(['ok' => false, 'error' => 'Could not verify product prices. Please retry.'], 502);
        }
        $subtotal = 0.0;
        $foundCount = 0;
        foreach ($prodRes['data'] as $p) {
            $pid = (int)($p['id'] ?? 0);
            if (!isset($qtyById[$pid])) continue;
            $stockStatus = (string)($p['stock_status'] ?? 'instock');
            if ($stockStatus === 'outofstock') {
                json_response(['ok' => false, 'error' => 'One or more products are currently out of stock.'], 409);
            }
            $rawPrice = ($p['price'] !== '' && $p['price'] !== null) ? $p['price'] : ($p['regular_price'] ?? '');
            $unitPrice = (float)$rawPrice;
            if ($unitPrice <= 0) {
                json_response(['ok' => false, 'error' => 'One or more products do not have a confirmed price yet.'], 409);
            }
            $qty = $qtyById[$pid];
            $subtotal += $unitPrice * $qty;
            $lineItems[] = ['product_id' => $pid, 'quantity' => $qty];
            $foundCount++;
        }
        if ($foundCount !== count($qtyById) || empty($lineItems)) {
            json_response(['ok' => false, 'error' => 'Some cart items are no longer available.'], 409);
        }
        $s = is_array($data['store_settings'] ?? null) ? $data['store_settings'] : [];
        $threshold = (float)($s['free_shipping_threshold'] ?? 500);
        $nextRate = (float)($s['next_day_rate'] ?? 20);
        $sameRate = (float)($s['same_day_rate'] ?? 35);
        $isFree = ($threshold > 0 && $subtotal >= $threshold);
        $shipTitle = $isFree ? 'Free Delivery (UAE)' : (($shipping === 'same_day') ? 'Express Delivery' : 'Standard Delivery');
        $shipTotal = $isFree ? '0.00' : number_format(($shipping === 'same_day') ? $sameRate : $nextRate, 2, '.', '');
        $payload = [
            'payment_method' => 'pending_online',
            'payment_method_title' => 'Awaiting Online Payment Confirmation',
            'status' => 'pending',
            'billing' => [
                'first_name' => $name,
                'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : 'guest@albariq.ae',
                'phone' => '+971' . substr($digits, -9),
                'address_1' => $address,
                'city' => $emirate,
                'state' => $emirate,
                'country' => 'AE',
            ],
            'shipping' => [
                'first_name' => $name,
                'phone' => '+971' . substr($digits, -9),
                'address_1' => $address,
                'city' => $emirate,
                'state' => $emirate,
                'country' => 'AE',
            ],
            'line_items' => $lineItems,
            'shipping_lines' => [[
                'method_id' => $isFree ? 'free_shipping' : 'flat_rate',
                'method_title' => $shipTitle,
                'total' => $shipTotal,
            ]],
            'customer_note' => trim((string)($body['notes'] ?? '')),
        ];
        $res = wc_request($data, 'POST', 'orders', $payload);
        if (!$res['ok']) {
            log_panel_error(
                $data,
                'shipping',
                'فشل إنشاء الطلب / الشحنة في WooCommerce',
                (string)($res['error'] ?? 'HTTP ' . ($res['status'] ?? 500)),
                'تحقق من مفاتيح WooCommerce REST API وصلاحية عنوان الشحن والإمارة في تبويب الإعدادات.',
                ['page' => 'checkout']
            );
            save_panel_data($data);
            json_response(['ok' => false, 'error' => $res['error']], $res['status']);
        }

        $orderId = $res['data']['id'] ?? null;
        $orderNumber = (string)($res['data']['number'] ?? $orderId ?? '');
        $orderTotal = (float)($res['data']['total'] ?? ($subtotal + (float)$shipTotal));
        $paymentUrl = null;
        $paymentError = null;

        $payCfg = is_array($data['integrations']['paymennt'] ?? null) ? $data['integrations']['paymennt'] : [];
        if (!empty($payCfg['connected']) && !empty($payCfg['api_key']) && !empty($payCfg['api_secret'])) {
            $nameParts = preg_split('/\s+/', $name, 2);
            $payRes = paymennt_request($payCfg, 'POST', 'checkout/web', [
                'orderId' => $orderNumber,
                'currency' => 'AED',
                'amount' => round($orderTotal, 2),
                'allowedPaymentMethods' => ['CARD'],
                'customer' => [
                    'id' => $orderNumber,
                    'firstName' => $nameParts[0] ?? $name,
                    'lastName' => $nameParts[1] ?? 'AlBariq',
                    'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : 'guest@albariq.ae',
                    'phone' => '+971' . substr($digits, -9),
                ],
                'billingAddress' => [
                    'name' => $name,
                    'address1' => $address,
                    'city' => $emirate,
                    'country' => 'AE',
                ],
                'returnUrl' => 'https://albariq.ae/?order=' . rawurlencode($orderNumber),
                'language' => 'AR',
            ]);
            if ($payRes['ok'] && !empty($payRes['data']['result']['redirectUrl'])) {
                $paymentUrl = (string)$payRes['data']['result']['redirectUrl'];
            } else {
                $paymentError = (string)($payRes['error'] ?? 'Paymennt checkout error');
                log_panel_error(
                    $data,
                    'payment',
                    'فشل إنشاء رابط الدفع Paymennt للطلب #' . $orderNumber,
                    $paymentError . ' (HTTP ' . ($payRes['status'] ?? 0) . ')',
                    'افتح تبويب "الربط والتكامل" ← Paymennt، وتأكد من مطابقة API Key و API Secret مع وضع التشغيل (Test أو Live).',
                    ['order_number' => $orderNumber, 'page' => 'checkout']
                );
                save_panel_data($data);
            }
        }

        $shipCfg = is_array($data['integrations']['quiqup'] ?? null) ? $data['integrations']['quiqup'] : [];
        if (isset($shipCfg['connected']) && !$shipCfg['connected']) {
            log_panel_error(
                $data,
                'shipping',
                'شركة الشحن Quiqup مفصولة أثناء استلام الطلب #' . $orderNumber,
                'تم تسجيل الطلب لكن تكامل الشحن معطل في لوحة التحكم.',
                'افتح تبويب "الربط والتكامل" ← Quiqup واضغط "إعادة الربط" وتأكد من عنوان الاستلام.',
                ['order_number' => $orderNumber, 'page' => 'checkout']
            );
            save_panel_data($data);
        }

        json_response([
            'ok' => true,
            'order_id' => $orderId,
            'order_number' => $orderNumber,
            'total' => $res['data']['total'] ?? null,
            'currency' => $res['data']['currency'] ?? 'AED',
            'free_shipping' => $isFree,
            'payment_url' => $paymentUrl,
            'payment_error' => $paymentError,
        ]);
    }

    case 'error_logs': {
        require_auth();
        $logs = is_array($data['error_logs'] ?? null) ? $data['error_logs'] : [];
        $cat = trim((string)($_GET['category'] ?? 'all'));
        $counts = ['all' => count($logs), 'payment' => 0, 'shipping' => 0, 'ux' => 0, 'unresolved' => 0];
        foreach ($logs as $row) {
            $c = (string)($row['category'] ?? 'ux');
            if (isset($counts[$c])) $counts[$c]++;
            if (empty($row['resolved'])) $counts['unresolved']++;
        }
        $filtered = ($cat === 'all' || !in_array($cat, ['payment', 'shipping', 'ux'], true))
            ? $logs
            : array_values(array_filter($logs, static fn($r) => ($r['category'] ?? '') === $cat));
        json_response(['ok' => true, 'logs' => $filtered, 'counts' => $counts]);
    }

    case 'resolve_error_log': {
        require_auth();
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        require_csrf();
        $body = read_json_body();
        $id = trim((string)($body['id'] ?? ''));
        $clearResolved = !empty($body['clear_resolved']);
        if (!isset($data['error_logs']) || !is_array($data['error_logs'])) {
            $data['error_logs'] = [];
        }
        if ($clearResolved) {
            $data['error_logs'] = array_values(array_filter($data['error_logs'], static fn($r) => empty($r['resolved'])));
        } else {
            foreach ($data['error_logs'] as &$row) {
                if (($row['id'] ?? '') === $id) {
                    $row['resolved'] = true;
                    $row['resolved_at'] = gmdate('c');
                }
            }
            unset($row);
        }
        save_panel_data($data);
        json_response(['ok' => true]);
    }

    case 'diagnose_integrations': {
        require_auth();
        $lang = (($_GET['lang'] ?? 'ar') === 'en') ? 'en' : 'ar';
        $checks = [];

        // 1) WooCommerce Store & Shipping Zones check
        $wcRes = wc_request($data, 'GET', 'products', null, ['per_page' => 1]);
        $zonesRes = wc_request($data, 'GET', 'shipping/zones');
        $gwRes = wc_request($data, 'GET', 'payment_gateways');
        $wcOk = $wcRes['ok'];
        $wcMsgAr = $wcOk ? 'متصل بنجاح بمتجر WooCommerce' : ('تعذر الاتصال: ' . ($wcRes['error'] ?? 'HTTP error'));
        $wcMsgEn = $wcOk ? 'Connected successfully to WooCommerce store' : ('Connection failed: ' . ($wcRes['error'] ?? 'HTTP error'));
        $wcFixAr = $wcOk ? '' : 'راجع رابط المتجر ومفاتيح WooCommerce REST API في الإعدادات.';
        $wcFixEn = $wcOk ? '' : 'Check Store URL and WooCommerce REST API keys in Settings.';
        $checks['woocommerce'] = [
            'ok' => $wcOk,
            'status' => $wcRes['status'] ?? 0,
            'message' => $lang === 'en' ? $wcMsgEn : $wcMsgAr,
            'message_ar' => $wcMsgAr,
            'message_en' => $wcMsgEn,
            'fix_step' => $lang === 'en' ? $wcFixEn : $wcFixAr,
            'fix_ar' => $wcFixAr,
            'fix_en' => $wcFixEn,
        ];

        // 2) Paymennt Gateway check (Panel API + WooCommerce gateway)
        $payCfg = is_array($data['integrations']['paymennt'] ?? null) ? $data['integrations']['paymennt'] : [];
        $payMode = (($payCfg['mode'] ?? 'test') === 'live') ? 'live' : 'test';
        $hasPanelKeys = !empty($payCfg['api_key']) && !empty($payCfg['api_secret']);
        $wcPaymenntEnabled = false;
        if ($gwRes['ok'] && is_array($gwRes['data'])) {
            foreach ($gwRes['data'] as $gw) {
                if (stripos((string)($gw['id'] ?? ''), 'paymennt') !== false && !empty($gw['enabled'])) {
                    $wcPaymenntEnabled = true;
                }
            }
        }
        $payApiOk = false;
        $payMsgAr = '';
        $payMsgEn = '';
        $payFixAr = '';
        $payFixEn = '';
        if (!$hasPanelKeys) {
            $payMsgAr = $wcPaymenntEnabled
                ? 'مفاتيح Paymennt غير مضافة داخل لوحة التحكم (مفعّلة فقط داخل ووردبريس)'
                : 'مفاتيح Paymennt API Key و API Secret غير مضافة بعد.';
            $payMsgEn = $wcPaymenntEnabled
                ? 'Paymennt keys are not saved in the panel yet (enabled in WordPress only).'
                : 'Paymennt API Key and API Secret are not configured yet.';
            $payFixAr = 'افتح تبويب "الربط والتكامل" ← اضغط إعدادات Paymennt وأدخل API Key و API Secret واختر الوضع (Test أو Live).';
            $payFixEn = 'Open Integrations -> Paymennt settings, enter API Key & API Secret, and select Test or Live mode.';
            log_panel_error($data, 'payment', 'مفاتيح Paymennt غير مكتملة في لوحة التحكم', $payMsgAr, $payFixAr);
        } else {
            $probe = paymennt_request($payCfg, 'GET', 'checkout?page=0&size=1');
            $st = (int)($probe['status'] ?? 0);
            $probeErr = trim((string)($probe['error'] ?? ''));
            if ($st === 401 || $st === 403 || $st === 0 || $st >= 500) {
                $payMsgAr = 'رفضت بوابة Paymennt الاتصال (HTTP ' . $st . ($probeErr !== '' ? ' — ' . $probeErr : '') . ') — تأكد من المفاتيح أو وضع ' . strtoupper($payMode);
                $payMsgEn = 'Paymennt rejected authentication (HTTP ' . $st . ($probeErr !== '' ? ' — ' . $probeErr : '') . ') — check keys or ' . strtoupper($payMode) . ' mode.';
                $payFixAr = 'تحقق من أن API Key و API Secret يتطابقان مع وضع (' . strtoupper($payMode) . ') داخل حساب Paymennt، وأعد حفظهما في تبويب الربط والتكامل.';
                $payFixEn = 'Verify API Key and API Secret match (' . strtoupper($payMode) . ') mode in your Paymennt account, then save again in Integrations.';
                log_panel_error($data, 'payment', 'فشل فحص الاتصال ببوابة Paymennt', $payMsgAr, $payFixAr);
            } else {
                $payApiOk = true;
                $payMsgAr = 'متصل وبالمصادقة سليمة (' . strtoupper($payMode) . ')' . ($wcPaymenntEnabled ? ' + إضافة WooCommerce مفعّلة' : '');
                $payMsgEn = 'Connected & authenticated (' . strtoupper($payMode) . ')' . ($wcPaymenntEnabled ? ' + WooCommerce gateway enabled' : '');
            }
        }
        $checks['paymennt'] = [
            'ok' => $payApiOk,
            'mode' => $payMode,
            'wc_gateway_enabled' => $wcPaymenntEnabled,
            'message' => $lang === 'en' ? $payMsgEn : $payMsgAr,
            'message_ar' => $payMsgAr,
            'message_en' => $payMsgEn,
            'fix_step' => $lang === 'en' ? $payFixEn : $payFixAr,
            'fix_ar' => $payFixAr,
            'fix_en' => $payFixEn,
        ];

        // 3) Quiqup Shipping check
        $shipCfg = array_merge([
            'connected' => true,
            'mode' => 'live',
            'pickup_address' => 'Al Yousufi Bldg - Shop No. 9 Corniche St - Al Majaz 2 - Sharjah',
        ], is_array($data['integrations']['quiqup'] ?? null) ? $data['integrations']['quiqup'] : []);
        $shipConnected = (bool)$shipCfg['connected'];
        $hasPickup = trim((string)($shipCfg['pickup_address'] ?? '')) !== '';
        $hasZones = $zonesRes['ok'] && is_array($zonesRes['data']) && count($zonesRes['data']) > 0;
        $zoneCount = is_array($zonesRes['data'] ?? null) ? count($zonesRes['data']) : 0;
        $shipOk = $shipConnected && $hasPickup && $hasZones;
        $shipMsgAr = $shipOk
            ? 'ربط الشحن مفعّل (' . $zoneCount . ' مناطق شحن في المتجر + عنوان استلام جاهز)'
            : (!$shipConnected ? 'ربط Quiqup مفصول في لوحة التحكم' : (!$hasPickup ? 'عنوان الاستلام غير مضبوط' : 'لا توجد مناطق شحن مضبوطة في WooCommerce'));
        $shipMsgEn = $shipOk
            ? 'Shipping connected (' . $zoneCount . ' WooCommerce shipping zones + pickup address ready)'
            : (!$shipConnected ? 'Quiqup integration is disconnected in the panel' : (!$hasPickup ? 'Pickup address is missing' : 'No shipping zones configured in WooCommerce'));
        $shipFixAr = $shipOk ? '' : 'افتح تبويب "الربط والتكامل" ← Quiqup وتأكد من تفعيل الربط وإدخال عنوان الاستلام وأسعار Next Day / Same Day.';
        $shipFixEn = $shipOk ? '' : 'Open Integrations -> Quiqup, enable connection, and verify Pickup Address and Next Day / Same Day rates.';
        if (!$shipOk) {
            log_panel_error($data, 'shipping', 'ملاحظة في إعدادات الشحن Quiqup', $shipMsgAr, $shipFixAr);
        }
        $checks['quiqup'] = [
            'ok' => $shipOk,
            'mode' => (string)($shipCfg['mode'] ?? 'live'),
            'pickup_address' => (string)($shipCfg['pickup_address'] ?? ''),
            'message' => $lang === 'en' ? $shipMsgEn : $shipMsgAr,
            'message_ar' => $shipMsgAr,
            'message_en' => $shipMsgEn,
            'fix_step' => $lang === 'en' ? $shipFixEn : $shipFixAr,
            'fix_ar' => $payFixAr ? $shipFixAr : $shipFixAr,
            'fix_en' => $shipFixEn,
        ];

        save_panel_data($data);
        json_response(['ok' => true, 'checks' => $checks, 'ready_for_test_order' => ($wcOk && $shipOk)]);
    }

    case 'public_error_log': {
        if ($method !== 'POST') {
            json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
        }
        if (is_action_rate_limited($data, 'public_error_log', 20, 600)) {
            json_response(['ok' => false, 'error' => 'Rate limited'], 429);
        }
        $body = read_json_body();
        $cat = (string)($body['category'] ?? 'ux');
        if (!in_array($cat, ['payment', 'shipping', 'ux'], true)) {
            $cat = 'ux';
        }
        $title = trim((string)($body['title'] ?? 'خطأ في تجربة العميل'));
        $reason = trim((string)($body['reason'] ?? ''));
        $page = trim((string)($body['page'] ?? 'storefront'));
        if ($reason === '') {
            json_response(['ok' => false, 'error' => 'Empty reason'], 400);
        }
        $fix = 'افحص القسم المتأثر في المتجر وتأكد من اتصال الخادم وسرعة الاستجابة.';
        if ($cat === 'payment' || stripos($reason, 'pay') !== false) {
            $cat = 'payment';
            $fix = 'راجع إعدادات Paymennt في تبويب الربط والتكامل وتأكد من صلاحية المفاتيح ووضع Test/Live.';
        } elseif ($cat === 'shipping' || stripos($reason, 'ship') !== false || stripos($reason, 'address') !== false) {
            $cat = 'shipping';
            $fix = 'راجع مناطق الشحن وأسعار التوصيل وإعدادات Quiqup في تبويب الربط والتكامل.';
        }
        log_panel_error($data, $cat, $title, $reason, $fix, ['page' => $page]);
        save_panel_data($data);
        json_response(['ok' => true]);
    }

    default:
        json_response(['ok' => false, 'error' => 'Unknown action.'], 404);
}
