<?php
require_once __DIR__ . '/../models/Promo.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../controllers/BaseController.php';

class PromoController extends BaseController
{
    private $promoModel;

    public function __construct()
    {
        $this->promoModel = new Promo();
    }

    /**
     * Kiểm tra dữ liệu form thêm/sửa mã phía server.
     * $existing = dòng promo hiện tại khi sửa (null khi thêm mới).
     * Trả về thông báo lỗi, hoặc null nếu hợp lệ.
     */
    private function validatePromoInput(array $data, ?array $existing = null): ?string
    {
        $blank = fn($key) => !isset($data[$key]) || $data[$key] === '';
        $isInt = fn($key) => filter_var($data[$key], FILTER_VALIDATE_INT) !== false;
        $isDate = function ($key) use ($data) {
            $d = DateTime::createFromFormat('Y-m-d', (string) $data[$key]);
            return $d && $d->format('Y-m-d') === $data[$key];
        };

        if (trim((string) ($data['Name'] ?? '')) === '') {
            return 'Vui lòng nhập tên mã khuyến mãi.';
        }

        $type = $data['DiscountType'] ?? 'percent';
        if (!in_array($type, ['percent', 'fixed'], true)) {
            return 'Loại giảm giá không hợp lệ.';
        }
        $value = $data['Discounted'] ?? null;
        if ($type === 'percent' && (!is_numeric($value) || (float) $value < 1 || (float) $value > 100)) {
            return 'Phần trăm giảm giá phải từ 1 đến 100';
        }
        if ($type === 'fixed' && (!is_numeric($value) || (float) $value < 1)) {
            return 'Số tiền giảm phải lớn hơn 0.';
        }
        if (!$blank('MaxDiscount') && (!is_numeric($data['MaxDiscount']) || (float) $data['MaxDiscount'] < 1)) {
            return 'Giảm tối đa phải lớn hơn 0, hoặc để trống.';
        }
        if (!$blank('MinOrderAmount') && (!is_numeric($data['MinOrderAmount']) || (float) $data['MinOrderAmount'] < 0)) {
            return 'Giá trị đơn tối thiểu không hợp lệ.';
        }
        if (!$blank('UsageLimit') && (!$isInt('UsageLimit') || (int) $data['UsageLimit'] < 1)) {
            return 'Giới hạn lượt dùng phải là số nguyên từ 1, hoặc để trống.';
        }
        if (!$blank('PerUserLimit') && (!$isInt('PerUserLimit') || (int) $data['PerUserLimit'] < 1)) {
            return 'Số lần mỗi người dùng phải là số nguyên từ 1, hoặc để trống.';
        }
        if (!$blank('StartDate') && !$isDate('StartDate')) {
            return 'Ngày bắt đầu không hợp lệ.';
        }
        if (!$blank('ExpiryDate') && !$isDate('ExpiryDate')) {
            return 'Ngày hết hạn không hợp lệ.';
        }
        if (!$blank('StartDate') && !$blank('ExpiryDate') && $data['StartDate'] > $data['ExpiryDate']) {
            return 'Ngày bắt đầu phải trước hoặc bằng ngày hết hạn.';
        }
        if (!in_array($data['Type'] ?? 'manual', ['manual', 'auto_milestone'], true)) {
            return 'Loại mã không hợp lệ.';
        }
        if (!in_array($data['Scope'] ?? 'public', ['public', 'personal'], true)) {
            return 'Phạm vi không hợp lệ.';
        }

        if ($existing !== null) {
            if (!$blank('UsageLimit') && (int) $data['UsageLimit'] < (int) $existing['UsedCount']) {
                return 'Giới hạn lượt dùng không được thấp hơn số lượt đã dùng (' . (int) $existing['UsedCount'] . ').';
            }
            if ($type !== ($existing['DiscountType'] ?? 'percent')
                && $this->promoModel->countOrdersUsingPromo((int) $existing['PromoID']) > 0) {
                return 'Mã đã có đơn hàng sử dụng nên không thể đổi loại giảm giá. Hãy tạo mã mới.';
            }
        }
        return null;
    }

