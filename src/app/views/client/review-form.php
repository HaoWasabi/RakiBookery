<?php
$isDelivered = (($order['Status'] ?? '') === 'delivered_success');
$reviewRating = (int) ($item['ReviewRating'] ?? 0);
$reviewComment = (string) ($item['ReviewComment'] ?? '');
?>
<div class="book-review-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <h6 class="mb-0"><i class="fas fa-star text-warning me-1"></i> Đánh giá cuốn sách</h6>
        <?php if (!empty($item['ReviewID'])): ?>
            <span class="badge bg-success">Đã đánh giá</span>
        <?php endif; ?>
    </div>

    <?php if (!$isDelivered): ?>
        <div class="review-disabled text-muted small">
            <i class="fas fa-lock me-1"></i>
            Bạn có thể đánh giá sau khi đơn hàng được cập nhật trạng thái <strong>Đã giao</strong>.
        </div>
    <?php else: ?>
        <form class="book-review-form" novalidate>
            <input type="hidden" name="orderId" value="<?= (int) $order['OrderID'] ?>">
            <input type="hidden" name="bookId" value="<?= (int) $item['ProductID'] ?>">
            <input type="hidden" name="rating" value="<?= $reviewRating ?>">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="review-stars" role="group" aria-label="Chọn số sao đánh giá">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <button
                            type="button"
                            class="review-star <?= $star <= $reviewRating ? 'is-active' : '' ?>"
                            data-rating="<?= $star ?>"
                            aria-label="<?= $star ?> sao"
                            aria-pressed="<?= $star === $reviewRating ? 'true' : 'false' ?>">
                            <i class="fas fa-star"></i>
                        </button>
                    <?php endfor; ?>
                </div>
                <small class="rating-label text-muted">
                    <?= $reviewRating ? $reviewRating . '/5 sao' : 'Chưa chọn số sao' ?>
                </small>
            </div>
            <label class="form-label small mb-1">Nhận xét của bạn</label>
            <textarea
                class="form-control mb-2"
                name="comment"
                rows="3"
                maxlength="2000"
                placeholder="Chia sẻ cảm nhận của bạn về cuốn sách..."><?= htmlspecialchars($reviewComment, ENT_QUOTES, 'UTF-8') ?></textarea>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Tối đa 2.000 ký tự. Bạn có thể cập nhật đánh giá sau khi gửi.</small>
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-paper-plane me-1"></i>
                    <?= !empty($item['ReviewID']) ? 'Cập nhật đánh giá' : 'Gửi đánh giá' ?>
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
