<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Thêm khuyến mãi mới</h1>
        <a href="/admin/promos" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form id="promo-form">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Name" class="form-label">Tên mã khuyến mãi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="Name" name="Name"
                                    placeholder="VD: SALE10, SUMMER20..." required
                                    oninvalid="this.setCustomValidity('Vui lòng nhập tên mã khuyến mãi')"
                                    oninput="this.setCustomValidity('')">
                                <button type="button" class="btn btn-outline-secondary" id="generate-code-btn"
                                    title="Sinh mã ngẫu nhiên khó đoán">
                                    <i class="fas fa-random me-1"></i> Sinh mã
                                </button>
                            </div>
                            <div class="form-text">Tên mã khuyến mãi phải duy nhất, không phân biệt hoa thường.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="DiscountType" class="form-label">Loại giảm giá</label>
                            <select class="form-select" id="DiscountType" name="DiscountType">
                                <option value="percent" selected>Theo phần trăm (%)</option>
                                <option value="fixed">Số tiền cố định (VNĐ)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Discounted" class="form-label"><span id="discountedLabel">Phần trăm giảm giá (%)</span> <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="Discounted" name="Discounted"
                                    placeholder="VD: 10" min="1" max="100" step="1" required
                                    oninput="this.setCustomValidity('')">
                                <span class="input-group-text" id="discountedUnit">%</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" id="maxDiscountCol">
                        <div class="mb-3">
                            <label for="MaxDiscount" class="form-label">Giảm tối đa (VNĐ) <span class="text-muted small">(để trống = không giới hạn)</span></label>
                            <input type="number" class="form-control" id="MaxDiscount" name="MaxDiscount"
                                placeholder="VD: 50000" min="1" step="1">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Type" class="form-label">Loại mã</label>
                            <select class="form-select" id="Type" name="Type">
                                <option value="manual" selected>Manual (gán tay)</option>
                                <option value="auto_milestone">Auto Milestone (tự động theo ngưỡng)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Scope" class="form-label">Phạm vi</label>
                            <select class="form-select" id="Scope" name="Scope">
                                <option value="public" selected>Public (tất cả người dùng)</option>
                                <option value="personal">Personal (gán riêng từng người)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- MilestoneAmount - only visible for auto_milestone -->
                <div class="row" id="milestoneRow" style="display:none;">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="MilestoneAmount" class="form-label">Ngưỡng mua tích lũy (VNĐ)</label>
                            <input type="number" class="form-control" id="MilestoneAmount" name="MilestoneAmount"
                                placeholder="VD: 5000000" min="0" step="1000">
                            <div class="form-text">Tổng tiền đơn hàng thành công để hệ thống tự phát mã này.</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="DateCreated" class="form-label">Ngày tạo</label>
                            <input type="date" class="form-control" id="DateCreated" name="DateCreated"
                                value="<?= htmlspecialchars(Promo::today()) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="MinOrderAmount" class="form-label">Đơn tối thiểu (VNĐ) <span class="text-muted small">(để trống = không yêu cầu)</span></label>
                            <input type="number" class="form-control" id="MinOrderAmount" name="MinOrderAmount"
                                placeholder="VD: 200000" min="0" step="1">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="StartDate" class="form-label">Ngày bắt đầu <span class="text-muted small">(để trống = áp dụng ngay)</span></label>
                            <input type="date" class="form-control" id="StartDate" name="StartDate">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ExpiryDate" class="form-label">Ngày hết hạn <span class="text-muted small">(để trống = không hạn)</span></label>
                            <input type="date" class="form-control" id="ExpiryDate" name="ExpiryDate">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="UsageLimit" class="form-label">Tổng lượt dùng <span class="text-muted small">(để trống = không giới hạn)</span></label>
                            <input type="number" class="form-control" id="UsageLimit" name="UsageLimit"
                                placeholder="VD: 100" min="1" step="1">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="PerUserLimit" class="form-label">Số lần mỗi người dùng <span class="text-muted small">(để trống = mọi đơn hàng)</span></label>
                            <input type="number" class="form-control" id="PerUserLimit" name="PerUserLimit"
                                value="1" min="1" step="1">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="Status" class="form-label">Trạng thái</label>
                            <select class="form-select" id="Status" name="Status">
                                <option value="1" selected>Hoạt động</option>
                                <option value="0">Không hoạt động</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-secondary me-2"
                        onclick="window.location.href='/admin/promos'">
                        <i class="fas fa-times mr-2"></i> Hủy
                    </button>
                    <button type="submit" class="btn btn-primary" id="save-btn">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="loading-spinner"
                            role="status" aria-hidden="true"></span>
                        <i class="fas fa-save mr-2" id="save-icon"></i> Lưu khuyến mãi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form          = document.getElementById('promo-form');
        const saveBtn       = document.getElementById('save-btn');
        const loadingSpinner = document.getElementById('loading-spinner');
        const saveIcon      = document.getElementById('save-icon');
        const typeSelect    = document.getElementById('Type');
        const milestoneRow  = document.getElementById('milestoneRow');
        const discountType  = document.getElementById('DiscountType');
        const discounted    = document.getElementById('Discounted');

        // Show/hide milestone field based on Type
        typeSelect.addEventListener('change', function () {
            milestoneRow.style.display = this.value === 'auto_milestone' ? '' : 'none';
        });

        // Đổi nhãn, đơn vị và giới hạn ô giá trị theo loại giảm giá
        function syncDiscountType() {
            const isPercent = discountType.value === 'percent';
            document.getElementById('discountedLabel').textContent = isPercent ? 'Phần trăm giảm giá (%)' : 'Số tiền giảm (VNĐ)';
            document.getElementById('discountedUnit').textContent  = isPercent ? '%' : '₫';
            document.getElementById('maxDiscountCol').style.display = isPercent ? '' : 'none';
            discounted.max  = isPercent ? '100' : '';
            discounted.step = '1';
            discounted.placeholder = isPercent ? 'VD: 10' : 'VD: 50000';
        }
        discountType.addEventListener('change', syncDiscountType);
        syncDiscountType();

        // Sinh mã ngẫu nhiên dạng RAKI-XXXXXX, bỏ các ký tự dễ nhầm (0/O, 1/I/L)
        document.getElementById('generate-code-btn').addEventListener('click', function () {
            const chars = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
            const bytes = crypto.getRandomValues(new Uint8Array(6));
            let code = 'RAKI-';
            bytes.forEach(b => { code += chars[b % chars.length]; });
            const nameInput = document.getElementById('Name');
            nameInput.value = code;
            nameInput.setCustomValidity('');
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

            const value = parseFloat(discounted.value);
            if (discountType.value === 'percent' && (isNaN(value) || value < 1 || value > 100)) {
                showInvalidFeedback(discounted, 'Phần trăm giảm giá phải từ 1 đến 100');
                isValid = false;
            }
            if (discountType.value === 'fixed' && (isNaN(value) || value < 1)) {
                showInvalidFeedback(discounted, 'Số tiền giảm phải lớn hơn 0');
                isValid = false;
            }

            const startDate  = document.getElementById('StartDate').value;
            const expiryDate = document.getElementById('ExpiryDate').value;
            if (startDate && expiryDate && startDate > expiryDate) {
                showInvalidFeedback(document.getElementById('StartDate'), 'Ngày bắt đầu phải trước hoặc bằng ngày hết hạn');
                isValid = false;
            }

            if (!isValid) return;

            showConfirmation('Xác nhận thêm mới', 'Bạn có chắc chắn muốn thêm khuyến mãi này không?', function () {
                saveBtn.disabled = true;
                loadingSpinner.classList.remove('d-none');
                saveIcon.classList.add('d-none');

                const formData = new FormData(form);
                const jsonData = Object.fromEntries(formData.entries());

                fetch('/admin/promos/add', {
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
                        Swal.fire({
                            title: 'Thành công',
                            text: data.message,
                            icon: 'success',
                            confirmButtonText: 'Quay về danh sách',
                            confirmButtonColor: '#3085d6'
                        }).then(() => {
                            window.location.href = data.redirect || '/admin/promos';
                        });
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
    });
</script>
