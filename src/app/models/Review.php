<?php
require_once __DIR__ . '/../../config/database.php';

class Review
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    /**
     * One review per customer, order and book.
     * A subsequent submission updates the existing review.
     */
    public function saveOrUpdate(
        int $userId,
        int $orderId,
        int $bookId,
        int $rating,
        string $comment
    ): bool {
        try {
            $stmt = $this->conn->prepare("
                INSERT INTO book_reviews
                    (UserID, OrderID, BookID, Rating, Comment)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    Rating = VALUES(Rating),
                    Comment = VALUES(Comment),
                    UpdatedAt = CURRENT_TIMESTAMP
            ");

            return $stmt->execute([
                $userId,
                $orderId,
                $bookId,
                $rating,
                $comment !== '' ? $comment : null
            ]);
        } catch (PDOException $e) {
            error_log('Lỗi lưu đánh giá sách: ' . $e->getMessage());
            return false;
        }
    }
}
