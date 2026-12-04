<?php

require_once ROOT_PATH . '/app/models/Category.php';
require_once ROOT_PATH . '/app/models/Book.php';
require_once ROOT_PATH . '/app/models/MockBookData.php';
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/PaymentMethod.php';
require_once ROOT_PATH . '/app/controllers/BookController.php';

class ClientController extends BaseController
{
    private $data = [];
    private $categoryModel;
    private $bookController;
    private $userModel;
    private $orderModel;
    private $paymentMethodModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->bookController = new BookController();
        $this->userModel = new User();
        $this->orderModel = new Order();
        $this->paymentMethodModel = new PaymentMethod();
    }

    private function isAdminLoggedIn(): bool
    {
        return !empty($_SESSION['UserID'])
            && ($_SESSION['Role'] ?? '') === 'admin';
    }

    public function index()
    {
        $this->data['bestSellerBooks'] =
            $this->bookController->getTopBestSellingBooks(4);

        $this->renderView('home', 'RakiBookery');
    }

    public function shop()
    {
        $this->renderView('shop', 'Cửa hàng', true, true, [
            ['title' => 'Cửa hàng', 'url' => '/shop']
        ]);
    }

    public function productDetail()
    {
        $this->data['book'] =
            $this->bookController->getAvailableBookById($_GET['id']);

        if (!$this->data['book']) {
            $this->notFound();
            return;
        }

        // THÊM MỚI: Lấy danh sách thể loại bổ sung để hiển thị trên trang chi tiết sách
        $bookId = (int) $this->data['book']['BookID'];
        $bookModel = new Book();
        $this->data['bookExtraCategories'] = $bookModel->getExtraCategories($bookId);

        $this->renderView(
            'product-detail',
            'Sách ' . $this->data['book']['Name'],
            true,
            false,
            [
                ['title' => 'Cửa hàng', 'url' => '/shop'],
                [
                    'title' => 'Sách ' . $this->data['book']['Name'],
                    'url' => '#'
                ]
            ]
        );
    }

    public function cart()
    {
        $this->renderView('cart', 'Giỏ hàng', true, false, [
            ['title' => 'Giỏ hàng', 'url' => '/cart']
        ]);
    }

    public function checkout()
    {
        $this->checkLogin();

        $this->data['user'] =
            $this->userModel->getUserById($_SESSION['UserID']);

        $this->data['payment_methods'] =
            $this->paymentMethodModel->getAllPaymentMethods();

        $this->renderView('checkout', 'Thanh toán', true, false, [
            ['title' => 'Giỏ hàng', 'url' => '/cart'],
            [
                'title' => 'Thanh toán',
                'url' => '/cart/checkout'
            ]
        ]);
    }

    public function orderHistory()
    {
        $this->checkLogin();

        $this->data['orders'] =
            $this->orderModel->getFilteredOrdersOfCustomer(
                $_SESSION['UserID']
            );

        $this->renderView(
            'order-history',
            'Lịch sử đơn hàng',
            true,
            false,
            [
                ['title' => 'Tài khoản', 'url' => '/my-account'],
                [
                    'title' => 'Lịch sử đơn hàng',
                    'url' => '/my-account/order-history'
                ]
            ]
        );
    }

    public function orderDetail()
    {
        $this->checkLogin();

        $this->data['order'] = $this->orderModel->getOrderById(
            $_GET['id'],
            $_SESSION['UserID']
        );

        if (!$this->data['order']) {
            $this->notFound();
            return;
        }

        $this->renderView(
            'order-detail',
            'Chi tiết đơn hàng',
            true,
            false,
            [
                ['title' => 'Tài khoản', 'url' => '/my-account'],
                [
                    'title' => 'Lịch sử đơn hàng',
                    'url' => '/my-account/order-history'
                ],
                [
                    'title' => 'Chi tiết đơn hàng',
                    'url' => '#'
                ]
            ]
        );
    }

    public function myAccount()
    {
        $this->checkLogin();

        $this->data['user'] =
            $this->userModel->getUserById($_SESSION['UserID']);

        $this->renderView(
            'my-account',
            'Tài khoản của tôi',
            true,
            false,
            [
                ['title' => 'Tài khoản', 'url' => '/my-account']
            ]
        );
    }

    public function myPromos()
    {
        $this->checkLogin();

        require_once ROOT_PATH . '/app/models/Promo.php';
        $promoModel = new Promo();
        $this->data['promos'] = $promoModel->getAvailablePromosForUser((int) $_SESSION['UserID']);

        $this->renderView(
            'my-promos',
            'Khuyến mãi của tôi',
            true,
            false,
            [
                ['title' => 'Tài khoản', 'url' => '/my-account'],
                ['title' => 'Khuyến mãi của tôi', 'url' => '/my-account/promos']
            ]
        );
    }

    public function aboutUs()
    {
        $this->renderView('about-us', 'Giới thiệu', true, true, [
            ['title' => 'Giới thiệu', 'url' => '/about-us']
        ]);
    }

    public function contactUs()
    {
        $this->renderView('contact-us', 'Liên hệ', true, true, [
            ['title' => 'Liên hệ', 'url' => '/contact-us']
        ]);
    }

    public function notFound()
    {
        http_response_code(404);

        // Hiển thị trang 404 dành cho admin và giữ phiên đăng nhập.
        if ($this->isAdminLoggedIn()) {
            include ROOT_PATH . '/app/views/admin/error/404.php';
            return;
        }

        $this->renderView(
            '../error/404',
            '404 - Trang không tìm thấy',
            false,
            false,
            [
                ['title' => 'Lỗi 404', 'url' => '#']
            ]
        );
    }

    private function checkLogin(): void
    {
        // Điều hướng admin về khu vực quản trị.
        if ($this->isAdminLoggedIn()) {
            $this->redirect('/admin/dashboard');
        }

        if (!isset($_SESSION['UserID'])) {
            $this->redirect('/');
        }
    }

    public function syncCart()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->responseJson([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
            return;
        }

        $data = $this->getRequestData();

        if (!isset($data['cart']) || !is_array($data['cart'])) {
            $this->responseJson([
                'success' => false,
                'message' => 'Invalid cart data'
            ]);
            return;
        }

        $bookModel = new Book();
        $validatedCart = [];

        foreach ($data['cart'] as $item) {
            $productId = isset($item['product_id'])
                ? (int) $item['product_id']
                : 0;

            $quantity = isset($item['quantity'])
                ? (int) $item['quantity']
                : 0;

            if ($productId <= 0 || $quantity <= 0) {
                continue;
            }

            // Xác thực thông tin sản phẩm từ database.
            $book = $bookModel->getAvailableBookById($productId);

            if (!$book) {
                continue;
            }

            $validatedCart[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => (float) $book['Price']
            ];
        }

        $_SESSION['cart'] = $validatedCart;

        $this->responseJson([
            'success' => true,
            'message' => 'Cart synced to session'
        ]);
    }

    private function presignBooks(array &$books): void
    {
        foreach ($books as &$book) {
            if (!empty($book['ImageURL'])) {
                $book['ImageURL'] = s3_url($book['ImageURL']);
            }
        }
    }

    private function presignBook(array &$book): void
    {
        if (!empty($book['ImageURL'])) {
            $book['ImageURL'] = s3_url($book['ImageURL']);
        }
    }

    private function renderView(
        $viewName,
        $page_title,
        $show_breadcrumb = false,
        $show_nav = true,
        $breadcrumbs = []
    ) {
        // Giữ phiên admin và điều hướng về Dashboard.
        if ($this->isAdminLoggedIn()) {
            $this->redirect('/admin/dashboard');
        }

        $this->data['categories'] =
            $this->categoryModel->getAll();

        $books = $this->bookController->getAllAvailableBooks();

        $this->presignBooks($books);

        $this->data['books'] = $books;

        if (!empty($this->data['bestSellerBooks'])) {
            $this->presignBooks($this->data['bestSellerBooks']);
        }

        if (
            !empty($this->data['book'])
            && is_array($this->data['book'])
            && isset($this->data['book']['BookID'])
        ) {
            $this->presignBook($this->data['book']);
        }

        extract($this->data);

        ob_start();

        include ROOT_PATH . "/app/views/client/{$viewName}.php";

        $content = ob_get_clean();

        include ROOT_PATH . '/app/views/client/index.php';
    }
}
