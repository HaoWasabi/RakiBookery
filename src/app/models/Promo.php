<?php
require_once __DIR__ . '/../../config/database.php';

class Promo
{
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

    public function getAll()
    {
        try {
            $query = "SELECT * FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    public function create($name, $discounted, $datecreated, $status = 1,
        $type = 'manual', $scope = 'public', $expiryDate = null,
        $usageLimit = null, $milestoneAmount = null)
    {
        try {
            $query = "INSERT INTO " . $this->table
                . " (Name, Discounted, DateCreated, Status, Type, Scope,"
                . "  ExpiryDate, UsageLimit, MilestoneAmount)"
                . " VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                $name, $discounted, $datecreated, $status,
                $type, $scope,
                $expiryDate ?: null,
                $usageLimit !== '' ? $usageLimit : null,
                $milestoneAmount !== '' ? $milestoneAmount : null
            ]);
        } catch (PDOException $e) {
            error_log("Lỗi khi tạo khuyến mãi: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $name, $discounted, $datecreated, $status,
        $type = 'manual', $scope = 'public', $expiryDate = null,
        $usageLimit = null, $milestoneAmount = null)
    {
        try {
            $query = "UPDATE " . $this->table
                . " SET Name = ?, Discounted = ?, DateCreated = ?, Status = ?,"
                . "     Type = ?, Scope = ?, ExpiryDate = ?,"
                . "     UsageLimit = ?, MilestoneAmount = ?"
                . " WHERE PromoID = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                $name, $discounted, $datecreated, $status,
                $type, $scope,
                $expiryDate ?: null,
                $usageLimit !== '' ? $usageLimit : null,
                $milestoneAmount !== '' ? $milestoneAmount : null,
                $id
            ]);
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

    public function addPromo($data)
    {
        try {
            $name           = $data['Name']            ?? '';
            $discounted     = $data['Discounted']      ?? '';
            $datecreated    = $data['DateCreated']      ?? '';
            $status         = isset($data['Status'])   ? (int) $data['Status'] : 1;
            $type           = $data['Type']            ?? 'manual';
            $scope          = $data['Scope']           ?? 'public';
            $expiryDate     = $data['ExpiryDate']      ?? null;
            $usageLimit     = $data['UsageLimit']      ?? null;
            $milestoneAmount = $data['MilestoneAmount'] ?? null;

            if (empty($name)) {
                return false;
            }

            return $this->create(
                $name, $discounted, $datecreated, $status,
                $type, $scope, $expiryDate, $usageLimit, $milestoneAmount
            );
        } catch (PDOException $e) {
            error_log("Lỗi khi thêm khuyến mãi: " . $e->getMessage());
            return false;
        }
    }

    public function updatePromo($id, $data)
    {
        try {
            $name           = $data['Name']            ?? '';
            $discounted     = $data['Discounted']      ?? '';
            $datecreated    = $data['DateCreated']      ?? '';
            $status         = isset($data['Status'])   ? (int) $data['Status'] : 0;
            $type           = $data['Type']            ?? 'manual';
            $scope          = $data['Scope']           ?? 'public';
            $expiryDate     = $data['ExpiryDate']      ?? null;
            $usageLimit     = $data['UsageLimit']      ?? null;
            $milestoneAmount = $data['MilestoneAmount'] ?? null;

            if (empty($name)) {
                return false;
            }

            return $this->update(
                $id, $name, $discounted, $datecreated, $status,
                $type, $scope, $expiryDate, $usageLimit, $milestoneAmount
            );
        } catch (PDOException $e) {
            error_log("Lỗi khi cập nhật khuyến mãi: " . $e->getMessage());
            return false;
        }
    }

    // Check if a promo name exists
    public function promoExists($name)
    {
        try {
            $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE Name = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$name]);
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
            $stmt->execute([$name, $id]);
            return (int) $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi kiểm tra tên khuyến mãi tồn tại: " . $e->getMessage());
            return false;
        }
    }

    // Lấy promo đang hoạt động theo tên (dùng khi validate mã ở checkout)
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

    // ─── NEW METHODS ──────────────────────────────────────────────────────────

    /**
     * Check whether a user has already used a promo (via order history).
     */
    public function hasUserUsedPromo(int $userId, int $promoId): bool
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) FROM `order` WHERE UserID = ? AND PromoID = ?"
            );
            $stmt->execute([$userId, $promoId]);
            return (int) $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("hasUserUsedPromo error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Increment UsedCount after a promo is successfully used.
     */
    public function incrementUsedCount(int $promoId): bool
    {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE " . $this->table . " SET UsedCount = UsedCount + 1 WHERE PromoID = ?"
            );
            return $stmt->execute([$promoId]);
        } catch (PDOException $e) {
            error_log("incrementUsedCount error: " . $e->getMessage());
            return false;
        }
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
     * Mark user_promo row as used.
     */
    public function markUserPromoUsed(int $userId, int $promoId): bool
    {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE user_promo SET IsUsed = 1, UsedAt = NOW()
                 WHERE UserID = ? AND PromoID = ? AND IsUsed = 0"
            );
            return $stmt->execute([$userId, $promoId]);
        } catch (PDOException $e) {
            error_log("markUserPromoUsed error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Return all promos available to a user (public + personal), with
     * availability flag based on all 4 validation conditions.
     */
    public function getAvailablePromosForUser(int $userId): array
    {
        try {
            // Public promos (active)
            $stmtPub = $this->conn->prepare(
                "SELECT p.*,
                        'public' AS source,
                        NULL     AS up_IsUsed
                 FROM " . $this->table . " p
                 WHERE p.Scope = 'public'
                   AND p.Status = 1"
            );
            $stmtPub->execute();
            $publicPromos = $stmtPub->fetchAll(PDO::FETCH_ASSOC);

            // Personal promos assigned to this user
            $stmtPers = $this->conn->prepare(
                "SELECT p.*,
                        'personal' AS source,
                        up.IsUsed  AS up_IsUsed
                 FROM " . $this->table . " p
                 JOIN user_promo up ON up.PromoID = p.PromoID
                 WHERE up.UserID = ?
                   AND p.Status = 1"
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

            $today = date('Y-m-d');

            foreach ($merged as &$p) {
                $available = true;
                $reason    = '';

                // Condition 2: expiry
                if (!empty($p['ExpiryDate']) && $p['ExpiryDate'] < $today) {
                    $available = false;
                    $reason    = 'expired';
                }

                // Condition 3: usage limit
                if ($available && $p['UsageLimit'] !== null
                    && (int) $p['UsedCount'] >= (int) $p['UsageLimit']) {
                    $available = false;
                    $reason    = 'limit_reached';
                }

                // Condition 4: user already used this promo
                if ($available && $this->hasUserUsedPromo($userId, (int) $p['PromoID'])) {
                    $available = false;
                    $reason    = 'already_used';
                }

                $p['available'] = $available;
                $p['reason']    = $reason;
            }
            unset($p);

            return array_values($merged);
        } catch (PDOException $e) {
            error_log("getAvailablePromosForUser error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Full 4-condition validation for a promo code at checkout.
     * Returns the promo row on success, or null on failure (sets $error).
     */
    public function validatePromoForUser(string $code, int $userId, string &$error = ''): ?array
    {
        try {
            $stmt = $this->conn->prepare(
                "SELECT * FROM " . $this->table . " WHERE Name = ? AND Status = 1 LIMIT 1"
            );
            $stmt->execute([trim($code)]);
            $promo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$promo) {
                $error = 'Mã khuyến mãi không hợp lệ hoặc đã bị vô hiệu hóa.';
                return null;
            }

            // Condition 2: expiry
            if (!empty($promo['ExpiryDate']) && $promo['ExpiryDate'] < date('Y-m-d')) {
                $error = 'Mã khuyến mãi đã hết hạn.';
                return null;
            }

            // Condition 3: usage limit
            if ($promo['UsageLimit'] !== null
                && (int) $promo['UsedCount'] >= (int) $promo['UsageLimit']) {
                $error = 'Mã khuyến mãi đã hết lượt sử dụng.';
                return null;
            }

            // Condition 4: user already used
            if ($this->hasUserUsedPromo($userId, (int) $promo['PromoID'])) {
                $error = 'Bạn đã sử dụng mã khuyến mãi này rồi.';
                return null;
            }

            // For personal promos: user must be assigned
            if ($promo['Scope'] === 'personal') {
                $stmtChk = $this->conn->prepare(
                    "SELECT COUNT(*) FROM user_promo WHERE UserID = ? AND PromoID = ?"
                );
                $stmtChk->execute([$userId, (int) $promo['PromoID']]);
                if ((int) $stmtChk->fetchColumn() === 0) {
                    $error = 'Mã khuyến mãi này không dành cho bạn.';
                    return null;
                }
            }

            return $promo;
        } catch (PDOException $e) {
            error_log("validatePromoForUser error: " . $e->getMessage());
            $error = 'Có lỗi xảy ra khi kiểm tra mã khuyến mãi.';
            return null;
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
