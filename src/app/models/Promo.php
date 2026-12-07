<?php
require_once __DIR__ . '/../../config/database.php';

class Promo
{
    /** Ngày hiệu lực của mã luôn tính theo giờ Việt Nam, bất kể múi giờ server. */
    public const TIMEZONE = 'Asia/Ho_Chi_Minh';

    private $conn;
    private $table = "promo";

    public function __construct()
    {
        try {
            $this->conn = Database::getInstance()->getConnection();
        } catch (PDOException $e) {
            error_log("Lỗi kết nối DB: " . $e->getMessage());
            die("Không thể kết nối đến cơ sở dữ liệu.");
        }
    }

    // ─── Đọc dữ liệu ──────────────────────────────────────────────────────────

    /**
     * Tất cả mã, kèm số liệu báo cáo từ các đơn chưa hủy:
     * ReportOrders (số đơn), ReportDiscount (tổng tiền đã giảm), ReportRevenue (doanh thu).
     */
    public function getAll()
    {
        try {
            $query = "SELECT p.*,
                             COALESCE(s.Orders, 0)        AS ReportOrders,
                             COALESCE(s.DiscountTotal, 0) AS ReportDiscount,
                             COALESCE(s.Revenue, 0)       AS ReportRevenue
                      FROM " . $this->table . " p
                      LEFT JOIN (
                          SELECT PromoID,
                                 COUNT(*) AS Orders,
                                 SUM(COALESCE(OriginalAmount, TotalAmount) - TotalAmount) AS DiscountTotal,
                                 SUM(TotalAmount) AS Revenue
                          FROM `order`
                          WHERE PromoID IS NOT NULL AND Status <> 'canceled'
                          GROUP BY PromoID
                      ) s ON s.PromoID = p.PromoID";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $promos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($promos as &$p) {
                $p['Label'] = self::describe($p);
            }
            unset($p);
            return $promos;
        } catch (PDOException $e) {
            error_log("Lỗi khi lấy tất cả khuyến mãi: " . $e->getMessage());
            return [];
        }
    }

    public function getPromoById($id)
    {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE PromoID = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi khi lấy khuyến mãi theo ID: " . $e->getMessage());
            return null;
        }
    }

    /** Số đơn (kể cả đã hủy) từng dùng mã. Dùng để khóa việc đổi loại giảm. */
    public function countOrdersUsingPromo(int $promoId): int
    {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM `order` WHERE PromoID = ?");
            $stmt->execute([$promoId]);
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("countOrdersUsingPromo error: " . $e->getMessage());
            return 0;
        }
    }

    // ─── Thêm / sửa / ẩn ──────────────────────────────────────────────────────

    /**
     * Chuẩn hóa dữ liệu form thành giá trị lưu DB.
     * Dữ liệu phải được PromoController::validatePromoInput kiểm tra trước.
     */
    private function normalizeInput(array $data, int $defaultStatus): array
    {
        $nullable = fn($key) => (isset($data[$key]) && $data[$key] !== '') ? $data[$key] : null;

        $discountType = ($data['DiscountType'] ?? 'percent') === 'fixed' ? 'fixed' : 'percent';

        return [
            'Name'            => trim((string) ($data['Name'] ?? '')),
            'Discounted'      => $data['Discounted'] ?? 0,
            'DiscountType'    => $discountType,
            // Giảm tối đa chỉ có nghĩa với mã %
            'MaxDiscount'     => $discountType === 'percent' ? $nullable('MaxDiscount') : null,
            'MinOrderAmount'  => $nullable('MinOrderAmount'),
            'DateCreated'     => $nullable('DateCreated') ?? self::today(),
            'Status'          => isset($data['Status']) ? (int) $data['Status'] : $defaultStatus,
            'Type'            => $data['Type'] ?? 'manual',
            'Scope'           => $data['Scope'] ?? 'public',
            'StartDate'       => $nullable('StartDate'),
            'ExpiryDate'      => $nullable('ExpiryDate'),
            'UsageLimit'      => $nullable('UsageLimit'),
            // Ô trống = không giới hạn; không gửi trường này = mặc định 1 lượt/người
            'PerUserLimit'    => array_key_exists('PerUserLimit', $data) ? $nullable('PerUserLimit') : 1,
            'MilestoneAmount' => $nullable('MilestoneAmount'),
        ];
    }

    public function addPromo($data)
    {
        $v = $this->normalizeInput($data, 1);
        if ($v['Name'] === '') {
            return false;
        }
        try {
            $columns = array_keys($v);
            $query = "INSERT INTO " . $this->table . " (" . implode(', ', $columns) . ")"
                . " VALUES (" . implode(', ', array_fill(0, count($columns), '?')) . ")";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute(array_values($v));
        } catch (PDOException $e) {
            error_log("Lỗi khi thêm khuyến mãi: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cập nhật mã và tăng Version. Checkout so sánh Version để phát hiện
     * mã bị sửa giữa lúc khách áp mã và lúc đặt hàng.
     */
    public function updatePromo($id, $data)
    {
        $v = $this->normalizeInput($data, 0);
        if ($v['Name'] === '') {
            return false;
        }
        try {
            $set = implode(', ', array_map(fn($c) => "$c = ?", array_keys($v)));
            $query = "UPDATE " . $this->table . " SET $set, Version = Version + 1 WHERE PromoID = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([...array_values($v), $id]);
        } catch (PDOException $e) {
            error_log("Lỗi khi cập nhật khuyến mãi: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id)
    {
        try {
            // Soft delete: chỉ đặt Status = 0, không xóa bản ghi
            $query = "UPDATE " . $this->table . " SET Status = 0 WHERE PromoID = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Lỗi khi ẩn khuyến mãi: " . $e->getMessage());
            return false;
        }
    }

    public function restore($id)
    {
        try {
            $query = "UPDATE " . $this->table . " SET Status = 1 WHERE PromoID = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Lỗi khi hiện khuyến mãi: " . $e->getMessage());
            return false;
        }
    }

    // Check if a promo name exists
    public function promoExists($name)
    {
        try {
            $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE Name = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([trim((string) $name)]);
            return (int) $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi kiểm tra tên khuyến mãi tồn tại: " . $e->getMessage());
            return false;
        }
    }

    // Check if a promo name exists for other promos (used when updating)
    public function promoExistsForOtherPromo($name, $id)
    {
        try {
            $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE Name = ? AND PromoID != ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([trim((string) $name), $id]);
            return (int) $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi kiểm tra tên khuyến mãi tồn tại: " . $e->getMessage());
            return false;
        }
    }

    // Lấy promo đang hoạt động theo tên (chỉ kiểm tra cơ bản, không có ngữ cảnh user)
    public function getActivePromoByName($name)
    {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE Name = ? AND Status = 1 LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$name]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            error_log("Lỗi lấy promo theo tên: " . $e->getMessage());
            return null;
        }
    }

    // ─── Quy tắc nghiệp vụ ────────────────────────────────────────────────────

    /** Ngày hôm nay theo giờ Việt Nam (Y-m-d). */
    public static function today(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone(self::TIMEZONE)))->format('Y-m-d');
    }

    private static function money($amount): string
    {
        return number_format((float) $amount, 0, ',', '.') . 'đ';
    }

    /** Mô tả ưu đãi ngắn gọn, ví dụ "Giảm 10% (tối đa 50.000đ)" hoặc "Giảm 50.000đ". */
    public static function describe(array $promo): string
    {
        if (($promo['DiscountType'] ?? 'percent') === 'fixed') {
            return 'Giảm ' . self::money($promo['Discounted']);
        }
        $pct = rtrim(rtrim(number_format((float) $promo['Discounted'], 2, '.', ''), '0'), '.');
        $label = 'Giảm ' . $pct . '%';
        if (!empty($promo['MaxDiscount'])) {
            $label .= ' (tối đa ' . self::money($promo['MaxDiscount']) . ')';
        }
        return $label;
    }

    /**
     * Số tiền được giảm cho một đơn, đã làm tròn tới đồng và không vượt quá tổng đơn.
     * Dùng chung cho COD, PayPal và màn hình checkout để mọi nơi ra cùng một số.
     */
    public static function calculateDiscount(array $promo, float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }
        if (($promo['DiscountType'] ?? 'percent') === 'fixed') {
            $discount = (float) $promo['Discounted'];
        } else {
            $discount = $subtotal * (float) $promo['Discounted'] / 100;
            if (!empty($promo['MaxDiscount'])) {
                $discount = min($discount, (float) $promo['MaxDiscount']);
            }
        }
        return round(min($discount, $subtotal), 0);
    }

    /** Số đơn chưa hủy của user đã dùng mã. Đơn hủy trả lại lượt cho user. */
    private function countUserUsage(int $userId, int $promoId): int
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM `order` WHERE UserID = ? AND PromoID = ? AND Status <> 'canceled'"
        );
        $stmt->execute([$userId, $promoId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Kiểm tra mọi điều kiện của mã cho một user.
     * $subtotal = null thì bỏ qua điều kiện đơn tối thiểu.
     * Trả về null nếu hợp lệ, hoặc ['code' => ..., 'message' => ...].
     *
     * @throws PDOException
     */
    private function eligibilityError(array $promo, int $userId, ?float $subtotal): ?array
    {
        $today = self::today();

        if ((int) $promo['Status'] !== 1) {
            return ['code' => 'inactive', 'message' => 'Mã khuyến mãi không hợp lệ hoặc đã bị vô hiệu hóa.'];
        }
        if (!empty($promo['StartDate']) && $promo['StartDate'] > $today) {
            return ['code' => 'not_started', 'message' => 'Mã khuyến mãi chỉ áp dụng từ ngày '
                . date('d/m/Y', strtotime($promo['StartDate'])) . '.'];
        }
        if (!empty($promo['ExpiryDate']) && $promo['ExpiryDate'] < $today) {
            return ['code' => 'expired', 'message' => 'Mã khuyến mãi đã hết hạn.'];
        }
        if ($promo['UsageLimit'] !== null && (int) $promo['UsedCount'] >= (int) $promo['UsageLimit']) {
            return ['code' => 'limit_reached', 'message' => 'Mã khuyến mãi đã hết lượt sử dụng.'];
        }
        if ($promo['Scope'] === 'personal') {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM user_promo WHERE UserID = ? AND PromoID = ?");
            $stmt->execute([$userId, (int) $promo['PromoID']]);
            if ((int) $stmt->fetchColumn() === 0) {
                return ['code' => 'not_assigned', 'message' => 'Mã khuyến mãi này không dành cho bạn.'];
            }
        }
        if ($promo['PerUserLimit'] !== null
            && $this->countUserUsage($userId, (int) $promo['PromoID']) >= (int) $promo['PerUserLimit']) {
            return ['code' => 'already_used', 'message' => (int) $promo['PerUserLimit'] === 1
                ? 'Bạn đã sử dụng mã khuyến mãi này rồi.'
                : 'Bạn đã dùng hết ' . (int) $promo['PerUserLimit'] . ' lượt của mã khuyến mãi này.'];
        }
        if ($subtotal !== null && !empty($promo['MinOrderAmount']) && $subtotal < (float) $promo['MinOrderAmount']) {
            return ['code' => 'min_order', 'message' => 'Đơn hàng cần tối thiểu '
                . self::money($promo['MinOrderAmount']) . ' để dùng mã này.'];
        }
        return null;
    }

    /**
     * Kiểm tra mã khi khách áp mã hoặc trước khi tạo đơn (không khóa).
     * Trả về dòng promo nếu hợp lệ, hoặc null và gán $error.
     */
    public function validatePromoForUser(string $code, int $userId, string &$error = '', ?float $subtotal = null): ?array
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE Name = ? LIMIT 1");
            $stmt->execute([trim($code)]);
            $promo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$promo) {
                $error = 'Mã khuyến mãi không hợp lệ hoặc đã bị vô hiệu hóa.';
                return null;
            }
            $problem = $this->eligibilityError($promo, $userId, $subtotal);
            if ($problem !== null) {
                $error = $problem['message'];
                return null;
            }
            return $promo;
        } catch (PDOException $e) {
            error_log("validatePromoForUser error: " . $e->getMessage());
            $error = 'Có lỗi xảy ra khi kiểm tra mã khuyến mãi.';
            return null;
        }
    }

    /**
     * Giữ một lượt dùng mã cho đơn hàng đang tạo và trả về dòng promo đã khóa.
     *
     * BẮT BUỘC gọi trong transaction tạo đơn, TRƯỚC mọi câu đọc khác của
     * transaction đó. Nếu đơn rollback thì lượt dùng cũng được hoàn lại.
     *
     * SELECT ... FOR UPDATE khóa dòng promo: các đơn dùng cùng mã và lệnh
     * sửa mã của admin phải xếp hàng tại đây, nên không vượt giới hạn lượt
     * và không có đơn nào dùng nửa điều kiện cũ, nửa điều kiện mới.
     *
     * @param int|null   $expectedVersion Version khách đã thấy khi áp mã. Khác Version hiện tại
     *                                    thì từ chối. null = giữ điều kiện đã chốt (PayPal capture).
     * @param float|null $subtotal        Tạm tính để kiểm tra đơn tối thiểu. null = bỏ qua.
     * @throws RuntimeException với thông báo hiển thị được cho người dùng.
     */
    public function claimPromoForOrder(int $promoId, int $userId, ?int $expectedVersion, ?float $subtotal): array
    {
        if (!$this->conn->inTransaction()) {
            throw new RuntimeException('claimPromoForOrder phải được gọi trong transaction.');
        }

        try {
            $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE PromoID = ? FOR UPDATE");
            $stmt->execute([$promoId]);
            $promo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$promo) {
                throw new RuntimeException('Mã khuyến mãi không hợp lệ hoặc đã bị vô hiệu hóa.');
            }
            if ($expectedVersion !== null && (int) $promo['Version'] !== $expectedVersion) {
                throw new RuntimeException('Mã khuyến mãi vừa được cập nhật. Vui lòng xóa mã và áp dụng lại để xem ưu đãi mới.');
            }

            // Các câu đọc thường trong eligibilityError chạy sau khi đã giữ khóa,
            // nên snapshot của transaction thấy được đơn vừa commit của giao dịch trước.
            $problem = $this->eligibilityError($promo, $userId, $subtotal);
            if ($problem !== null) {
                throw new RuntimeException($problem['message']);
            }

            $stmtInc = $this->conn->prepare(
                "UPDATE " . $this->table . " SET UsedCount = UsedCount + 1
                 WHERE PromoID = ? AND (UsageLimit IS NULL OR UsedCount < UsageLimit)"
            );
            $stmtInc->execute([$promoId]);
            if ($stmtInc->rowCount() !== 1) {
                throw new RuntimeException('Mã khuyến mãi đã hết lượt sử dụng.');
            }

            // Mã public thường không có dòng user_promo: 0 dòng bị ảnh hưởng là bình thường.
            $stmtMark = $this->conn->prepare(
                "UPDATE user_promo SET IsUsed = 1, UsedAt = NOW()
                 WHERE UserID = ? AND PromoID = ? AND IsUsed = 0"
            );
            $stmtMark->execute([$userId, $promoId]);

            return $promo;
        } catch (PDOException $e) {
            error_log("claimPromoForOrder error: " . $e->getMessage());
            throw new RuntimeException('Có lỗi xảy ra khi áp dụng mã khuyến mãi. Vui lòng thử lại.');
        }
    }

    /**
     * Trả lại lượt dùng khi đơn bị hủy: giảm UsedCount và bỏ đánh dấu IsUsed.
     * Gọi trong cùng transaction với lệnh đổi trạng thái đơn sang 'canceled'.
     *
     * @throws PDOException
     */
    public function releasePromoForCanceledOrder(int $promoId, int $userId): void
    {
        $stmt = $this->conn->prepare(
            "UPDATE " . $this->table . " SET UsedCount = GREATEST(UsedCount - 1, 0) WHERE PromoID = ?"
        );
        $stmt->execute([$promoId]);

        $stmtMark = $this->conn->prepare(
            "UPDATE user_promo SET IsUsed = 0, UsedAt = NULL WHERE UserID = ? AND PromoID = ?"
        );
        $stmtMark->execute([$userId, $promoId]);
    }

    /**
     * Assign a personal promo to a user (insert into user_promo, ignore duplicate).
     */
    public function assignPromoToUser(int $userId, int $promoId): bool
    {
        try {
            $stmt = $this->conn->prepare(
                "INSERT IGNORE INTO user_promo (UserID, PromoID) VALUES (?, ?)"
            );
            return $stmt->execute([$userId, $promoId]);
        } catch (PDOException $e) {
            error_log("assignPromoToUser error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Tất cả mã user nhìn thấy (public + personal được gán), kèm:
     * available, reason, Label, UserUsedCount, UserRemaining (null = không giới hạn).
     */
    public function getAvailablePromosForUser(int $userId): array
    {
        try {
            $stmtPub = $this->conn->prepare(
                "SELECT p.*, 'public' AS source
                 FROM " . $this->table . " p
                 WHERE p.Scope = 'public' AND p.Status = 1"
            );
            $stmtPub->execute();
            $publicPromos = $stmtPub->fetchAll(PDO::FETCH_ASSOC);

            $stmtPers = $this->conn->prepare(
                "SELECT p.*, 'personal' AS source
                 FROM " . $this->table . " p
                 JOIN user_promo up ON up.PromoID = p.PromoID
                 WHERE up.UserID = ? AND p.Status = 1"
            );
            $stmtPers->execute([$userId]);
            $personalPromos = $stmtPers->fetchAll(PDO::FETCH_ASSOC);

            // Merge, deduplicate by PromoID (personal takes precedence)
            $merged = [];
            foreach ($personalPromos as $p) {
                $merged[$p['PromoID']] = $p;
            }
            foreach ($publicPromos as $p) {
                if (!isset($merged[$p['PromoID']])) {
                    $merged[$p['PromoID']] = $p;
                }
            }

            foreach ($merged as &$p) {
                $problem = $this->eligibilityError($p, $userId, null);
                $used    = $this->countUserUsage($userId, (int) $p['PromoID']);

                $p['available']     = $problem === null;
                $p['reason']        = $problem['code'] ?? '';
                $p['Label']         = self::describe($p);
                $p['UserUsedCount'] = $used;
                $p['UserRemaining'] = $p['PerUserLimit'] === null
                    ? null
                    : max(0, (int) $p['PerUserLimit'] - $used);
            }
            unset($p);

            return array_values($merged);
        } catch (PDOException $e) {
            error_log("getAvailablePromosForUser error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * After an order reaches delivered_success, check if any auto_milestone
     * promo threshold is crossed and grant it to the user (insert into user_promo).
     */
    public function checkAndGrantMilestone(int $userId): void
    {
        try {
            // Total spend across all delivered_success orders
            $stmtTotal = $this->conn->prepare(
                "SELECT COALESCE(SUM(OriginalAmount), 0) FROM `order`
                 WHERE UserID = ? AND Status = 'delivered_success'"
            );
            $stmtTotal->execute([$userId]);
            $totalSpent = (float) $stmtTotal->fetchColumn();

            // Find all active auto_milestone promos whose threshold is met
            $stmtMilestone = $this->conn->prepare(
                "SELECT * FROM " . $this->table
                . " WHERE Type = 'auto_milestone' AND Status = 1"
                . "   AND MilestoneAmount IS NOT NULL"
                . "   AND MilestoneAmount <= ?"
            );
            $stmtMilestone->execute([$totalSpent]);
            $milestones = $stmtMilestone->fetchAll(PDO::FETCH_ASSOC);

            foreach ($milestones as $promo) {
                // Grant only if not already assigned
                $this->assignPromoToUser($userId, (int) $promo['PromoID']);
            }
        } catch (PDOException $e) {
            error_log("checkAndGrantMilestone error: " . $e->getMessage());
        }
    }
}
