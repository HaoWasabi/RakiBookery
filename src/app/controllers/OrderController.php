<?php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Address.php';
require_once __DIR__ . '/../models/PaymentMethod.php';
require_once __DIR__ . '/../models/OrderDetail.php';
require_once __DIR__ . '/../models/Promo.php';
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/SnsService.php';

class OrderController extends BaseController
{
    private $orderModel;
    private $addressModel;
    private $paymentMethodModel;
    private $orderDetailModel;
    private $promoModel;
    private $snsService;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->addressModel = new Address();
        $this->paymentMethodModel = new PaymentMethod();
        $this->orderDetailModel = new OrderDetail();
        $this->promoModel = new Promo();
        $this->snsService = new SnsService();
    }

    public function index()
    {
        $orders = $this->orderModel->getAllOrders();
    }

    public function updateOrderDetails()
    {
        $this->requireAdmin();
        $this->requirePost();

        $data = $this->getRequestData();
        $orderId = filter_var($data['orderId'] ?? null, FILTER_VALIDATE_INT);
        $fields = ['customerName', 'phone', 'address', 'ward', 'district', 'city'];
        $values = [];

        if (!$orderId || $orderId < 1) {
            $this->responseJson(['success' => false, 'message' => 'Mã đơn hàng không hợp lệ.'], 400);
        }

        foreach ($fields as $field) {
            $values[$field] = trim((string)($data[$field] ?? ''));
            if ($values[$field] === '') {
                $this->responseJson(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin bắt buộc.'], 400);
            }
        }

        $length = function ($value) {
            return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
        };
        if ($length($values['customerName']) > 100 || $length($values['phone']) > 20 ||
            $length($values['address']) > 255 || $length($values['ward']) > 100 ||
            $length($values['district']) > 100 || $length($values['city']) > 100) {
            $this->responseJson(['success' => false, 'message' => 'Một hoặc nhiều trường vượt quá độ dài cho phép.'], 400);
        }

        $result = $this->orderModel->updateOrderCustomerAndAddress($orderId, $values);
        if (!$result) {
            $this->responseJson([
                'success' => false,
                'message' => 'Không thể cập nhật. Đơn hàng có thể không tồn tại hoặc không còn ở trạng thái Chờ xác nhận/Chờ giao.'
            ], 409);
        }

        $this->responseJson([
            'success' => true,
            'message' => 'Đã cập nhật thông tin khách hàng và địa chỉ giao hàng.'
        ]);
    }

    public function cancelOrder()
    {
        $this->requireLogin();
        $this->requirePost();

        $data = $this->getRequestData();
        $orderId = intval($data['orderId'] ?? 0);
        $userId  = $_SESSION['UserID'];

        if (!$orderId) {
            $this->responseJson(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
            return;
        }

        // Kiểm tra trạng thái hiện tại trước khi thực hiện
        $order = $this->orderModel->getOrderById($orderId);
        if (!$order || (int)$order['UserID'] !== (int)$userId) {
            $this->responseJson(['success' => false, 'message' => 'Đơn hàng không tồn tại hoặc không thuộc về bạn.']);
            return;
        }

        if ($order['Status'] !== 'pending') {
            $this->responseJson(['success' => false, 'message' => 'Đơn hàng đã được xác nhận, không thể hủy.']);
            return;
        }

        $result = $this->orderModel->updateOrderStatus($orderId, 'canceled', $userId);

        if ($result) {
            $this->responseJson(['success' => true, 'message' => 'Hủy đơn hàng thành công']);
        } else {
            $this->responseJson(['success' => false, 'message' => 'Hủy đơn hàng thất bại. Vui lòng thử lại.']);
        }
    }

    public function updateStatus()
    {
        $this->requireAdmin();
        $this->requirePost();

        $data = $this->getRequestData();
        $orderId = $data['orderId'] ?? '';
        $status = $data['status'] ?? '';

        if (!$orderId || !$status) {
            $this->responseJson([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ'
            ]);
            return;
        }

        $result = $this->orderModel->updateOrderStatus($orderId, $status);

        if ($result) {
            $this->snsService->notifyStatusChanged($orderId, $status);

            // Trigger milestone grant when an order is delivered successfully
            if ($status === 'delivered_success') {
                $order = $this->orderModel->getOrderById($orderId);
                if ($order && !empty($order['UserID'])) {
                    $this->promoModel->checkAndGrantMilestone((int) $order['UserID']);
                }
            }

            $this->responseJson([
                'success' => true,
                'message' => 'Cập nhật trạng thái đơn hàng thành công'
            ]);
        } else {
            $this->responseJson([
                'success' => false,
                'message' => 'Cập nhật trạng thái đơn hàng thất bại'
            ]);
        }
    }

    public function filterOrders()
    {
        $status = $_GET['status'] ?? null;
        $startDate = $_GET['startDate'] ?? null;
        $endDate = $_GET['endDate'] ?? null;
        $city = $_GET['city'] ?? null;
        $district = $_GET['district'] ?? null;
        $orders = $this->orderModel->filterOrders($status, $startDate, $endDate, $city, $district);
        return $orders;
    }

    public function getOrderDetailById()
    {
        $orderId = intval($_GET['orderId']);
        $orderData = $this->orderModel->getOrderById($orderId);
        return $orderData;
    }

    public function processCheckout()
    {
        if (!isset($_SESSION['UserID']) || empty($_SESSION['cart'])) {
            if (empty($_SESSION['cart'])) {
                $this->responseJson(['success' => false, 'message' => 'Vui lòng thêm sản phẩm vào giỏ hàng']);
                return;
            }
            $this->responseJson(['success' => false, 'message' => 'Vui lòng đăng nhập và thêm sản phẩm vào giỏ hàng']);
            return;
        }

        $userId = $_SESSION['UserID'];
        $addressId = 0;
        $paymentMethodId = $_POST['payment_method_id'];

        if (!empty($_POST['new_address'])) {
            $Address = trim($_POST['new_address']);
            $HouseNumberGroup = trim($_POST['new_house_group'] ?? '');
            $Ward = trim($_POST['new_ward'] ?? '');
            $addressLevel = ($_POST['address_level'] ?? '2_level') === '3_level' ? '3_level' : '2_level';
            $District = $addressLevel === '3_level' ? trim($_POST['new_district'] ?? '') : '';
            $City = trim($_POST['new_city'] ?? '');

            // Địa chỉ mới phải đầy đủ, nếu không đơn sẽ không có nơi giao hàng.
            if ($Address === '' || $HouseNumberGroup === '' || $Ward === '' || $City === ''
                || ($addressLevel === '3_level' && $District === '')) {
                $this->responseJson(['success' => false, 'message' => 'Vui lòng nhập đầy đủ địa chỉ giao hàng.']);
                return;
            }

            $Latitude = (isset($_POST['latitude']) && $_POST['latitude'] !== '' && is_numeric($_POST['latitude']))
                ? (float) $_POST['latitude']
                : null;
            $Longitude = (isset($_POST['longitude']) && $_POST['longitude'] !== '' && is_numeric($_POST['longitude']))
                ? (float) $_POST['longitude']
                : null;

            $addressId = $this->addressModel->create(
                $Address,
                $City,
                $District,
                $Ward,
                $addressLevel,
                $Latitude,
                $Longitude,
                $HouseNumberGroup !== '' ? $HouseNumberGroup : null
            );
        } else {
            $addressId = (int) ($_POST['address_id'] ?? 0);
        }

        // Chặn đơn không có địa chỉ hợp lệ (thiếu, bằng 0 hoặc không tồn tại trong DB).
        if (!$addressId || !$this->addressModel->getById($addressId)) {
            $this->responseJson(['success' => false, 'message' => 'Vui lòng nhập địa chỉ giao hàng.']);
            return;
        }

        require_once __DIR__ . '/../models/Book.php';
        $bookModel = new Book();
        $recalculatedCart = [];

        foreach ($_SESSION['cart'] as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $quantity  = (int) ($item['quantity']   ?? 0);
            if ($productId <= 0 || $quantity <= 0) continue;

            $book = $bookModel->getAvailableBookById($productId);
            if (!$book) {
                $this->responseJson(['success' => false, 'message' => 'Sản phẩm không còn bán: ID ' . $productId]);
                return;
            }

            if ($book['Stock'] < $quantity) {
                $this->responseJson(['success' => false, 'message' => 'Sản phẩm "' . $book['Name'] . '" chỉ còn ' . $book['Stock'] . ' cuốn trong kho.']);
                return;
            }

            $recalculatedCart[] = [
                'product_id' => $productId,
                'quantity'   => $quantity,
                'price'      => (float) $book['Price'],
            ];
        }

        if (empty($recalculatedCart)) {
            $this->responseJson(['success' => false, 'message' => 'Giỏ hàng không hợp lệ.']);
            return;
        }

        $subtotal = array_reduce($recalculatedCart, function ($sum, $item) {
            return $sum + ($item['quantity'] * $item['price']);
        }, 0);

        $promoId = null;
        $promoCode = trim($_POST['promo_code'] ?? '');
        // Version mã khách đã thấy khi áp mã; thiếu thì coi như không khớp (0)
        $promoVersion = (int) ($_POST['promo_version'] ?? 0);
        $totalAmount = $subtotal;

        if (!empty($promoCode)) {
            $error = '';
            $promo = $this->promoModel->validatePromoForUser($promoCode, (int) $userId, $error, (float) $subtotal);
            if ($promo) {
                $promoId = $promo['PromoID'];
            } else {
                $this->responseJson(['success' => false, 'message' => $error ?: 'Mã khuyến mãi không hợp lệ hoặc đã hết hạn.']);
                return;
            }
        }

        $this->orderModel->beginTransaction();
        try {
            // Giữ lượt dùng mã trong cùng transaction: đơn rollback thì lượt cũng được hoàn.
            // Tiền giảm tính từ dòng promo đã khóa, nên khớp đúng điều kiện tại thời điểm đặt.
            if ($promoId) {
                $lockedPromo = $this->promoModel->claimPromoForOrder((int) $promoId, (int) $userId, $promoVersion, (float) $subtotal);
                $totalAmount = $subtotal - Promo::calculateDiscount($lockedPromo, (float) $subtotal);
            }

            $orderId = $this->orderModel->createOrder($userId, $totalAmount, $addressId, $paymentMethodId, $promoId, $subtotal);
            if (!$orderId) {
                throw new RuntimeException('Lỗi khi tạo đơn hàng.');
            }

            foreach ($recalculatedCart as $item) {
                if (!$bookModel->decrementStock($item['product_id'], $item['quantity'])) {
                    throw new RuntimeException('Sản phẩm ID ' . $item['product_id'] . ' không đủ tồn kho.');
                }

                $ok = $this->orderDetailModel->createOrderDetail($orderId, $item['product_id'], $item['quantity'], $item['price']);
                if (!$ok) {
                    throw new RuntimeException('Lỗi khi lưu chi tiết đơn hàng (sản phẩm ID ' . $item['product_id'] . ').');
                }
            }

            $this->orderModel->commit();
        } catch (RuntimeException $e) {
            $this->orderModel->rollBack();
            error_log('processCheckout transaction failed: ' . $e->getMessage());
            $this->responseJson(['success' => false, 'message' => $e->getMessage()]);
            return;
        }

        $this->snsService->notifyNewOrder($orderId, $totalAmount, 'COD');

        unset($_SESSION['cart']);

        $this->responseJson([
            'success' => true,
            'message' => 'Đặt hàng thành công',
            'orderId' => $orderId
        ]);
    }

    public function getOrdersByCustomerId()
    {
        $userId = isset($_GET['userId']) ? intval($_GET['userId']) : 0;
        if ($userId == 0) {
            die("Thiếu tham số đầu vào.");
        }

        $orders = $this->orderModel->getAllOrderOfCustomer($userId);
        return $orders;
    }

    public function getFilteredOrders()
    {
        $this->requireAdmin();
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';
        $city = isset($_GET['city']) ? $_GET['city'] : '';
        $district = isset($_GET['district']) ? $_GET['district'] : '';
        $paymentmethodID = isset($_GET['payment_method']) ? $_GET['payment_method'] : '';

        $orders = $this->orderModel->getFilteredOrders('', '', $paymentmethodID, $status, $startDate, $endDate, $city, $district);
        $paymentMethods = $this->paymentMethodModel->getAllPaymentMethods();

        $this->responseJson([
            'success' => true,
            'data' => [
                'orders' => $orders,
                'paymentMethods' => $paymentMethods
            ]
        ]);
    }

    public function getRecentOrders()
    {
        $this->requireAdmin();
        $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
        $recentOrders = $this->orderModel->getRecentOrders($limit);

        $this->responseJson([
            'success' => true,
            'data' => $recentOrders
        ]);
    }
}
