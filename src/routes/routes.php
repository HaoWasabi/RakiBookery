<?php

define('ROOT_PATH', dirname(__DIR__));

$controllerFiles = [
    'CategoryController',
    'OrderController',
    'PromoController',
    'StatisticsController',
    'AuthController',
    'UserController',
    'BookController',
    'ClientController',
    'AdminController',
    'PayPalController',
    'ReviewController',
    'DirectoryController'
];

foreach ($controllerFiles as $controllerFile) {
    require_once ROOT_PATH . '/app/controllers/'
        . $controllerFile . '.php';
}

$orderController = new OrderController();
$promoController = new PromoController();
$paypalController = new PayPalController();
$bookController = new BookController();
$statictisController = new StatisticsController();
$categoryController = new CategoryController();
$userController = new UserController();
$authController = new AuthController();
$clientController = new ClientController();
$adminController = new AdminController();
$reviewController = new ReviewController();
$directoryController = new DirectoryController();

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

if (preg_match(
    '#^/api/directory/(authors|publishers)/(list|save)$#',
    $requestUri,
    $matches
)) {
    if ($matches[2] === 'list') {
        $directoryController->listing($matches[1]);
    } else {
        $directoryController->save($matches[1]);
    }
    exit;
}

if (preg_match(
    '#^/admin/(authors|publishers)(?:/(add|detail))?$#',
    $requestUri,
    $matches
)) {
    $directoryController->adminPage(
        $matches[1],
        $matches[2] ?? 'list'
    );
    exit;
}

if (preg_match(
    '#^/(authors|publishers)(/detail)?$#',
    $requestUri,
    $matches
)) {
    $directoryController->publicPage(
        $matches[1],
        !empty($matches[2])
    );
    exit;
}

if ($requestUri === '/api/products/add') {
    $directoryController->saveBook(true);
    exit;
}

if ($requestUri === '/api/products/update') {
    $directoryController->saveBook(false);
    exit;
}

if ($requestUri === '/api/products/filtered') {
    if (
        !empty($_SESSION['UserID']) &&
        ($_SESSION['Role'] ?? '') === 'admin'
    ) {
        $bookController->getFilteredBooks();
    } else {
        $directoryController->catalog();
    }
    exit;
}

if (str_starts_with($requestUri, '/product-detail')) {
    $directoryController->productDetail();
    exit;
}

if ($requestUri === '/admin/profile') {
    $uid = $_SESSION['UserID'] ?? null;

    header(
        'Location: ' . (
            $uid
                ? '/admin/users/user-info?id=' . (int) $uid
                : '/admin/login'
        )
    );
    exit;
}

if ($requestUri === '/admin/promos/add') {
    if ($requestMethod === 'POST') {
        $promoController->addPromo();
    } else {
        $adminController->addPromoPage();
    }
    exit;
}

if (
    $requestUri === '/paypal/create-order' &&
    $requestMethod === 'POST'
) {
    $paypalController->createOrder();
    exit;
}

if (
    $requestUri === '/paypal/capture-order' &&
    $requestMethod === 'POST'
) {
    $paypalController->captureOrder();
    exit;
}

if ($requestUri === '/debug/paypal') {
    if (
        empty($_SESSION['UserID']) ||
        ($_SESSION['Role'] ?? '') !== 'admin'
    ) {
        http_response_code(403);
        exit;
    }

    header('Content-Type: application/json');
    require_once ROOT_PATH . '/config/paypal.php';

    $result = [
        'session_id' => session_id(),
        'session_cart' => !empty($_SESSION['cart'])
            ? count($_SESSION['cart']) . ' items'
            : 'TRỐNG',
        'session_user' => $_SESSION['UserID'] ?? 'CHƯA ĐĂNG NHẬP',
        'paypal_mode' => PAYPAL_MODE,
        'paypal_client_id' => PAYPAL_CLIENT_ID
            ? substr(PAYPAL_CLIENT_ID, 0, 8) . '...'
            : 'CHƯA CẤU HÌNH',
        'paypal_api_base' => PAYPAL_API_BASE,
        'curl_enabled' => function_exists('curl_init') ? 'YES' : 'NO',
        'token_test' => null,
        'token_error' => null
    ];

    if (function_exists('curl_init') && PAYPAL_CLIENT_ID) {
        $ch = curl_init(PAYPAL_API_BASE . '/v1/oauth2/token');

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_USERPWD => PAYPAL_CLIENT_ID . ':' . PAYPAL_CLIENT_SECRET,
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            $result['token_error'] = 'cURL error: ' . $curlError;
        } elseif ($httpCode === 200) {
            $result['token_test'] = 'OK - HTTP 200';
        } else {
            $result['token_error'] = 'HTTP ' . $httpCode . ': ' . $response;
        }
    }

    echo json_encode(
        $result,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );
    exit;
}

