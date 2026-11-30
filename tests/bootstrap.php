<?php
/**
 * Bootstrap PHPUnit
 * Không load bất kỳ file nào từ src/ — tránh hoàn toàn vấn đề class redeclaration.
 */
require_once __DIR__ . '/../vendor/autoload.php';

if (!defined('PAYPAL_VND_TO_USD_RATE')) {
    define('PAYPAL_VND_TO_USD_RATE', 25000);
    define('PAYPAL_CURRENCY',        'USD');
}
