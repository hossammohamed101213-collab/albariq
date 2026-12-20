<?php
/**
 * Plugin Name: Al Bariq Luxury Storefront Homepage & Favicon
 */
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    if (get_option('woocommerce_coming_soon') === 'yes') update_option('woocommerce_coming_soon', 'no');
    if (get_option('woocommerce_store_pages_only') === 'yes') update_option('woocommerce_store_pages_only', 'no');
});

add_action('wp_head', function () {
    echo '<link rel="icon" type="image/png" href="https://albariq.ae/favicon.png">' . "\n";
    echo '<link rel="shortcut icon" type="image/png" href="https://albariq.ae/favicon.png">' . "\n";
    echo '<link rel="apple-touch-icon" href="https://albariq.ae/favicon.png">' . "\n";
}, 1);

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) return;
    if (defined('REST_REQUEST') && REST_REQUEST) return;
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($reqPath !== '/' && $reqPath !== '/index.php') return;
    if (isset($_GET['s']) || isset($_GET['p']) || isset($_GET['page_id']) || isset($_GET['wc-ajax'])) return;
    $file = ABSPATH . 'storefront/home.html';
    if (file_exists($file)) {
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        readfile($file);
        exit;
    }
}, 1);
