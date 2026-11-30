<?php
$isDelivered = (($order['Status'] ?? '') === 'delivered_success');
$hasReviewed = !empty($item['ReviewID']);
$reviewRating = (int) ($item['ReviewRating'] ?? 0);
$reviewComment = (string) ($item['ReviewComment'] ?? '');
?>

<div class="book-review-panel <?= $hasReviewed ? 'book-review-panel--submitted' : '' ?>">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <h6 class="mb-0">
            <i class="fas fa-star text-warning me-1"></i>
            Đánh giá cuốn sách
        </h6>

        <?php if ($hasReviewed): ?>
            <span class="badge bg-success">
                <i class="fas fa-check-circle me-1"></i>Đã đánh giá
            </span>
        <?php endif; ?>
    </div>

    <?php if ($hasReviewed): ?>
        <div class="review-submitted-content" aria-label="Đánh giá đã gửi, không thể chỉnh sửa">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="review-stars review-stars--readonly" aria-label="<?= $reviewRating ?>/5 sao">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <span class="review-star-static <?= $star <= $reviewRating ? 'is-active' : '' ?>">
                            <i class="fas fa-star"></i>
                        </span>
                    <?php endfor; ?>
                </div>
                <small class="rating-label text-muted"><?= $reviewRating ?>/5 sao</small>
            </div>

            <label class="form-label small mb-1">Nhận xét của bạn</label>
            <div class="review-comment-readonly" aria-readonly="true"><?= htmlspecialchars(
                $reviewComment,
                ENT_QUOTES,
                'UTF-8'
            ) ?></div>

            <small class="text-success d-block mt-2">
                <i class="fas fa-lock me-1"></i>
                Đánh giá này đã được gửi và không thể chỉnh sửa hoặc gửi lại.
            </small>
        </div>

    <?php elseif (!$isDelivered): ?>
        <div class="review-disabled text-muted small">
            <i class="fas fa-lock me-1"></i>
            Bạn có thể đánh giá sau khi đơn hàng được cập nhật trạng thái <strong>Đã giao</strong>.
        </div>

    <?php else: ?>
        <form class="book-review-form" novalidate>
            <input type="hidden" name="orderId" value="<?= (int) $order['OrderID'] ?>">
            <input type="hidden" name="bookId" value="<?= (int) $item['ProductID'] ?>">
            <input type="hidden" name="rating" value="">

            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="review-stars" role="group" aria-label="Chọn số sao đánh giá">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <button
                            type="button"
                            class="review-star"
                            data-rating="<?= $star ?>"
                            aria-label="<?= $star ?> sao"
                            aria-pressed="false">
                            <i class="fas fa-star"></i>
                        </button>
                    <?php endfor; ?>
                </div>
                <small class="rating-label text-muted">Chưa chọn số sao</small>
            </div>

            <label class="form-label small mb-1">Nhận xét của bạn</label>
            <textarea
                class="form-control mb-2"
                name="comment"
                rows="3"
                maxlength="2000"
                placeholder="Chia sẻ cảm nhận của bạn về cuốn sách..."></textarea>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Tối đa 2.000 ký tự. Bạn chỉ có thể đánh giá một lần.</small>
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-paper-plane me-1"></i>
                    Gửi đánh giá
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>

<style>
    .book-review-panel--submitted {
        background: #f8f9fa;
        border: 1px solid #e2e6ea;
        border-radius: .5rem;
        padding: 1rem;
        opacity: .85;
    }
    .review-stars--readonly { display: inline-flex; gap: .25rem; }
    .review-star-static {
        color: #cbd0d5;
        font-size: 1.65rem;
        line-height: 1;
    }
    .review-star-static.is-active { color: #f0ad00; }
    .review-comment-readonly {
        min-height: 3rem;
        padding: .625rem .75rem;
        background: #e9ecef;
        border: 1px solid #dee2e6;
        border-radius: .375rem;
        color: #495057;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        cursor: not-allowed;
    }
</style>
