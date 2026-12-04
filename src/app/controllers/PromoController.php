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

    public function addPromo()
    {
        $this->requireAdmin();
        $this->requirePost();

        $promoData = $this->getRequestData();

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

        $promoData = $this->getRequestData();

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

        // If user is logged in, run full validation; otherwise basic check
        $userId = isset($_SESSION['UserID']) ? (int) $_SESSION['UserID'] : 0;

        if ($userId > 0) {
            $error = '';
            $promo = $this->promoModel->validatePromoForUser($code, $userId, $error);

            if ($promo) {
                $this->responseJson([
                    'success' => true,
                    'promo' => [
                        'id'         => $promo['PromoID'],
                        'name'       => $promo['Name'],
                        'discounted' => (int) $promo['Discounted'],
                    ]
                ]);
            } else {
                $this->responseJson(['success' => false, 'message' => $error]);
            }
        } else {
            // Fallback: basic check (no user context)
            $promo = $this->promoModel->getActivePromoByName($code);

            if ($promo) {
                $this->responseJson([
                    'success' => true,
                    'promo' => [
                        'id'         => $promo['PromoID'],
                        'name'       => $promo['Name'],
                        'discounted' => (int) $promo['Discounted'],
                    ]
                ]);
            } else {
                $this->responseJson(['success' => false, 'message' => 'Mã khuyến mãi không hợp lệ hoặc đã hết hạn.']);
            }
        }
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
