<?php

require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/BaseController.php';

class ReviewController extends BaseController
{
    private Review $reviewModel;
    private PDO $conn;

    public function __construct()
    {
        $this->reviewModel = new Review();
        $this->conn = Database::getInstance()->getConnection();
    }

    public function submit(): void
    {
        $this->requirePost();

        // Chỉ người dùng đã đăng nhập mới được gửi đánh giá.
        $userId = filter_var($_SESSION['UserID'] ?? null, FILTER_VALIDATE_INT);
        if (!$userId || $userId < 1) {
            $this->responseJson([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để đánh giá sách.'
            ], 401);
        }

        $data = $this->getRequestData();

        $orderId = filter_var($data['orderId'] ?? null, FILTER_VALIDATE_INT);
        $bookId  = filter_var($data['bookId'] ?? null, FILTER_VALIDATE_INT);
        $rating  = filter_var($data['rating'] ?? null, FILTER_VALIDATE_INT);
        $comment = trim((string) ($data['comment'] ?? ''));

        if (!$orderId || $orderId < 1 || !$bookId || $bookId < 1 || $rating === false || $rating === null) {
            $this->responseJson([
                'success' => false,
                'message' => 'Thông tin đánh giá không hợp lệ.'
            ], 400);
        }

        if ($rating < 1 || $rating > 5) {
            $this->responseJson([
                'success' => false,
                'message' => 'Số sao đánh giá phải từ 1 đến 5.'
            ], 400);
        }

        $commentLength = function_exists('mb_strlen')
            ? mb_strlen($comment, 'UTF-8')
            : strlen($comment);

        if ($commentLength > 2000) {
            $this->responseJson([
                'success' => false,
                'message' => 'Nhận xét không được vượt quá 2.000 ký tự.'
            ], 400);
        }

        try {
            // Đảm bảo đơn hàng thuộc người dùng, đã giao thành công,
            // và sách được đánh giá thực sự nằm trong đơn hàng đó.
            $stmt = $this->conn->prepare(
                "SELECT o.Status
                 FROM `order` AS o
                 INNER JOIN orderdetail AS od ON od.OrderID = o.OrderID
                 WHERE o.OrderID = ?
                   AND o.UserID = ?
                   AND od.ProductID = ?
                 LIMIT 1"
            );
            $stmt->execute([$orderId, $userId, $bookId]);
            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$order) {
                $this->responseJson([
                    'success' => false,
                    'message' => 'Đơn hàng hoặc sản phẩm không hợp lệ.'
                ], 404);
            }

            if ($order['Status'] !== 'delivered_success') {
                $this->responseJson([
                    'success' => false,
                    'message' => 'Bạn chỉ có thể đánh giá sau khi đơn hàng được giao thành công.'
                ], 403);
            }

            if (!$this->reviewModel->saveOrUpdate($userId, $orderId, $bookId, $rating, $comment)) {
                $this->responseJson([
                    'success' => false,
                    'message' => 'Không thể lưu đánh giá. Vui lòng thử lại.'
                ], 500);
            }

            $this->responseJson([
                'success' => true,
                'message' => 'Đánh giá sách đã được lưu thành công.'
            ]);
        } catch (PDOException $e) {
            error_log('Review submit error: ' . $e->getMessage());

            // UNIQUE KEY (UserID, OrderID, BookID) prevents a second review.
            if ($e->getCode() === '23000') {
                $this->responseJson([
                    'success' => false,
                    'message' => 'Bạn đã đánh giá cuốn sách này rồi. Mỗi sách chỉ được đánh giá một lần trong mỗi đơn hàng.'
                ], 409);
            }

            $this->responseJson([
                'success' => false,
                'message' => 'Đã xảy ra lỗi khi xử lý đánh giá.'
            ], 500);
        }
    }
}
