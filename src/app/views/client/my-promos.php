<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="account-sidebar card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Tài khoản của tôi</h4>
                </div>
                <div class="list-group list-group-flush">
                    <a href="/my-account" class="list-group-item list-group-item-action">
                        <i class="fas fa-user me-2"></i> Thông tin tài khoản
                    </a>
                    <a href="/my-account/order-history" class="list-group-item list-group-item-action">
                        <i class="fas fa-clipboard-list me-2"></i> Lịch sử đơn hàng
                    </a>
                    <a href="/my-account/promos" class="list-group-item list-group-item-action active">
                        <i class="fas fa-tag me-2"></i> Khuyến mãi của tôi
                    </a>
                    <a href="/cart" class="list-group-item list-group-item-action">
                        <i class="fas fa-shopping-cart me-2"></i> Giỏ hàng
                    </a>
                    <a href="/logout" class="list-group-item list-group-item-action text-danger" id="sidebar-logout">
                        <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Khuyến mãi của tôi</h4>
                    <span class="text-muted small">Mã có thể dùng khi thanh toán</span>
                </div>
                <div class="card-body">
                    <?php if (empty($promos)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-tag fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">Bạn chưa có mã khuyến mãi nào.</p>
                            <p class="small">Mua hàng để nhận mã ưu đãi!</p>
                        </div>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($promos as $promo): ?>
                                <?php
                                $available  = (bool) $promo['available'];
                                $dateText   = !empty($promo['StartDate'])
                                    ? 'Từ ' . date('d/m/Y', strtotime($promo['StartDate'])) . ' '
                                    : '';
                                $expiryText = $dateText . (!empty($promo['ExpiryDate'])
                                    ? ($dateText ? 'đến ' : 'HSD: ') . date('d/m/Y', strtotime($promo['ExpiryDate']))
                                    : ($dateText ? '' : 'Không giới hạn thời gian'));
                                $limitText  = $promo['UsageLimit']
                                    ? 'Còn ' . max(0, (int)$promo['UsageLimit'] - (int)$promo['UsedCount']) . '/' . $promo['UsageLimit'] . ' lượt'
                                    : 'Không giới hạn lượt';
                                $perUserText = $promo['UserRemaining'] === null
                                    ? 'Dùng không giới hạn số lần'
                                    : 'Bạn còn ' . (int)$promo['UserRemaining'] . '/' . (int)$promo['PerUserLimit'] . ' lần dùng';
                                $minOrderText = !empty($promo['MinOrderAmount'])
                                    ? 'Đơn từ ' . number_format((float)$promo['MinOrderAmount'], 0, ',', '.') . 'đ'
                                    : '';
                                $reasonText = match($promo['reason'] ?? '') {
                                    'expired'       => 'Đã hết hạn',
                                    'not_started'   => 'Chưa đến ngày áp dụng',
                                    'limit_reached' => 'Đã hết lượt',
                                    'already_used'  => 'Bạn đã dùng hết lượt',
                                    default         => 'Không khả dụng',
                                };
                                ?>
                                <div class="col-md-6">
                                    <div class="card h-100 border <?= $available ? 'border-danger' : 'border-secondary opacity-50' ?>">
                                        <div class="card-body d-flex flex-column gap-2">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <span class="fs-5 fw-bold <?= $available ? 'text-danger' : 'text-muted' ?>">
                                                    <?= htmlspecialchars($promo['Name']) ?>
                                                </span>
                                                <span class="badge <?= $available ? 'bg-danger' : 'bg-secondary' ?> fs-6">
                                                    <?= htmlspecialchars($promo['Label']) ?>
                                                </span>
                                            </div>
                                            <div class="small text-muted">
                                                <i class="fas fa-clock me-1"></i><?= htmlspecialchars($expiryText) ?>
                                            </div>
                                            <?php if ($minOrderText !== ''): ?>
                                            <div class="small text-muted">
                                                <i class="fas fa-receipt me-1"></i><?= htmlspecialchars($minOrderText) ?>
                                            </div>
                                            <?php endif; ?>
                                            <div class="small text-muted">
                                                <i class="fas fa-ticket-alt me-1"></i><?= htmlspecialchars($limitText) ?>
                                            </div>
                                            <div class="small text-muted">
                                                <i class="fas fa-user-check me-1"></i><?= htmlspecialchars($perUserText) ?>
                                            </div>
                                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                                <?php if ($available): ?>
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger copy-promo-btn"
                                                        data-code="<?= htmlspecialchars($promo['Name']) ?>">
                                                        <i class="fas fa-copy me-1"></i> Sao chép mã
                                                    </button>
                                                    <a href="/cart/checkout" class="btn btn-sm btn-danger">
                                                        Dùng ngay
                                                    </a>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-ban me-1"></i><?= $reasonText ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.copy-promo-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const code = this.dataset.code;
            navigator.clipboard.writeText(code).then(() => {
                const original = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check me-1"></i> Đã sao chép';
                this.classList.replace('btn-outline-danger', 'btn-success');
                setTimeout(() => {
                    this.innerHTML = original;
                    this.classList.replace('btn-success', 'btn-outline-danger');
                }, 2000);
            });
        });
    });
});
</script>