    public function addPromo()
    {
        $this->requireAdmin();
        $this->requirePost();

        $promoData = $this->getRequestData() ?: [];

        $inputError = $this->validatePromoInput($promoData);
        if ($inputError !== null) {
            $this->responseJson(['success' => false, 'message' => $inputError]);
            return;
        }

        // Check if Promo name already exists
        if ($this->promoModel->promoExists($promoData['Name'])) {
            $this->responseJson([
                'success' => false,
                'message' => 'Tên khuyến mãi đã tồn tại trong hệ thống. Vui lòng nhập tên khác!'
            ]);
            return;
        }

        $result = $this->promoModel->addPromo($promoData);

        if ($result) {
            $this->responseJson([
                'success' => true,
                'message' => 'Thêm khuyến mãi thành công',
                'redirect' => '/admin/promos'
            ]);
        } else {
            $this->responseJson([
                'success' => false,
                'message' => 'Thêm khuyến mãi thất bại. Vui lòng thử lại sau.'
            ]);
        }
    }

    public function updatePromo()
    {
        $this->requireAdmin();
        $this->requirePost();

        $promoData = $this->getRequestData() ?: [];

        $existing = $this->promoModel->getPromoById((int) ($promoData['id'] ?? 0));
        if (!$existing) {
            $this->responseJson(['success' => false, 'message' => 'Khuyến mãi không tồn tại.']);
            return;
        }

        $inputError = $this->validatePromoInput($promoData, $existing);
        if ($inputError !== null) {
            $this->responseJson(['success' => false, 'message' => $inputError]);
            return;
        }

        // Check if Promo name already exists for other promos
        if ($this->promoModel->promoExistsForOtherPromo($promoData['Name'], $promoData['id'])) {
            $this->responseJson([
                'success' => false,
                'message' => 'Tên khuyến mãi đã tồn tại trong hệ thống. Vui lòng nhập tên khác!'
            ]);
            return;
        }

        $result = $this->promoModel->updatePromo($promoData['id'], $promoData);

        if ($result) {
            $this->responseJson([
                'success' => true,
                'message' => 'Cập nhật khuyến mãi thành công',
                'redirect' => '/admin/promos'
            ]);
        } else {
            $this->responseJson([
                'success' => false,
                'message' => 'Cập nhật khuyến mãi thất bại. Vui lòng thử lại sau.'
            ]);
        }
    }

    public function deletePromo()
    {
        $this->requireAdmin();
        $this->requirePost();

        $data = $this->getRequestData();
        $id = $data['id'] ?? null;

        if ($id === null) {
            $this->responseJson([
                'success' => false,
                'message' => 'Thiếu ID khuyến mãi.'
            ]);
            return;
        }

        if ($this->promoModel->delete($id)) {
            $this->responseJson([
                'success' => true,
                'message' => 'Đã ẩn khuyến mãi thành công.'
            ]);
        } else {
            $this->responseJson([
                'success' => false,
                'message' => 'Ẩn khuyến mãi thất bại. Vui lòng thử lại sau.'
            ]);
        }
    }

    public function restorePromo()
    {
        $this->requireAdmin();
        $this->requirePost();

        $data = $this->getRequestData();
        $id = $data['id'] ?? null;

        if ($id === null) {
            $this->responseJson([
                'success' => false,
                'message' => 'Thiếu ID khuyến mãi.'
            ]);
            return;
        }

        if ($this->promoModel->restore($id)) {
            $this->responseJson([
                'success' => true,
                'message' => 'Đã hiện khuyến mãi thành công.'
            ]);
        } else {
            $this->responseJson([
                'success' => false,
                'message' => 'Hiện khuyến mãi thất bại. Vui lòng thử lại sau.'
            ]);
        }
    }

