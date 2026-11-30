<?php
/**
 * Bootstrap PHPUnit — không kết nối DB thật, không cần web server.
 *
 * Mục tiêu: load autoloader và định nghĩa các stub/constant tối thiểu
 * để các class model/controller có thể được khởi tạo trong môi trường test.
 */

// ── Autoloader ────────────────────────────────────────────────────────────────
require_once __DIR__ . '/../vendor/autoload.php';

// ── Constants dùng trong source ───────────────────────────────────────────────
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', __DIR__ . '/../src');
}

if (!defined('PAYPAL_API_BASE')) {
    define('PAYPAL_API_BASE',         'https://api-m.sandbox.paypal.com');
    define('PAYPAL_CLIENT_ID',        'TEST_CLIENT_ID');
    define('PAYPAL_CLIENT_SECRET',    'TEST_CLIENT_SECRET');
    define('PAYPAL_CURRENCY',         'USD');
    define('PAYPAL_VND_TO_USD_RATE',  25000);
}
