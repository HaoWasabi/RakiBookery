<?php
require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel
{
    public function getUserWithPassword($userId)
    {
        try {
            $stmt = $this->conn->prepare("SELECT UserID, Password FROM user WHERE UserID = ?");
            $stmt->execute([$userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            error_log('getUserWithPassword error: ' . $e->getMessage());
            return null;
        }
    }

    public function getUserById($userId)
    {
        try {
            $query = "SELECT u.UserID, u.Name, u.Email, u.Role, u.Phone, u.Status, 
                             a.AddressID, a.Address, a.HouseNumberGroup, a.City, a.District, a.Ward,
                             a.AddressLevel, a.Latitude, a.Longitude
                      FROM user u 
                      LEFT JOIN address a ON u.AddressID = a.AddressID 
                      WHERE u.UserID = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->execute([$userId]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                return $user;
            }

            return false;
        } catch (PDOException $e) {
            error_log("Lỗi lấy thông tin người dùng: " . $e->getMessage());
            return false;
        }
    }

    public function updateUser($userId, $userData)
    {
        try {
            $this->conn->beginTransaction();

            // Kiểm tra và cập nhật địa chỉ
            $addressId = null;

            if (
                isset($userData['Address']) ||
                isset($userData['HouseNumberGroup']) ||
                isset($userData['City']) ||
                isset($userData['District']) ||
                isset($userData['Ward']) ||
                isset($userData['AddressLevel']) ||
                isset($userData['Latitude']) ||
                isset($userData['Longitude'])
            ) {
                $addressLevel = $userData['AddressLevel'] ?? '2_level';
                $latitude = $userData['Latitude'] ?? null;
                $longitude = $userData['Longitude'] ?? null;

                // Lấy thông tin user hiện tại để kiểm tra AddressID
                $stmt = $this->conn->prepare("SELECT AddressID FROM user WHERE UserID = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && $user['AddressID']) {
                    // Cập nhật địa chỉ hiện có
                    $addressId = $user['AddressID'];
                    $stmt = $this->conn->prepare(
                        "UPDATE address 
                         SET Address = ?, HouseNumberGroup = ?, City = ?, District = ?, Ward = ?, AddressLevel = ?, Latitude = ?, Longitude = ? 
                         WHERE AddressID = ?"
                    );
                    $stmt->execute([
                        $userData['Address'] ?? null,
                        $userData['HouseNumberGroup'] ?? null,
                        $userData['City'] ?? null,
                        $userData['District'] ?? null,
                        $userData['Ward'] ?? null,
                        $addressLevel,
                        $latitude,
                        $longitude,
                        $addressId
                    ]);
                } else {
                    // Tạo địa chỉ mới
                    $stmt = $this->conn->prepare(
                        "INSERT INTO address (Address, HouseNumberGroup, City, District, Ward, AddressLevel, Latitude, Longitude) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    $stmt->execute([
                        $userData['Address'] ?? null,
                        $userData['HouseNumberGroup'] ?? null,
                        $userData['City'] ?? null,
                        $userData['District'] ?? null,
                        $userData['Ward'] ?? null,
                        $addressLevel,
                        $latitude,
                        $longitude
                    ]);
                    $addressId = $this->conn->lastInsertId();
                }
            }

            // Cập nhật thông tin người dùng
            $updateFields = [];
            $params = [];

            if (isset($userData['Name'])) {
                $updateFields[] = "Name = ?";
                $params[] = $userData['Name'];
            }

            if (isset($userData['Email'])) {
                $updateFields[] = "Email = ?";
                $params[] = $userData['Email'];
            }

            if (isset($userData['Phone'])) {
                $updateFields[] = "Phone = ?";
                $params[] = $userData['Phone'];
            }

            if (isset($userData['Password']) && !empty($userData['Password'])) {
                $updateFields[] = "Password = ?";
                $params[] = password_hash($userData['Password'], PASSWORD_BCRYPT);
            }

            if ($addressId) {
                $updateFields[] = "AddressID = ?";
                $params[] = $addressId;
            }

            if (!empty($updateFields)) {
                $query = "UPDATE user SET " . implode(", ", $updateFields) . " WHERE UserID = ?";
                $params[] = $userId;

                $stmt = $this->conn->prepare($query);
                $stmt->execute($params);
            }

            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log("Lỗi cập nhật thông tin người dùng: " . $e->getMessage());
            return false;
        }
    }

    public function lockUser($userId)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE user SET Status = 0 WHERE UserID = ?");
            return $stmt->execute([$userId]);
        } catch (PDOException $e) {
            error_log("Lỗi khóa tài khoản người dùng: " . $e->getMessage());
            return false;
        }
    }

    public function unlockUser($userId)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE user SET Status = 1 WHERE UserID = ?");
            return $stmt->execute([$userId]);
        } catch (PDOException $e) {
            error_log("Lỗi mở khóa tài khoản người dùng: " . $e->getMessage());
            return false;
        }
    }

    public function getUsers($filters = [])
    {
        try {
            $query = "SELECT u.UserID, u.Name, u.Email, u.Role, u.Phone, u.Status, 
                             a.Address, a.HouseNumberGroup, a.City, a.District, a.Ward, a.AddressLevel, a.Latitude, a.Longitude
                      FROM user u
                      LEFT JOIN address a ON u.AddressID = a.AddressID
                      WHERE 1=1";

            $params = [];

            if (isset($filters['role']) && !empty($filters['role'])) {
                $query .= " AND u.Role = ?";
                $params[] = $filters['role'];
            }

            if (isset($filters['status']) && $filters['status'] !== '') {
                $query .= " AND u.Status = ?";
                $params[] = (int) $filters['status'];
            }

            if (isset($filters['search']) && !empty($filters['search'])) {
                $query .= " AND (u.Name LIKE ? OR u.Email LIKE ? OR u.Phone LIKE ?)";
                $searchTerm = "%" . $filters['search'] . "%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            $query .= " ORDER BY u.UserID DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách người dùng: " . $e->getMessage());
            return [];
        }
    }

    public function emailExists($email, $excludeUserId = null)
    {
        try {
            $query = "SELECT COUNT(*) FROM user WHERE Email = ?";
            $params = [$email];

            if ($excludeUserId) {
                $query .= " AND UserID != ?";
                $params[] = $excludeUserId;
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);

            return (int) $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi kiểm tra email: " . $e->getMessage());
            return false;
        }
    }

    public function phoneExists($phone, $excludeUserId = null)
    {
        try {
            $query = "SELECT COUNT(*) FROM user WHERE Phone = ?";
            $params = [$phone];

            if ($excludeUserId) {
                $query .= " AND UserID != ?";
                $params[] = $excludeUserId;
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);

            return (int) $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi kiểm tra số điện thoại: " . $e->getMessage());
            return false;
        }
    }

    public function emailExistsForOtherUser($email, $userId)
    {
        return $this->emailExists($email, $userId);
    }

    public function phoneExistsForOtherUser($phone, $userId)
    {
        return $this->phoneExists($phone, $userId);
    }

    public function getTotalUsers()
    {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM user");
            $stmt->execute();
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Lỗi đếm tổng số người dùng: " . $e->getMessage());
            return 0;
        }
    }

    public function countAdmin()
    {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM user WHERE Role = 'admin'");
            $stmt->execute();
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Lỗi đếm số admin: " . $e->getMessage());
            return 0;
        }
    }

    public function getFilteredUsers($offset, $limit, $search = '', $role = '', $status = '')
    {
        try {
            $query = "SELECT u.UserID, u.Name, u.Email, u.Role, u.Phone, u.Status, 
                      a.Address, a.HouseNumberGroup, a.City, a.District, a.Ward, a.AddressLevel, a.Latitude, a.Longitude
                      FROM user u
                      LEFT JOIN address a ON u.AddressID = a.AddressID
                      WHERE 1=1";
    
            $params = [];
    
            if (!empty($search)) {
                $query .= " AND (u.Name LIKE ? OR u.Email LIKE ? OR u.Phone LIKE ?)";
                $searchTerm = "%" . $search . "%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
    
            if (!empty($role)) {
                $query .= " AND u.Role = ?";
                $params[] = $role;
            }
    
            if ($status !== '') {
                $query .= " AND u.Status = ?";
                $params[] = (int) $status;
            }
    
            $query .= " ORDER BY u.UserID DESC LIMIT " . (int) $offset . ", " . (int) $limit;
    
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách người dùng: " . $e->getMessage());
            return [];
        }
    }

    public function countFilteredUsers($search = '', $role = '', $status = '')
    {
        try {
            $query = "SELECT COUNT(*) FROM user WHERE 1=1";
            $params = [];

            if (!empty($search)) {
                $query .= " AND (Name LIKE ? OR Email LIKE ? OR Phone LIKE ?)";
                $searchTerm = "%" . $search . "%";
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            if (!empty($role)) {
                $query .= " AND Role = ?";
                $params[] = $role;
            }

            if ($status !== '') {
                $query .= " AND Status = ?";
                $params[] = (int) $status;
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Lỗi đếm số người dùng: " . $e->getMessage());
            return 0;
        }
    }

    public function toggleUserStatus($userId)
    {
        try {
            $stmt = $this->conn->prepare("SELECT Status FROM user WHERE UserID = ?");
            $stmt->execute([$userId]);
            $currentStatus = $stmt->fetchColumn();

            $newStatus = ($currentStatus == 1) ? 0 : 1;

            $stmt = $this->conn->prepare("UPDATE user SET Status = ? WHERE UserID = ?");
            return $stmt->execute([$newStatus, $userId]);
        } catch (PDOException $e) {
            error_log("Lỗi chuyển đổi trạng thái người dùng: " . $e->getMessage());
            return false;
        }
    }

    public function addUser($userData): mixed
    {
        try {
            $this->conn->beginTransaction();

            $addressId = null;
            if (!empty($userData['Address'])) {
                $stmt = $this->conn->prepare(
                    "INSERT INTO address (Address, HouseNumberGroup, City, District, Ward, AddressLevel, Latitude, Longitude) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([
                    $userData['Address'] ?? null,
                    $userData['HouseNumberGroup'] ?? null,
                    $userData['City'] ?? null,
                    $userData['District'] ?? null,
                    $userData['Ward'] ?? null,
                    $userData['AddressLevel'] ?? '2_level',
                    $userData['Latitude'] ?? null,
                    $userData['Longitude'] ?? null
                ]);
                $addressId = $this->conn->lastInsertId();
            }

            $hashedPassword = password_hash($userData['Password'], PASSWORD_BCRYPT);

            $stmt = $this->conn->prepare("INSERT INTO user (Name, Email, Password, Phone, Role, Status, AddressID) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $userData['Name'],
                $userData['Email'],
                $hashedPassword,
                $userData['Phone'] ?? null,
                $userData['Role'] ?? 'user',
                $userData['Status'] ?? 1,
                $addressId
            ]);

            $this->conn->commit();

            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log("Lỗi thêm người dùng: " . $e->getMessage());
            return false;
        }
    }
}
