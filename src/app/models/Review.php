<?php
require_once __DIR__ . '/../../config/database.php';

class Review
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    /** Insert exactly one review per user, order and book. Never update an existing row. */
    public function saveOrUpdate(
        int $userId,
        int $orderId,
        int $bookId,
        int $rating,
        string $comment
    ): bool {
        $stmt = $this->conn->prepare("
            INSERT INTO book_reviews (UserID, OrderID, BookID, Rating, Comment)
            VALUES (?, ?, ?, ?, ?)
        ");

        // Let PDOException bubble up so the controller can distinguish duplicate reviews.
        return $stmt->execute([
            $userId,
            $orderId,
            $bookId,
            $rating,
            $comment !== '' ? $comment : null
        ]);
    }
}
