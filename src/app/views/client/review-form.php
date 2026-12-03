<?php
$orderStatus = $order['Status'] ?? '';
$existingRating = isset($item['ReviewRating']) ? (int) $item['ReviewRating'] : 0;
$existingComment = trim((string) ($item['ReviewComment'] ?? ''));
$isAlreadyReviewed = !empty($item['ReviewID']) || $existingRating > 0;
?>

<div class="book-review-panel">
    <?php if ($isAlreadyReviewed): ?>
        <div class="review-submitted-box">
            <div class="review-submitted-title">
                <i class="fas fa-check-circle me-1"></i> Đã đánh giá
            </div>
            <div class="review-submitted-stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <span class="<?= $i <= $existingRating ? 'star-filled' : 'star-empty' ?>">&#9733;</span>
                <?php endfor; ?>
                <span class="ms-2 small text-dark fw-medium"><?= $existingRating ?>/5 sao</span>
            </div>
            <div class="review-submitted-comment">
                <?php if ($existingComment !== ''): ?>
                    <?= nl2br(htmlspecialchars($existingComment)) ?>
                <?php else: ?>
                    <span class="text-muted fst-italic">Không có nhận xét kèm theo.</span>
                <?php endif; ?>
            </div>
        </div>
    <?php elseif ($orderStatus !== 'delivered_success'): ?>
        <div class="review-disabled text-muted small">
            <i class="fas fa-info-circle me-1"></i>
            Bạn có thể đánh giá sản phẩm sau khi đơn hàng được giao thành công.
        </div>
    <?php else: ?>
        <form class="book-review-form" method="POST" action="/api/reviews/submit">
            <input type="hidden" name="order_id" value="<?= (int) $order['OrderID'] ?>">
            <input type="hidden" name="book_id" value="<?= (int) $item['ProductID'] ?>">
            <input type="hidden" name="rating" value="">

            <div class="fw-semibold mb-2">
                <i class="fas fa-star text-warning me-1"></i> Đánh giá cuốn sách
            </div>

            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="review-stars" role="group" aria-label="Chọn số sao">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <button type="button" class="review-star" data-rating="<?= $star ?>" aria-label="<?= $star ?> sao" aria-pressed="false">&#9733;</button>
                    <?php endfor; ?>
                </div>
                <span class="rating-label text-muted small">Chưa chọn số sao</span>
            </div>

            <div class="mb-2">
                <label class="form-label small text-muted mb-1">Nhận xét của bạn</label>
                <textarea class="form-control" name="comment" rows="3" maxlength="2000"
                    placeholder="Chia sẻ cảm nhận của bạn về cuốn sách..."></textarea>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">Tối đa 2.000 ký tự. Bạn chỉ có thể đánh giá một lần.</small>
                <button type="submit" class="btn btn-danger btn-sm px-3">
                    <i class="fas fa-paper-plane me-1"></i> Gửi đánh giá
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
