<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Chỉnh sửa khuyến mãi</h1>
        <a href="/admin/promos" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form id="promo-form">
                <input type="hidden" name="id" value="<?= $promo['PromoID'] ?>">

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Name" class="form-label">Tên mã khuyến mãi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="Name" name="Name"
                                value="<?= htmlspecialchars($promo['Name']) ?>" required disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Discounted" class="form-label">Phần trăm giảm giá (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="Discounted" name="Discounted"
                                    value="<?= htmlspecialchars($promo['Discounted']) ?>"
                                    min="1" max="100" step="1" required disabled>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Type" class="form-label">Loại mã</label>
                            <select class="form-select" id="Type" name="Type" disabled>
                                <option value="manual" <?= ($promo['Type'] ?? 'manual') === 'manual' ? 'selected' : '' ?>>Manual (gán tay)</option>
                                <option value="auto_milestone" <?= ($promo['Type'] ?? '') === 'auto_milestone' ? 'selected' : '' ?>>Auto Milestone (tự động theo ngưỡng)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Scope" class="form-label">Phạm vi</label>
                            <select class="form-select" id="Scope" name="Scope" disabled>
                                <option value="public" <?= ($promo['Scope'] ?? 'public') === 'public' ? 'selected' : '' ?>>Public (tất cả người dùng)</option>
                                <option value="personal" <?= ($promo['Scope'] ?? '') === 'personal' ? 'selected' : '' ?>>Personal (gán riêng từng người)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- MilestoneAmount -->
                <div class="row" id="milestoneRow"
                    <?= ($promo['Type'] ?? 'manual') !== 'auto_milestone' ? 'style="display:none;"' : '' ?>>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="MilestoneAmount" class="form-label">Ngưỡng mua tích lũy (VNĐ)</label>
                            <input type="number" class="form-control" id="MilestoneAmount" name="MilestoneAmount"
                                value="<?= htmlspecialchars($promo['MilestoneAmount'] ?? '') ?>"
                                placeholder="VD: 5000000" min="0" step="1000" disabled>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="DateCreated" class="form-label">Ngày tạo</label>
                            <input type="date" class="form-control" id="DateCreated" name="DateCreated"
                                value="<?= htmlspecialchars($promo['DateCreated'] ?? '') ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ExpiryDate" class="form-label">Ngày hết hạn <span class="text-muted small">(để trống = không hạn)</span></label>
                            <input type="date" class="form-control" id="ExpiryDate" name="ExpiryDate"
                                value="<?= htmlspecialchars($promo['ExpiryDate'] ?? '') ?>" disabled>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="UsageLimit" class="form-label">Giới hạn lượt dùng <span class="text-muted small">(để trống = không giới hạn)</span></label>
                            <input type="number" class="form-control" id="UsageLimit" name="UsageLimit"
                                value="<?= htmlspecialchars($promo['UsageLimit'] ?? '') ?>"
                                placeholder="VD: 100" min="1" step="1" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Status" class="form-label">Trạng thái</label>
                            <select class="form-select" id="Status" name="Status" disabled>
                                <option value="1" <?= ($promo['Status'] ?? 1) == 1 ? 'selected' : '' ?>>Hoạt động</option>
                                <option value="0" <?= ($promo['Status'] ?? 1) == 0 ? 'selected' : '' ?>>Không hoạt động</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Usage stats (read-only) -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Số lượt đã dùng</label>
                            <input type="text" class="form-control-plaintext fw-bold" readonly
                                value="<?= (int)($promo['UsedCount'] ?? 0) ?> lượt">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-secondary me-2" id="cancel-btn" style="display:none;">
                        <i class="fas fa-times mr-2"></i> Hủy
                    </button>
                    <button type="submit" class="btn btn-primary me-2" id="save-btn" style="display:none;">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="loading-spinner"
                            role="status" aria-hidden="true"></span>
                        <i class="fas fa-save mr-2" id="save-icon"></i> Cập nhật
                    </button>
                    <button type="button" class="btn btn-primary" id="edit-btn">
                        <i class="fas fa-edit mr-2"></i> Chỉnh sửa
                    </button>
                    <?php if (($promo['Status'] ?? 1) == 1): ?>
                        <button type="button" class="btn btn-danger ms-2" id="delete-promo-btn">
                            <i class="fas fa-eye-slash me-1"></i> Ẩn
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-success ms-2" id="restore-promo-btn">
                            <i class="fas fa-eye me-1"></i> Hiện
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if (($promo['Scope'] ?? 'public') === 'personal'): ?>
    <!-- Assign promo to user (personal scope only) -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold">Gán mã cho người dùng</h6>
        </div>
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="assign-user-id" class="form-label">ID người dùng</label>
                    <input type="number" class="form-control" id="assign-user-id"
                        placeholder="Nhập UserID..." min="1">
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-primary w-100" id="assign-btn">
                        <i class="fas fa-user-plus me-1"></i> Gán mã
                    </button>
                </div>
                <div class="col-12">
                    <div id="assign-message" class="form-text mt-1"></div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form          = document.getElementById('promo-form');
        const editBtn       = document.getElementById('edit-btn');
        const saveBtn       = document.getElementById('save-btn');
        const cancelBtn     = document.getElementById('cancel-btn');
        const loadingSpinner = document.getElementById('loading-spinner');
        const saveIcon      = document.getElementById('save-icon');
        const typeSelect    = document.getElementById('Type');
        const milestoneRow  = document.getElementById('milestoneRow');
        const formFields    = form.querySelectorAll('input:not([name="id"]), select');

        // Show/hide milestone row based on Type
        function syncMilestoneRow() {
            if (milestoneRow) {
                milestoneRow.style.display = typeSelect.value === 'auto_milestone' ? '' : 'none';
            }
        }
        typeSelect.addEventListener('change', syncMilestoneRow);

        // Store original values for cancel
        const originalValues = {};
        formFields.forEach(field => { originalValues[field.name] = field.value; });

        editBtn.addEventListener('click', function () {
            formFields.forEach(field => { field.disabled = false; });
            editBtn.style.display = 'none';
            saveBtn.style.display = 'inline-block';
            cancelBtn.style.display = 'inline-block';
        });

        cancelBtn.addEventListener('click', function () {
            formFields.forEach(field => {
                field.value = originalValues[field.name] ?? field.value;
                field.disabled = true;
            });
            syncMilestoneRow();
            saveBtn.style.display = 'none';
            cancelBtn.style.display = 'none';
            editBtn.style.display = 'inline-block';
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

            let isValid = true;
            form.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    showInvalidFeedback(field, 'Trường này không được để trống');
                    isValid = false;
                }
            });

            const discounted = parseFloat(document.getElementById('Discounted').value);
            if (isNaN(discounted) || discounted < 1 || discounted > 100) {
                showInvalidFeedback(document.getElementById('Discounted'), 'Phần trăm giảm giá phải từ 1 đến 100');
                isValid = false;
            }

            if (!isValid) return;

            showConfirmation('Xác nhận thay đổi', 'Bạn có chắc chắn muốn lưu thay đổi cho khuyến mãi này không?', function () {
                saveBtn.disabled = true;
                loadingSpinner.classList.remove('d-none');
                saveIcon.classList.add('d-none');

                const formData = new FormData(form);
                const jsonData = Object.fromEntries(formData.entries());

                fetch('/admin/promos/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(jsonData)
                })
                .then(r => r.json())
                .then(data => {
                    saveBtn.disabled = false;
                    loadingSpinner.classList.add('d-none');
                    saveIcon.classList.remove('d-none');

                    if (data.success) {
                        showSuccess('Thành công', data.message);
                        formFields.forEach(field => {
                            originalValues[field.name] = field.value;
                            field.disabled = true;
                        });
                        syncMilestoneRow();
                        saveBtn.style.display = 'none';
                        cancelBtn.style.display = 'none';
                        editBtn.style.display = 'inline-block';
                    } else {
                        showError('Lỗi', data.message);
                    }
                })
                .catch(() => {
                    saveBtn.disabled = false;
                    loadingSpinner.classList.add('d-none');
                    saveIcon.classList.remove('d-none');
                    showError('Lỗi', 'Đã xảy ra lỗi, vui lòng thử lại sau.');
                });
            });
        });

        // ── Assign to user ────────────────────────────────────────
        const assignBtn = document.getElementById('assign-btn');
        if (assignBtn) {
            assignBtn.addEventListener('click', function () {
                const userIdInput = document.getElementById('assign-user-id');
                const msgEl       = document.getElementById('assign-message');
                const userId      = parseInt(userIdInput.value);

                if (!userId || userId < 1) {
                    msgEl.className = 'form-text text-danger mt-1';
                    msgEl.textContent = 'Vui lòng nhập UserID hợp lệ.';
                    return;
                }

                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang gán...';

                fetch('/api/promos/assign', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ userId, promoId: <?= intval($promo['PromoID']) ?> })
                })
                .then(r => r.json())
                .then(data => {
                    msgEl.className = data.success
                        ? 'form-text text-success mt-1'
                        : 'form-text text-danger mt-1';
                    msgEl.textContent = data.message;
                })
                .catch(() => {
                    msgEl.className = 'form-text text-danger mt-1';
                    msgEl.textContent = 'Lỗi kết nối. Vui lòng thử lại.';
                })
                .finally(() => {
                    this.disabled = false;
                    this.innerHTML = '<i class="fas fa-user-plus me-1"></i> Gán mã';
                });
            });
        }
    });

    // ── Ẩn / Hiện khuyến mãi ─────────────────────────────────────
    const promoId   = <?= intval($promo['PromoID']) ?>;
    const promoName = <?= json_encode($promo['Name']) ?>;

    function callPromoAction(endpoint, confirmTitle, confirmMsg) {
        showConfirmation(confirmTitle, confirmMsg, function () {
            const loading = Swal.fire({
                title: 'Đang xử lý...', allowOutsideClick: false,
                showConfirmButton: false, didOpen: () => Swal.showLoading()
            });
            fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: promoId })
            })
            .then(r => r.json())
            .then(data => {
                loading.close();
                if (data.success) {
                    Swal.fire({ title: 'Thành công', text: data.message, icon: 'success',
                        confirmButtonText: 'OK', confirmButtonColor: '#3085d6' })
                        .then(() => window.location.reload());
                } else {
                    showError('Lỗi', data.message);
                }
            })
            .catch(() => { loading.close(); showError('Lỗi', 'Đã xảy ra lỗi, vui lòng thử lại.'); });
        });
    }

    const deletePromoBtn = document.getElementById('delete-promo-btn');
    if (deletePromoBtn) {
        deletePromoBtn.addEventListener('click', function () {
            callPromoAction('/admin/promos/delete',
                'Xác nhận ẩn khuyến mãi',
                `Khuyến mãi "<strong>${promoName}</strong>" sẽ bị ẩn. Các đơn hàng cũ vẫn giữ nguyên thông tin.`);
        });
    }

    const restorePromoBtn = document.getElementById('restore-promo-btn');
    if (restorePromoBtn) {
        restorePromoBtn.addEventListener('click', function () {
            callPromoAction('/admin/promos/restore',
                'Xác nhận hiển thị lại',
                `Bạn có chắc chắn muốn hiển thị lại khuyến mãi "<strong>${promoName}</strong>"?`);
        });
    }
</script>