if ($requestUri === '/api/chat' && $requestMethod === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $decoded = json_decode(file_get_contents('php://input'), true);
    $decoded = is_array($decoded) ? $decoded : [];

    $prompt = $decoded['prompt'] ?? $decoded['message'] ?? '';
    $history = $decoded['history'] ?? [];

    if (empty($prompt)) {
        http_response_code(400);

        echo json_encode([
            'error' => 'MISSING_PROMPT',
            'message' => 'Thiếu trường prompt'
        ]);
        exit;
    }

    $ch = curl_init(env('AI_API_URL', ''));

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'prompt' => $prompt,
            'history' => $history
        ]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 60,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    $curlErrno = curl_errno($ch);
    curl_close($ch);

    if ($curlError) {
        http_response_code(502);

        echo json_encode([
            'error' => 'PROXY_ERROR',
            'message' => $curlError,
            'curl_errno' => $curlErrno,
            'http_code' => $httpCode
        ]);
        exit;
    }

    $data = json_decode($response, true);

    if (isset($data['body'])) {
        $inner = is_string($data['body'])
            ? json_decode($data['body'], true)
            : $data['body'];

        if ($inner !== null) {
            $data = $inner;
        }
    }

    http_response_code(
        $httpCode >= 200 && $httpCode < 300 ? 200 : $httpCode
    );

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$routes = [
    '/admin/auth/login' => [$authController, 'login'],
    '/auth/login' => [$authController, 'login'],
    '/auth/register' => [$authController, 'register'],
    '/admin/logout' => [$authController, 'logout'],
    '/auth/logout' => [$authController, 'logout'],
    '/logout' => [$authController, 'logout'],
    '/auth/get-cart-cookie' => [$authController, 'getCartFromCookie'],

    '/api/categories/add' => [$categoryController, 'addCategory'],
    '/api/categories/update' => [$categoryController, 'updateCategory'],
    '/api/categories/toggle-status' => [$categoryController, 'toggleStatus'],

    '/api/orders/filtered' => [$orderController, 'getFilteredOrders'],
    '/api/orders/recentOrders' => [$orderController, 'getRecentOrders'],
    '/api/orders/cancel' => [$orderController, 'cancelOrder'],
    '/process_checkout' => [$orderController, 'processCheckout'],
    '/api/orders/update-status' => [$orderController, 'updateStatus'],
    '/api/orders/update-details' => [$orderController, 'updateOrderDetails'],

    '/api/reviews/submit' => [$reviewController, 'submit'],

    '/admin/promos' => [$adminController, 'promos'],
    '/admin/promos/update' => [$promoController, 'updatePromo'],
    '/admin/promos/delete' => [$promoController, 'deletePromo'],
    '/admin/promos/restore' => [$promoController, 'restorePromo'],
    '/admin/promos/data' => [$promoController, 'getPromosData'],
    '/api/promos/validate' => [$promoController, 'validatePromo'],
    '/api/promos/available' => [$promoController, 'getAvailablePromosForUser'],
    '/api/promos/assign' => [$promoController, 'assignPromoToUser'],

    '/api/statistics/revenue-by-year' => [$statictisController, 'getRevenueByYear'],
    '/api/statistics/top-customers' => [$statictisController, 'getTopCustomers'],
    '/api/statistics/orders-by-category' => [$statictisController, 'getOrdersByCategory'],

    '/api/products/delete' => [$bookController, 'deleteProduct'],

    '/api/users/add' => [$userController, 'addUser'],
    '/api/users/toggle-status' => [$userController, 'toggleUserStatus'],
    '/api/users/update' => [$userController, 'updateUser'],

    '/admin/login' => [$adminController, 'login'],
    '/admin/dashboard' => [$adminController, 'dashboard'],
    '/admin/products' => [$adminController, 'products'],
    '/admin/products/add' => [$adminController, 'addProduct'],
    '/admin/products/product-detail' => [$adminController, 'viewProduct'],
    '/admin/categories' => [$adminController, 'categories'],
    '/admin/categories/add' => [$adminController, 'addCategory'],
    '/admin/categories/category' => [$adminController, 'viewCategory'],
    '/admin/orders' => [$adminController, 'orders'],
    '/admin/orders/order-detail' => [$adminController, 'viewOrder'],
    '/admin/users' => [$adminController, 'users'],
    '/admin/users/add' => [$adminController, 'addUser'],
    '/admin/users/user-info' => [$adminController, 'viewUser'],
    '/admin/top-customers' => [$adminController, 'topCustomers'],
    '/admin/promos/promo' => [$adminController, 'viewPromo'],

    '/' => [$clientController, 'index'],
    '/index' => [$clientController, 'index'],
    '/cart' => [$clientController, 'cart'],
    '/cart/checkout' => [$clientController, 'checkout'],
    '/my-account/order-history' => [$clientController, 'orderHistory'],
    '/my-account/order-history/order-detail' => [$clientController, 'orderDetail'],
    '/about-us' => [$clientController, 'aboutUs'],
    '/contact-us' => [$clientController, 'contactUs'],
    '/api/contact' => [$clientController, 'submitContactMessage'],
    '/my-account' => [$clientController, 'myAccount'],
    '/my-account/promos' => [$clientController, 'myPromos'],
    '/my-account/update' => [$userController, 'updateUserInfo']
];

if ($requestUri === '/sync-cart' && $requestMethod === 'POST') {
    $clientController->syncCart();
    exit;
}

if (isset($routes[$requestUri])) {
    call_user_func($routes[$requestUri]);
    exit;
}

if (str_starts_with($requestUri, '/admin')) {
    $adminController->notFound();
} elseif (str_starts_with($requestUri, '/shop')) {
    $clientController->shop();
} else {
    $clientController->notFound();
}