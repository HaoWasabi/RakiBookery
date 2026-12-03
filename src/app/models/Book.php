<?php
require_once __DIR__ . '/../../config/database.php';

class Book
{
    private $conn;

    public function __construct()
    {
        try {
            $this->conn = Database::getInstance()->getConnection();
        } catch (PDOException $e) {
            error_log("Lỗi kết nối DB: " . $e->getMessage());
            die("Không thể kết nối đến cơ sở dữ liệu.");
        }
    }

    // Trừ tồn kho nguyên tử — phải gọi trong transaction đang mở.
    // Trả về true nếu thành công, false nếu không đủ tồn kho hoặc sách không còn bán.
    public function decrementStock(int $bookId, int $quantity): bool
    {
        try {
            $stmt = $this->conn->prepare("
                UPDATE book
                SET Stock = Stock - ?
                WHERE BookID = ? AND Status = 1 AND Stock >= ?
            ");
            $stmt->execute([$quantity, $bookId, $quantity]);
            return $stmt->rowCount() === 1;
        } catch (PDOException $e) {
            error_log('Lỗi trừ tồn kho BookID=' . $bookId . ': ' . $e->getMessage());
            return false;
        }
    }
    // *** THÊM MỚI: Cộng lại tồn kho khi capture PayPal thất bại sau khi đã trừ ***
    public function restoreStock(int $bookId, int $quantity): bool
    {
        try {
            $stmt = $this->conn->prepare("
                UPDATE book
                SET Stock = Stock + ?
                WHERE BookID = ? AND Status = 1
            ");
            $stmt->execute([$quantity, $bookId]);
            return $stmt->rowCount() === 1;
        } catch (PDOException $e) {
            error_log('Lỗi hoàn tồn kho BookID=' . $bookId . ': ' . $e->getMessage());
            return false;
        }
    }

    // Thêm sách mới
    public function createBook($name, $description, $price, $stock, $imageURL, $categoryID, $length, $weight, $dimensions, $language, $format, $author, $publisher, $releaseDate, $status)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO book (Name, Description, Price, Stock, ImageURL, CategoryID, Length, Weight, Dimensions, Language, Format, Author, Publisher, ReleaseDate, Status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$name, $description, $price, $stock, $imageURL, $categoryID, $length, $weight, $dimensions, $language, $format, $author, $publisher, $releaseDate, $status]);
        } catch (PDOException $e) {
            error_log("Lỗi thêm sách: " . $e->getMessage());
            return false;
        }
    }

    // Cập nhật sách
    /*  public function updateBook($bookID, $name, $description, $price, $stock, $imageURL, $categoryID, $length, $weight, $dimensions, $language, $format, $author, $publisher, $releaseDate, $status)
     {
         try {
             $stmt = $this->conn->prepare("UPDATE book SET Name = ?, Description = ?, Price = ?, Stock = ?, ImageURL = ?, CategoryID = ?, Length = ?, Weight = ?, Dimensions = ?, Language = ?, Format = ?, Author = ?, Publisher = ?, ReleaseDate = ?, Status = ? WHERE BookID = ? AND Status <> 0");
             return $stmt->execute([$name, $description, $price, $stock, $imageURL, $categoryID, $length, $weight, $dimensions, $language, $format, $author, $publisher, $releaseDate, $status, $bookID]);
         } catch (PDOException $e) {
             error_log("Lỗi cập nhật sách: " . $e->getMessage());
             return false;
         }
     } */

    // Xóa sách
    public function deleteBook($bookID)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM book WHERE BookID = ?");
            return $stmt->execute([$bookID]);
        } catch (PDOException $e) {
            error_log("Lỗi xóa sách: " . $e->getMessage());
            return false;
        }
    }

    // Hủy xóa sách
    public function undeleteBook($bookID)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE book SET Status = 1 WHERE BookID = ? AND Status = 0");
            return $stmt->execute([$bookID]);
        } catch (PDOException $e) {
            error_log("Lỗi hủy xóa sách: " . $e->getMessage());
            return false;
        }
    }

    // Lấy danh sách tất cả sách
    public function getAllBooks()
    {
        try {
            $stmt = $this->conn->prepare("SELECT b.*, c.Name AS Category FROM book b JOIN category c ON b.CategoryID = c.CategoryID ORDER BY b.BookID DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách sách: " . $e->getMessage());
            return [];
        }
    }

    public function getAllAvailableBooks()
    {
        try {
            $stmt = $this->conn->prepare("SELECT b.*, c.Name AS Category FROM book b JOIN category c ON b.CategoryID = c.CategoryID WHERE b.Status <> 0 ORDER BY b.BookID DESC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách sách: " . $e->getMessage());
            return [];
        }
    }

    public function getBookById($bookID)
    {
        try {
            $stmt = $this->conn->prepare("SELECT b.*, c.Name AS Category FROM book b JOIN category c ON b.CategoryID = c.CategoryID WHERE b.BookID = ?");
            $stmt->execute([$bookID]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy thông tin sách: " . $e->getMessage());
            return null;
        }
    }

    public function getAvailableBookById($bookID)
    {
        try {
            $stmt = $this->conn->prepare("SELECT b.*, c.Name AS Category FROM book b JOIN category c ON b.CategoryID = c.CategoryID WHERE b.BookID = ? AND b.Status <> 0");
            $stmt->execute([$bookID]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy thông tin sách: " . $e->getMessage());
            return null;
        }
    }

    // Thống kê sách bán chạy nhất kèm số lượt bán
    public function getTopBestSellingBooks($limit = 5)
    {
        if ($this->conn === null) {
            error_log("getTopBestSellingBooks: DB connection is null");
            return [];
        }
        try {
            $query = "
            SELECT
                b.*,
                c.Name AS Category,
                SUM(od.Quantity) AS TotalSold,
                SUM(od.Quantity * od.Price) AS TotalRevenue
            FROM orderdetail od
            INNER JOIN `order` o ON od.OrderID = o.OrderID
            INNER JOIN book b ON od.ProductID = b.BookID
            INNER JOIN category c ON b.CategoryID = c.CategoryID
            WHERE o.Status = 'delivered_success'
            GROUP BY b.BookID, c.Name
            ORDER BY TotalSold DESC
            LIMIT :limit
            ";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi thống kê sách bán chạy: " . $e->getMessage());
            return [];
        }
    }

    // Get total number of books
    public function getTotalBooks()
    {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM book WHERE Status <> 0");
            $stmt->execute();
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Lỗi đếm tổng số sách: " . $e->getMessage());
            return 0;
        }
    }

    // Get filtered books with pagination for admin panel
    public function getFilteredBooks($offset = '', $limit = '', $name = '', $author = '', $categoryId = '', $status = '')
    {
        try {
            $query = "
                SELECT b.*, c.Name AS Category 
                FROM book b 
                JOIN category c ON b.CategoryID = c.CategoryID 
                WHERE 1=1
            ";

            $params = [];

            if (!empty($name)) {
                $query .= " AND b.Name LIKE ?";
                $params[] = "%{$name}%";
            }

            if (!empty($author)) {
                $query .= " AND b.Author LIKE ?";
                $params[] = "%{$author}%";
            }

            if (!empty($categoryId)) {
                $query .= " AND b.CategoryID = ?";
                $params[] = $categoryId;
            }

            if ($status !== '') {
                $query .= " AND b.Status = ?";
                $params[] = (int) $status;
            }

            // Always order by ID
            $query .= " ORDER BY b.BookID DESC";

            // Apply pagination only if limit is not 0
            if (!empty($limit) && $limit > 0) {
                $query .= " LIMIT ?, ?";
                $params[] = (int) $offset;
                $params[] = (int) $limit;
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách sách: " . $e->getMessage());
            return [];
        }
    }

    // Count filtered books for pagination
    public function countFilteredBooks($name = '', $author = '', $categoryId = '', $status = '')
    {
        try {
            $query = "
                SELECT COUNT(*) 
                FROM book b 
                JOIN category c ON b.CategoryID = c.CategoryID 
                WHERE 1=1
            ";

            $params = [];

            if (!empty($name)) {
                $query .= " AND b.Name LIKE ?";
                $params[] = "%{$name}%";
            }

            if (!empty($author)) {
                $query .= " AND b.Author LIKE ?";
                $params[] = "%{$author}%";
            }

            if (!empty($categoryId)) {
                $query .= " AND b.CategoryID = ?";
                $params[] = $categoryId;
            }

            if ($status !== '') {
                $query .= " AND b.Status = ?";
                $params[] = (int) $status;
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Lỗi đếm số sách: " . $e->getMessage());
            return 0;
        }
    }

    // Check if a book has orders
    public function hasOrders($bookId)
    {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) 
                FROM orderdetail od 
                JOIN `order` o ON od.OrderID = o.OrderID
                WHERE od.ProductID = ?
            ");
            $stmt->execute([$bookId]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Lỗi kiểm tra đơn hàng của sách: " . $e->getMessage());
            return false;
        }
    }

    // Disable a book (soft delete)
    public function disableBook($bookId)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE book SET Status = 0 WHERE BookID = ?");
            return $stmt->execute([$bookId]);
        } catch (PDOException $e) {
            error_log("Lỗi vô hiệu hóa sách: " . $e->getMessage());
            return false;
        }
    }

    // Add a new book
    public function addBook($data)
    {
        try {
            $query = "
                INSERT INTO book 
                (Name, Description, Price, Stock, ImageURL, CategoryID, Length, Weight, Dimensions, 
                Language, Format, Author, Publisher, ReleaseDate, Status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ";

            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                $data['Name'],
                $data['Description'] ?? null,
                $data['Price'],
                $data['Stock'],
                $data['ImageURL'],
                $data['CategoryID'],
                $data['Length'] ?? null,
                $data['Weight'] ?? null,
                $data['Dimensions'] ?? null,
                $data['Language'] ?? null,
                $data['Format'] ?? null,
                $data['Author'],
                $data['Publisher'],
                $data['ReleaseDate'],
                $data['Status'] ?? 1
            ]);

            if ($result) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Lỗi thêm sách: " . $e->getMessage());
            return false;
        }
    }

    // Update an existing book
    public function updateBook($bookId, $data)
    {
        try {
            $fields = [];
            $params = [];

            $possibleFields = [
                'Name',
                'Description',
                'Price',
                'Stock',
                'CategoryID',
                'Length',
                'Weight',
                'Dimensions',
                'Language',
                'Format',
                'Author',
                'Publisher',
                'ReleaseDate',
                'Status'
            ];

            foreach ($possibleFields as $field) {
                if (isset($data[$field])) {
                    $fields[] = "$field = ?";
                    $params[] = $data[$field];
                }
            }

            // Handle image separately
            if (isset($data['ImageURL'])) {
                $fields[] = "ImageURL = ?";
                $params[] = $data['ImageURL'];
            }

            if (empty($fields)) {
                return true; // Nothing to update
            }

            $query = "UPDATE book SET " . implode(', ', $fields) . " WHERE BookID = ?";
            $params[] = $bookId;

            $stmt = $this->conn->prepare($query);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Lỗi cập nhật sách: " . $e->getMessage());
            return false;
        }
    }


  // -----------------------------------------------------------------------
    // Lấy danh sách thể loại BỔ SUNG của 1 sách từ bảng book_category.
    // Trả về mảng [['CategoryID' => x, 'Name' => '...'], ...]
    // Không bao gồm thể loại chính đang lưu trong cột CategoryID của bảng book.
    // -----------------------------------------------------------------------
    public function getExtraCategories(int $bookId): array
    {
        try {
            $stmt = $this->conn->prepare("
                SELECT bc.CategoryID, c.Name
                FROM book_category bc
                JOIN category c ON bc.CategoryID = c.CategoryID
                WHERE bc.BookID = ?
                ORDER BY c.Name
            ");
            $stmt->execute([$bookId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Lỗi lấy thể loại bổ sung BookID={$bookId}: " . $e->getMessage());
            return [];
        }
    }

    // -----------------------------------------------------------------------
    // Lưu danh sách thể loại BỔ SUNG cho 1 sách vào bảng book_category.
    // Xóa toàn bộ bản ghi cũ của sách đó trước khi insert lại.
    // $categoryIds: mảng int các CategoryID cần lưu (rỗng = xóa hết).
    // -----------------------------------------------------------------------
    public function setExtraCategories(int $bookId, array $categoryIds): bool
    {
        try {
            // Xóa tất cả thể loại bổ sung cũ của sách này
            $stmt = $this->conn->prepare("DELETE FROM book_category WHERE BookID = ?");
            $stmt->execute([$bookId]);

            if (empty($categoryIds)) {
                return true;
            }

            $insertStmt = $this->conn->prepare(
                "INSERT IGNORE INTO book_category (BookID, CategoryID) VALUES (?, ?)"
            );

            foreach ($categoryIds as $catId) {
                $catId = (int) $catId;
                if ($catId > 0) {
                    $insertStmt->execute([$bookId, $catId]);
                }
            }

            return true;
        } catch (PDOException $e) {
            error_log("Lỗi lưu thể loại bổ sung BookID={$bookId}: " . $e->getMessage());
            return false;
        }
    }
}