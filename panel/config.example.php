<?php
/**
 * Al Bariq Store Owner Panel — Server-Side Configuration
 * IMPORTANT: Never expose this file directly. Protected by .htaccess.
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'config.php') {
    http_response_code(403);
    exit('Forbidden');
}

// WooCommerce REST API connection (set after creating a Read/Write REST API key in WooCommerce)
define('WC_STORE_URL', 'https://albariq.ae');
define('WC_CONSUMER_KEY', '');    // e.g. ck_...
define('WC_CONSUMER_SECRET', ''); // e.g. cs_...

// Store Owner Login (stored securely as a bcrypt hash in data.json once changed/initialized)
define('DEFAULT_ADMIN_USER', 'admin');
// Placeholder initial 6-digit PIN hash — change immediately after deployment or via Settings
// You can generate a hash in PHP with: password_hash('YOUR_6_DIGIT_PIN', PASSWORD_DEFAULT)
define('DEFAULT_ADMIN_PASS_HASH', ''); // If empty, first run requires setting via data.json or setup constant below

// Optional local private data file for updated password hash & panel preferences
define('PANEL_DATA_FILE', __DIR__ . '/data.json');

// Security: brute-force throttling for short PIN login
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_SECONDS', 300); // 5 minutes

// Default store settings
define('STORE_CURRENCY', 'AED');
define('LOW_STOCK_THRESHOLD', 5);
