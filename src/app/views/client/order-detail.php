<!-- Chi tiết đơn hàng - RakiBookery -->

<!-- Order Detail Banner -->
<section class="order-detail-banner bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="order-detail-banner-content text-center">
                    <h1 class="order-detail-title mb-2 ">Chi tiết đơn hàng</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Detail Section -->
<section class="order-detail-section py-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Order Status Timeline -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Trạng thái đơn hàng</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $statusClass = '';
                        $statusText = '';

                        switch ($order['Status']) {
                            case 'pending':
                                $statusClass = 'warning';
                                $statusText = 'Chờ xác nhận';
                                $statusStage = 1;
                                break;
                            case 'confirmed':
                                $statusClass = 'info';
                                $statusText = 'Chờ giao';
                                $statusStage = 2;
                                break;
                            case 'delivered_success':
                                $statusClass = 'success';
                                $statusText = 'Đã giao';
                                $statusStage = 4;
                                break;
                            case 'canceled':
                                $statusClass = 'danger';
                                $statusText = 'Đã hủy';
                                $statusStage = 0;
                                break;
                            default:
                                $statusClass = 'secondary';
                                $statusText = 'Không xác định';
                                $statusStage = 0;
                        }
                        ?>

                        <?php if ($statusStage === 0): ?>
                            <div class="alert alert-danger d-flex align-items-center mb-0" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <div>
                                    Đơn hàng của bạn đã bị hủy.
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="order-timeline">
                                <div class="progress mb-4" style="height: 6px;">
                                    <div class="progress-bar bg-danger" role="progressbar"
                                        style="width: <?php echo min(($statusStage / 3) * 100, 100); ?>%"
                                        aria-valuenow="<?php echo min(($statusStage / 3) * 100, 100); ?>" aria-valuemin="0"
                                        aria-valuemax="100"></div>
                                </div>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="timeline-step <?php echo $statusStage >= 1 ? 'active' : ''; ?>">
                                            <div class="timeline-icon">
                                                <i class="fas fa-file-invoice"></i>
                                            </div>
                                            <p class="timeline-text">Đặt hàng</p>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="timeline-step <?php echo $statusStage >= 2 ? 'active' : ''; ?>">
                                            <div class="timeline-icon">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                            <p class="timeline-text">Xác nhận</p>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="timeline-step <?php echo $statusStage >= 4 ? 'active' : ''; ?>">
                                            <div class="timeline-icon">
                                                <i class="fas fa-box-open"></i>
                                            </div>
                                            <p class="timeline-text">Đã giao</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="current-status text-center mt-4">
                                <span class="badge bg-<?php echo $statusClass; ?> p-2 px-3 fs-6">
                                    <i class="fas fa-circle me-1 small"></i>
                                    <?php echo $statusText; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Sản phẩm đã đặt</h5>
                        <span class="text-muted"><?php echo count($order['OrderDetails']); ?> sản phẩm</span>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        $totalItems = count($order['OrderDetails']);
                        $initialDisplay = 4;
                        
                        if ($totalItems <= 10) {
                            $useCollapseMode = $totalItems >= 5;
                            ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($order['OrderDetails'] as $index => $item):
                                    $displayClass = ($useCollapseMode && $index >= $initialDisplay) ? 'item-hidden d-none' : '';
                                    ?>
                                    <div class="list-group-item product-item <?php echo $displayClass; ?>">
                                        <div class="d-flex align-items-center">
                                            <div class="item-number"><?php echo $index + 1; ?></div>
                                            <div class="flex-shrink-0 ms-2">
                                                <img src="<?php echo $item['ImageURL']; ?>"
                                                    alt="<?php echo $item['ProductName']; ?>" class="img-fluid rounded"
                                                    style="width: 80px; height: 100px; object-fit: cover;">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <h6 class="mb-1"><?php echo $item['ProductName']; ?></h6>
                                                        <div class="text-muted small">
                                                            <div>Tác giả: <?php echo $item['Author']; ?></div>
                                                            <div>Thể loại: <?php echo $item['Category']; ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 text-md-center mt-2 mt-md-0">
                                                        <div class="text-muted small">Số lượng</div>
                                                        <div class="fw-bold"><?php echo $item['Quantity']; ?></div>
                                                    </div>
                                                    <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                                        <div class="text-muted small">Giá</div>
                                                        <div class="fw-bold">
                                                            <?= number_format((float) $item['Price'], 0, ',', '.') ?> đ
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if (($order['Status'] ?? '') !== 'canceled'): ?>
                                            <?php require __DIR__ . '/review-form.php'; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>

                                <?php if ($useCollapseMode): ?>
                                    <div class="text-center py-3" id="showMoreContainer">
                                        <button type="button" class="btn btn-outline-danger btn-sm" id="showMoreBtn">
                                            <i class="bi bi-chevron-down me-1"></i> Xem thêm
                                            <?php echo $totalItems - $initialDisplay; ?> sản phẩm
                                        </button>
                                    </div>
                                    <div class="text-center py-3 d-none" id="showLessContainer">
                                        <button type="button" class="btn btn-outline-danger btn-sm" id="showLessBtn">
                                            <i class="bi bi-chevron-up me-1"></i> Thu gọn
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php
                        } else {
                            ?>
                            <div class="list-group list-group-flush scrollable-items">
                                <?php foreach ($order['OrderDetails'] as $index => $item): ?>
                                    <div class="list-group-item product-item">
                                        <div class="d-flex align-items-center">
                                            <div class="item-number"><?php echo $index + 1; ?></div>
                                            <div class="flex-shrink-0 ms-2">
                                                <img src="<?php echo $item['ImageURL']; ?>"
                                                    alt="<?php echo $item['ProductName']; ?>" class="img-fluid rounded"
                                                    style="width: 80px; height: 100px; object-fit: cover;">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <h6 class="mb-1"><?php echo $item['ProductName']; ?></h6>
                                                        <div class="text-muted small">
                                                            <div>Tác giả: <?php echo $item['Author']; ?></div>
                                                            <div>Thể loại: <?php echo $item['Category']; ?></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 text-md-center mt-2 mt-md-0">
                                                        <div class="text-muted small">Số lượng</div>
                                                        <div class="fw-bold"><?php echo $item['Quantity']; ?></div>
                                                    </div>
                                                    <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                                        <div class="text-muted small">Giá</div>
                                                        <div class="fw-bold">
                                                            <?= number_format((float) $item['Price'], 0, ',', '.') ?> đ
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if (($order['Status'] ?? '') !== 'canceled'): ?>
                                            <?php require __DIR__ . '/review-form.php'; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Thông tin đơn hàng</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span>Mã đơn hàng</span>
                                <span class="fw-bold"><?php echo $order['OrderID']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span>Ngày đặt hàng</span>
                                <span><?php echo date('H:i:s d/m/Y ', strtotime($order['OrderDate'])); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span>Phương thức thanh toán</span>
                                <span><?php echo $order['PaymentMethod']; ?></span>
                            </li>
                        </ul>

                        <div class="order-summary">
                            <hr>
                            <?php
                            $originalAmount = isset($order['OriginalAmount']) ? (float)$order['OriginalAmount'] : (float)$order['TotalAmount'];
                            $totalAmount    = (float)$order['TotalAmount'];
                            $hasPromo       = !empty($order['PromoName']) && $originalAmount > $totalAmount;
                            $discountAmount = $originalAmount - $totalAmount;
                            ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tạm tính</span>
                                <span><?= number_format($originalAmount, 0, ',', '.') ?>đ</span>
                            </div>
                            <?php if ($hasPromo): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>
                                    Giảm giá
                                    <small class="text-muted">(<?= htmlspecialchars($order['PromoName']) ?>
                                        -<?= (int)$order['PromoDiscounted'] ?>%)</small>
                                </span>
                                <span>- <?= number_format($discountAmount, 0, ',', '.') ?>đ</span>
                            </div>
                            <?php endif; ?>
                            <hr>
                            <div class="d-flex justify-content-between mb-0">
                                <span class="fw-bold">Tổng cộng</span>
                                <span class="fw-bold text-danger"><?= number_format($totalAmount, 0, ',', '.') ?>đ</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Thông tin giao hàng</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <p class="mb-1 text-muted small">Người nhận</p>
                            <p class="mb-0 fw-medium"><?php echo htmlspecialchars($order['UserName']); ?></p>
                        </div>
                        <div class="mb-3">
                            <p class="mb-1 text-muted small">Số điện thoại</p>
                            <p class="mb-0 fw-medium"><?php echo htmlspecialchars($order['Phone']); ?></p>
                        </div>
                        <div class="mb-0">
                            <p class="mb-1 text-muted small">Địa chỉ giao hàng</p>
                            <?php
                            $orderAddrLevel = $order['AddressLevel'] ?? '3_level';
                            $orderAddrParts = [];
                            if (!empty($order['HouseNumberGroup'])) {
                                $orderAddrParts[] = $order['HouseNumberGroup'];
                            }
                            if (!empty($order['Address'])) {
                                $orderAddrParts[] = $order['Address'];
                            }
                            if (!empty($order['Ward'])) {
                                $orderAddrParts[] = $order['Ward'];
                            }
                            if ($orderAddrLevel === '3_level' && !empty($order['District'])) {
                                $orderAddrParts[] = $order['District'];
                            }
                            if (!empty($order['City'])) {
                                $orderAddrParts[] = $order['City'];
                            }
                            ?>
                            <p class="mb-0 fw-medium">
                                <?= htmlspecialchars(implode(', ', $orderAddrParts)) ?>
                            </p>
                            <?php if (!empty($order['Latitude']) && !empty($order['Longitude'])): ?>
                                <?php
                                $lat = htmlspecialchars((string) $order['Latitude']);
                                $lng = htmlspecialchars((string) $order['Longitude']);
                                ?>
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-map-pin me-1 text-danger"></i>
                                    Tọa độ: <?= $lat ?>, <?= $lng ?>
                                    <a href="https://www.openstreetmap.org/?mlat=<?= urlencode($lat) ?>&mlon=<?= urlencode($lng) ?>#map=16/<?= urlencode($lat) ?>/<?= urlencode($lng) ?>"
                                        target="_blank" rel="noopener noreferrer" class="ms-2">
                                        Xem bản đồ
                                    </a>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <a href="/my-account/order-history" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="fas fa-arrow-left me-2"></i> Quay lại danh sách đơn hàng
                        </a>
                        <?php if ($order['Status'] == 'pending'): ?>
                            <button type="button" class="btn btn-danger w-100 mb-2" id="cancelOrderBtn">
                                <i class="fas fa-times-circle me-2"></i> Hủy đơn hàng
                            </button>
                        <?php endif; ?>
                        <a href="#" class="btn btn-outline-primary w-100">
                            <i class="fas fa-headset me-2"></i> Liên hệ hỗ trợ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom CSS -->
<style>
    .order-detail-banner {
        background-color: #f8f9fa;
    }

    .timeline-step {
        position: relative;
    }

    .timeline-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin: 0 auto 0.75rem;
        transition: all 0.3s ease;
    }

    .timeline-step.active .timeline-icon {
        background-color: #dc3545;
        color: white;
    }

    .timeline-text {
        font-size: 0.875rem;
        color: #6c757d;
        margin-bottom: 0;
    }

    .timeline-step.active .timeline-text {
        color: #212529;
        font-weight: 500;
    }

    .scrollable-items {
        max-height: 350px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #dc3545 #f1f1f1;
    }

    .scrollable-items::-webkit-scrollbar {
        width: 6px;
    }

    .scrollable-items::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .scrollable-items::-webkit-scrollbar-thumb {
        background: #dc3545;
        border-radius: 10px;
    }

    .scrollable-items::-webkit-scrollbar-thumb:hover {
        background: #b30000;
    }

    .product-item {
        position: relative;
        transition: all 0.2s ease;
    }

    .product-item:hover {
        background-color: rgba(0, 0, 0, 0.03);
    }

    .item-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background-color: #dc3545;
        color: white;
        border-radius: 50%;
        font-size: 0.75rem;
        font-weight: bold;
    }

    .book-review-panel {
        border-top: 1px solid #e9ecef;
        margin-top: 1rem;
        padding-top: 1rem;
    }
    .review-stars { display: inline-flex; gap: .25rem; }
    .review-star {
        border: 0; background: transparent; color: #cbd0d5;
        font-size: 1.65rem; line-height: 1; padding: .1rem; cursor: pointer;
    }
    .review-star.is-active { color: #f0ad00; }
    .review-star:disabled { cursor: not-allowed; opacity: .65; }
    .review-disabled { background: #f8f9fa; border-radius: .5rem; padding: 1rem; }
    .review-submitted-box {
        background-color: #eaf7ee;
        border: 1px solid #b7e4c7;
        border-radius: .5rem;
        padding: .875rem 1rem;
        color: #1b4332;
    }
    .review-submitted-title {
        font-weight: 600;
        color: #198754;
        margin-bottom: .35rem;
    }
    .review-submitted-stars {
        display: inline-flex;
        align-items: center;
        gap: .2rem;
        margin-bottom: .35rem;
        font-size: 1.15rem;
        line-height: 1;
    }
    .review-submitted-stars .star-filled { color: #f0ad00; }
    .review-submitted-stars .star-empty { color: #cbd0d5; }
    .review-submitted-comment {
        color: #212529;
        white-space: pre-line;
        word-break: break-word;
    }
</style>

<!-- Custom JavaScript -->
<script type="module">
    import {
        showSweetAlert
    } from '/assets/client/js/util.js';

    document.addEventListener('DOMContentLoaded', function () {
        const cancelOrderBtn = document.getElementById('cancelOrderBtn');
        if (cancelOrderBtn) {
            cancelOrderBtn.addEventListener('click', function () {
                showSweetAlert('Bạn có chắc chắn muốn hủy đơn hàng <?php echo $order['OrderID']; ?>?', {
                    icon: 'warning',
                    title: 'Xác nhận hủy đơn hàng',
                    text: 'Lưu ý: Hành động này không thể hoàn tác.',
                    showCancelButton: true,
                    confirmButtonText: 'Xác nhận hủy',
                    cancelButtonText: 'Đóng',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                }).then((result) => {
                    if (result.isConfirmed) {
                        cancelOrder(<?php echo $order['OrderID']; ?>);
                    }
                });
            });
        }

        function cancelOrder(orderId) {
            const formData = new FormData();
            formData.append('orderId', orderId);
            formData.append('status', 'canceled');

            <?php if (isset($_SESSION['UserID'])): ?>
                formData.append('userId', <?php echo $_SESSION['UserID']; ?>);
            <?php endif; ?>

            fetch('/api/orders/update-status', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.message && data.message.includes("thành công")) {
                        showSweetAlert('Đơn hàng đã được hủy thành công!', {
                            icon: 'success',
                            title: 'Hủy đơn hàng thành công',
                            confirmButtonText: 'Quay lại danh sách đơn hàng',
                            confirmButtonColor: '#dc3545'
                        }).then(() => {
                            window.location.href = '/my-account/order-history';
                        });
                    } else {
                        showSweetAlert(data.message || 'Đã xảy ra lỗi khi hủy đơn hàng. Vui lòng thử lại sau.', {
                            icon: 'error',
                            title: 'Lỗi hủy đơn hàng',
                            confirmButtonText: 'Đã hiểu',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showSweetAlert('Đã xảy ra lỗi khi kết nối đến máy chủ. Vui lòng thử lại sau.', {
                        icon: 'error',
                        title: 'Lỗi kết nối',
                        confirmButtonText: 'Đã hiểu',
                        confirmButtonColor: '#dc3545'
                    });
                });
        }

        document.querySelectorAll('.book-review-form').forEach(form => {
            const stars = form.querySelectorAll('.review-star');
            const ratingInput = form.querySelector('input[name="rating"]');
            const ratingText = form.querySelector('.rating-label');

            const paintStars = value => {
                stars.forEach(star => {
                    const active = Number(star.dataset.rating) <= Number(value);
                    star.classList.toggle('is-active', active);
                    star.setAttribute('aria-pressed',
                        active && Number(star.dataset.rating) === Number(value) ? 'true' : 'false');
                });
                if (ratingText) {
                    ratingText.textContent = value ? `${value}/5 sao` : 'Chưa chọn số sao';
                }
            };

            stars.forEach(star => {
                star.addEventListener('click', () => {
                    if (star.disabled) return;
                    ratingInput.value = star.dataset.rating;
                    paintStars(ratingInput.value);
                });
            });
            paintStars(ratingInput ? ratingInput.value : 0);

            const escapeHtml = str => String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

            const renderSubmittedReviewBox = (container, ratingValue, commentValue) => {
                const numericRating = Math.max(1, Math.min(5, Number(ratingValue) || 5));
                let starsHtml = '';
                for (let i = 1; i <= 5; i++) {
                    starsHtml += `<span class="${i <= numericRating ? 'star-filled' : 'star-empty'}">&#9733;</span>`;
                }
                const cleanComment = (commentValue || '').trim();
                const commentHtml = cleanComment
                    ? escapeHtml(cleanComment)
                    : '<span class="text-muted fst-italic">Không có nhận xét kèm theo.</span>';

                container.innerHTML = `
                    <div class="review-submitted-box">
                        <div class="review-submitted-title">
                            <i class="fas fa-check-circle me-1"></i> Đã đánh giá
                        </div>
                        <div class="review-submitted-stars">
                            ${starsHtml}
                            <span class="ms-2 small text-dark fw-medium">${numericRating}/5 sao</span>
                        </div>
                        <div class="review-submitted-comment">${commentHtml}</div>
                    </div>
                `;
            };

            form.addEventListener('submit', async event => {
                event.preventDefault();
                const submitButton = form.querySelector('button[type="submit"]');
                if (!ratingInput.value) {
                    showSweetAlert('Vui lòng chọn số sao trước khi gửi đánh giá.', {
                        icon: 'warning', title: 'Thiếu số sao'
                    });
                    return;
                }

                const submittedRating = ratingInput.value;
                const commentField = form.querySelector('textarea[name="comment"]');
                const submittedComment = commentField ? commentField.value : '';
                const reviewPanel = form.closest('.book-review-panel') || form.parentElement;

                submitButton.disabled = true;
                try {
                    const response = await fetch('/api/reviews/submit', {
                        method: 'POST',
                        body: new FormData(form),
                        credentials: 'same-origin'
                    });
                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        const msg = data.message || 'Không thể gửi đánh giá.';
                        if (msg.includes('đã đánh giá')) {
                            if (reviewPanel) {
                                renderSubmittedReviewBox(
                                    reviewPanel,
                                    (data.review && data.review.Rating) || submittedRating,
                                    (data.review && data.review.Comment) || submittedComment
                                );
                            }
                            return;
                        }
                        throw new Error(msg);
                    }

                    if (reviewPanel) {
                        renderSubmittedReviewBox(reviewPanel, submittedRating, submittedComment);
                    }

                    showSweetAlert(data.message || 'Cảm ơn bạn đã gửi đánh giá!', {
                        icon: 'success', title: 'Đánh giá thành công'
                    });
                } catch (error) {
                    showSweetAlert(error.message || 'Đã xảy ra lỗi khi gửi đánh giá.', {
                        icon: 'error', title: 'Không thể gửi đánh giá'
                    });
                } finally {
                    submitButton.disabled = false;
                }
            });
        });

        const showMoreBtn = document.getElementById('showMoreBtn');
        const showLessBtn = document.getElementById('showLessBtn');

        if (showMoreBtn) {
            showMoreBtn.addEventListener('click', function () {
                document.querySelectorAll('.item-hidden').forEach(item => {
                    item.classList.remove('d-none');
                });

                document.getElementById('showMoreContainer').classList.add('d-none');
                document.getElementById('showLessContainer').classList.remove('d-none');
            });
        }

        if (showLessBtn) {
            showLessBtn.addEventListener('click', function () {
                document.querySelectorAll('.item-hidden').forEach(item => {
                    item.classList.add('d-none');
                });

                document.getElementById('showLessContainer').classList.add('d-none');
                document.getElementById('showMoreContainer').classList.remove('d-none');

                const listGroup = document.querySelector('.list-group');
                if (listGroup) {
                    listGroup.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        }
    });
</script>
