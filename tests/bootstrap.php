<?php
/**
 * Bootstrap PHPUnit
 *
 * Thứ tự load quan trọng:
 *   1. Autoloader Composer
 *   2. Constants
 *   3. Database stub  ← phải trước mọi require_once model
 *   4. Class stubs    ← khai báo một lần duy nhất, tránh "already declared"
 *
 * Sau bước này các test file có thể require_once bất kỳ model/controller nào
 * mà không lo xung đột tên class hay kết nối DB thật.
 */

// 1. Autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Constants
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', __DIR__ . '/../src');
}

if (!defined('PAYPAL_API_BASE')) {
    define('PAYPAL_API_BASE',      'https://api-m.sandbox.paypal.com');
    define('PAYPAL_CLIENT_ID',     'TEST_CLIENT_ID');
    define('PAYPAL_CLIENT_SECRET', 'TEST_CLIENT_SECRET');
    define('PAYPAL_CURRENCY',      'USD');
    define('PAYPAL_VND_TO_USD_RATE', 25000);
}

// 3. Database stub — thay thế Database::getInstance() bằng SQLite in-memory
require_once __DIR__ . '/Stubs/DatabaseStub.php';

// 4. Class stubs — tất cả model/service/controller phụ thuộc DB
require_once __DIR__ . '/Stubs/ClassStubs.php';

// 5. BaseController (không cần DB, an toàn load sớm)
require_once ROOT_PATH . '/app/controllers/BaseController.php';