    /**
     * POST /api/promos/validate
     * Full 4-condition validation (with user context).
     */
    public function validatePromo()
    {
        $data = $this->getRequestData();
        $code = trim($data['code'] ?? '');

        if (empty($code)) {
            $this->responseJson(['success' => false, 'message' => 'Vui lòng nhập mã khuyến mãi.']);
            return;
        }

        // Tạm tính do trình duyệt gửi chỉ dùng để HIỂN THỊ số tiền giảm.
        // Khi đặt hàng, server tính lại từ giá trong DB và kiểm tra lại mọi điều kiện.
        $subtotal = (isset($data['subtotal']) && is_numeric($data['subtotal']) && (float) $data['subtotal'] > 0)
            ? (float) $data['subtotal']
            : null;

        // If user is logged in, run full validation; otherwise basic check
        $userId = isset($_SESSION['UserID']) ? (int) $_SESSION['UserID'] : 0;

        if ($userId > 0) {
            $error = '';
            $promo = $this->promoModel->validatePromoForUser($code, $userId, $error, $subtotal);
        } else {
            // Fallback: basic check (no user context). Checkout vẫn bắt buộc đăng nhập.
            $promo = $this->promoModel->getActivePromoByName($code);
            $error = 'Mã khuyến mãi không hợp lệ hoặc đã hết hạn.';
        }

        if (!$promo) {
            $this->responseJson(['success' => false, 'message' => $error]);
            return;
        }

        $this->responseJson([
            'success' => true,
            'promo' => [
                'id'              => $promo['PromoID'],
                'name'            => $promo['Name'],
                // Gửi lại khi đặt hàng để phát hiện mã bị admin sửa trong lúc chờ
                'version'         => (int) $promo['Version'],
                'label'           => Promo::describe($promo),
                'discount_amount' => $subtotal !== null ? Promo::calculateDiscount($promo, $subtotal) : 0,
            ]
        ]);
    }

    public function getPromosData()
    {
        $this->requireAdmin();
        $promos = $this->promoModel->getAll();
        $this->responseJson([
            'success' => true,
            'promos'  => $promos
        ]);
    }

    /**
     * GET /api/promos/available
     * Returns all promos available to the currently logged-in user.
     */
    public function getAvailablePromosForUser()
    {
        $this->requireLogin();

        $userId = (int) $_SESSION['UserID'];
        $promos = $this->promoModel->getAvailablePromosForUser($userId);

        $this->responseJson([
            'success' => true,
            'promos'  => $promos
        ]);
    }

    /**
     * POST /api/promos/assign
     * Admin assigns a personal promo to a specific user.
     * Body: { userId: int, promoId: int }
     */
    public function assignPromoToUser()
    {
        $this->requireAdmin();
        $this->requirePost();

        $data    = $this->getRequestData();
        $userId  = filter_var($data['userId']  ?? null, FILTER_VALIDATE_INT);
        $promoId = filter_var($data['promoId'] ?? null, FILTER_VALIDATE_INT);

        if (!$userId || $userId < 1 || !$promoId || $promoId < 1) {
            $this->responseJson(['success' => false, 'message' => 'Dữ liệu không hợp lệ.'], 400);
            return;
        }

        // Verify promo is personal scope
        $promo = $this->promoModel->getPromoById($promoId);
        if (!$promo) {
            $this->responseJson(['success' => false, 'message' => 'Khuyến mãi không tồn tại.'], 404);
            return;
        }

        if ($promo['Scope'] !== 'personal') {
            $this->responseJson([
                'success' => false,
                'message' => 'Chỉ có thể gán mã khuyến mãi dạng personal.'
            ], 400);
            return;
        }

        $result = $this->promoModel->assignPromoToUser($userId, $promoId);

        if ($result) {
            $this->responseJson([
                'success' => true,
                'message' => 'Đã gán mã khuyến mãi cho người dùng thành công.'
            ]);
        } else {
            // INSERT IGNORE returns 0 rows when duplicate — treat as already assigned
            $this->responseJson([
                'success' => true,
                'message' => 'Người dùng đã được gán mã này trước đó.'
            ]);
        }
    }
}
