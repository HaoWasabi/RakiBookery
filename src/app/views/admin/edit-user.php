<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            Thông tin người dùng
            <?php if (!empty($isSelf)): ?>
                <span class="badge bg-primary ms-2" style="font-size: 0.6em; vertical-align: middle;">
                    <i class="fas fa-user-circle me-1"></i>Tài khoản của tôi
                </span>
            <?php endif; ?>
        </h1>
        <div class="d-flex gap-2">
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form id="user-form">
                <input type="hidden" name="id" value="<?= $user['UserID'] ?>">

                <?php
                $isEditMode = true;
                include __DIR__ . '/partials/user-form-fields.php';
                ?>

                <!-- Hidden password inputs (không hiển thị, chỉ để JS không lỗi) -->
                <div style="display:none;">
                    <input type="password" id="password" name="Password">
                    <input type="password" id="confirm_password" name="confirm_password">
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <?php if (!empty($isSelf)): ?>
                    <!-- Trang cá nhân admin: có nút Chỉnh sửa -->
                    <button type="button" class="btn btn-secondary me-2" id="cancel-btn" style="display: none;">
                        <i class="fas fa-times mr-2"></i> Hủy
                    </button>
                    <button type="submit" id="submitBtn" class="btn btn-primary" style="display: none;">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"
                            id="submitSpinner"></span>
                        <i class="fas fa-save mr-2" id="submitIcon"></i> <span id="submitText">Cập nhật</span>
                    </button>
                    <button type="button" class="btn btn-primary" id="edit-btn">
                        <i class="fas fa-edit mr-2"></i> Chỉnh sửa
                    </button>
                    <?php else: ?>
                    <!-- Trang user/admin khác: nút Khóa/Mở khóa -->
                    <?php $canToggle = !($user['Role'] === 'admin' && ($adminCount ?? 2) <= 1); ?>
                    <button type="button"
                        class="btn <?= $user['Status'] == 1 ? 'btn-warning' : 'btn-success' ?>"
                        id="toggle-status-btn"
                        <?= $canToggle ? '' : 'disabled title="Không thể khóa tài khoản admin duy nhất"' ?>>
                        <i class="fas fa-<?= $user['Status'] == 1 ? 'lock' : 'unlock' ?> me-1"></i>
                        <?= $user['Status'] == 1 ? 'Khóa' : 'Mở khóa' ?>
                    </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('user-form');
        const formFields = form.querySelectorAll('input, textarea, select');

        // Khóa tất cả các field khi tải trang (cả isSelf lẫn trang khác)
        formFields.forEach(field => {
            if (field.name !== 'id') {
                field.disabled = true;
            }
        });

        <?php if (!empty($isSelf)): ?>
        // ── Chỉ chạy khi là trang cá nhân admin ──────────────────────
        const editBtn = document.getElementById('edit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        const submitBtn = document.getElementById('submitBtn');
        const submitSpinner = document.getElementById('submitSpinner');
        const submitText = document.getElementById('submitText');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const phoneRegex = /^(?:\+84|0)([0-9]{9})$/;

        // Store original values
        const originalValues = {};
        formFields.forEach(field => {
            if (field.name && field.name !== 'id' && field.name !== 'Password') {
                originalValues[field.name] = field.value;
            }
        });

        // Edit button click handler
        editBtn.addEventListener('click', function () {
            formFields.forEach(field => {
                if (field.name !== 'id' && field.name !== 'Role' && field.name !== 'Password' && field.name !== 'confirm_password') {
                    field.disabled = false;
                }
            });
            submitBtn.style.display = 'block';
            cancelBtn.style.display = 'block';
            editBtn.style.display = 'none';
        });

        // Cancel button click handler
        cancelBtn.addEventListener('click', function () {
            formFields.forEach(field => {
                if (originalValues[field.name] !== undefined) {
                    field.value = originalValues[field.name];
                }
                if (field.name !== 'id') {
                    field.disabled = true;
                }
                field.classList.remove('is-invalid');
            });
            submitBtn.style.display = 'none';
            cancelBtn.style.display = 'none';
            editBtn.style.display = 'block';
        });

        const disableFields = () => {
            formFields.forEach(field => {
                if (field.name !== 'id') {
                    field.disabled = true;
                }
            });
        };

        // Form validation and submission
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            let isValid = true;

            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.disabled && !field.value.trim()) {
                    showInvalidFeedback(field, 'Trường này không được để trống');
                    isValid = false;
                }
            });

            if (phoneInput.value && !phoneRegex.test(phoneInput.value)) {
                showInvalidFeedback(phoneInput, 'Số điện thoại không hợp lệ');
                isValid = false;
            }

            if (!isValid) return;

            showConfirmation(
                'Xác nhận cập nhật',
                'Bạn có chắc chắn muốn cập nhật thông tin?',
                function () {
                    submitBtn.disabled = true;
                    submitSpinner.classList.remove('d-none');
                    submitText.textContent = 'Đang xử lý...';

                    const formData = new FormData(form);

                    formFields.forEach(field => {
                        if (field.name && (field.type === 'text' || field.tagName.toLowerCase() === 'textarea')) {
                            formData.set(field.name, field.value.trim());
                        }
                    });

                    fetch('/api/users/update', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            submitBtn.disabled = false;
                            submitSpinner.classList.add('d-none');
                            submitText.textContent = 'Cập nhật';

                            if (data.success) {
                                showSuccess('Thành công', data.message);

                                formFields.forEach(field => {
                                    if (field.name && field.name !== 'id' && field.name !== 'Password') {
                                        originalValues[field.name] = field.value;
                                    }
                                });

                                disableFields();
                                submitBtn.style.display = 'none';
                                cancelBtn.style.display = 'none';
                                editBtn.style.display = 'block';
                            } else {
                                if (data.error === 'phone_exists') {
                                    showInvalidFeedback(phoneInput, 'Số điện thoại này đã được sử dụng bởi người dùng khác');
                                } else if (data.error === 'email_exists') {
                                    showInvalidFeedback(emailInput, 'Email này đã được sử dụng bởi người dùng khác');
                                } else {
                                    showError('Lỗi', data.message);
                                }
                            }
                        })
                        .catch(error => {
                            submitBtn.disabled = false;
                            submitSpinner.classList.add('d-none');
                            submitText.textContent = 'Cập nhật';
                            showError('Lỗi', 'Đã xảy ra lỗi khi xử lý yêu cầu. Vui lòng thử lại sau.');
                            console.error('Error:', error);
                        });
                }
            );
        });
        <?php endif; ?>
    });

    // ── Khóa / Mở khóa tài khoản ─────────────────────────────────
    const toggleStatusBtn = document.getElementById('toggle-status-btn');
    if (toggleStatusBtn) {
        const userId   = <?= intval($user['UserID']) ?>;
        const userName = <?= json_encode($user['Name']) ?>;
        const currentStatus = <?= intval($user['Status']) ?>;

        toggleStatusBtn.addEventListener('click', function () {
            const action = currentStatus == 1 ? 'khóa' : 'mở khóa';
            showConfirmation(
                `Xác nhận ${action} tài khoản`,
                `Bạn có chắc chắn muốn ${action} tài khoản của "${userName}"?`,
                function () {
                    const loadingSwal = Swal.fire({
                        title: 'Đang xử lý...', allowOutsideClick: false,
                        allowEscapeKey: false, showConfirmButton: false,
                        didOpen: () => Swal.showLoading()
                    });
                    fetch('/api/users/toggle-status', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ UserID: userId })
                    })
                    .then(r => r.json())
                    .then(data => {
                        loadingSwal.close();
                        if (data.success) {
                            Swal.fire({ title: 'Thành công', text: data.message, icon: 'success', confirmButtonText: 'OK', confirmButtonColor: '#3085d6' })
                                .then(() => window.location.reload());
                        } else {
                            showError('Lỗi', data.message);
                        }
                    })
                    .catch(() => { loadingSwal.close(); showError('Lỗi', 'Đã xảy ra lỗi khi xử lý yêu cầu.'); });
                }
            );
        });
    }
</script>
