<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Thông tin sản phẩm</h1>
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Quay lại
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form id="product-form" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $book['BookID'] ?>">

                <?php
                $isEditMode = true;
                include __DIR__ . '/partials/product-form-fields.php';
                ?>

                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-secondary me-2" id="cancel-btn" style="display: none;">
                        <i class="fas fa-times mr-2"></i> Hủy
                    </button>
                    <button type="submit" class="btn btn-primary" id="save-btn" style="display: none;">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="loading-spinner" role="status"
                            aria-hidden="true"></span>
                        <i class="fas fa-save mr-2" id="save-icon"></i> Cập nhật
                    </button>
                    <button type="button" class="btn btn-primary" id="edit-btn">
                        <i class="fas fa-edit mr-2"></i> Chỉnh sửa
                    </button>
                    <?php if ($book['Status'] == 1): ?>
                        <button type="button" class="btn btn-danger ms-2" id="delete-btn">
                            <i class="fas fa-trash me-1"></i> Xóa/Ẩn
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-success ms-2" id="restore-btn">
                            <i class="fas fa-undo me-1"></i> Hiện
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('product-form');
        const editBtn = document.getElementById('edit-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        const saveBtn = document.getElementById('save-btn');
        const loadingSpinner = document.getElementById('loading-spinner');
        const saveIcon = document.getElementById('save-icon');

        // Lấy formFields KHÔNG bao gồm các select thể loại phụ động
        // (sẽ được xử lý riêng khi submit)
        const formFields = form.querySelectorAll('input, textarea, select:not(.extra-category-select)');

        // Store original values to check for changes
        const originalValues = {};
        formFields.forEach(field => {
            if (field.name && field.name !== 'BookID') {
                originalValues[field.name] = field.value;
            }
        });

        // Initially disable all form fields (trừ select thể loại phụ — xử lý riêng)
        formFields.forEach(field => {
            if (field.name !== 'BookID') {
                field.disabled = true;
            }
        });

        // Disable cả các select thể loại phụ ban đầu
        form.querySelectorAll('.extra-category-select').forEach(sel => {
            sel.disabled = true;
        });
        // Disable nút thêm/xóa thể loại phụ ban đầu
        const addExtraCatBtn = document.getElementById('add-extra-cat-btn');
        if (addExtraCatBtn) addExtraCatBtn.disabled = true;

        // Edit button click handler
        editBtn.addEventListener('click', function () {
            formFields.forEach(field => {
                if (field.name !== 'BookID') {
                    field.disabled = false;
                }
            });
            // Enable select thể loại phụ và nút thêm
            form.querySelectorAll('.extra-category-select').forEach(sel => {
                sel.disabled = false;
            });
            if (addExtraCatBtn) addExtraCatBtn.disabled = false;

            saveBtn.style.display = 'block';
            cancelBtn.style.display = 'block';
            editBtn.style.display = 'none';
        });

        // Cancel button click handler
        cancelBtn.addEventListener('click', function () {
            document.getElementById('image').value = '';
            restorePreviewState(getInitialPreviewState('<?= $book['ImageURL'] ?>'));

            formFields.forEach(field => {
                if (originalValues[field.name]) {
                    field.value = originalValues[field.name];
                }
                if (field.name !== 'BookID') {
                    field.disabled = true;
                }
                field.classList.remove('is-invalid');
            });
            form.querySelectorAll('.extra-category-select').forEach(sel => {
                sel.disabled = true;
            });
            if (addExtraCatBtn) addExtraCatBtn.disabled = true;

            saveBtn.style.display = 'none';
            cancelBtn.style.display = 'none';
            editBtn.style.display = 'block';
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            let isValid = true;

            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    showInvalidFeedback(field, 'Trường này không được để trống');
                    isValid = false;
                }
            });

            if (!isValid) {
                return;
            }

            showConfirmation('Xác nhận thay đổi', 'Bạn có chắc chắn muốn lưu thay đổi cho sản phẩm này không?', function () {
                saveBtn.disabled = true;
                loadingSpinner.classList.remove('d-none');
                saveIcon.classList.add('d-none');

                const formData = new FormData();

                // Append tất cả field thường (đã include disabled)
                formFields.forEach(field => {
                    if (!field.name) return;
                    if (field.type === 'checkbox') {
                        if (field.checked) formData.append(field.name, field.value);
                        return;
                    }
                    if (field.type === 'radio') {
                        if (field.checked) formData.append(field.name, field.value);
                        return;
                    }
                    if (field.type === 'text' || field.tagName.toLowerCase() === 'textarea') {
                        formData.append(field.name, field.value.trim());
                        return;
                    }
                    formData.append(field.name, field.value);
                });

                // Append các select thể loại phụ — đọc trực tiếp từ DOM (không qua formFields)
                // Chỉ append những dòng có giá trị (khác rỗng)
                form.querySelectorAll('.extra-category-select').forEach(function (sel) {
                    if (sel.value && sel.value !== '') {
                        formData.append('ExtraCategoryIDs[]', sel.value);
                    }
                });

                // Handle file input separately
                const imageInput = document.getElementById('image');
                if (imageInput.files.length > 0) {
                    formData.append('image', imageInput.files[0]);
                } else {
                    const imageUrl = document.querySelector('input[name="ImageURL"]');
                    if (imageUrl && imageUrl.value) {
                        formData.append('ImageURL', imageUrl.value);
                    }
                }

                fetch('/api/products/update', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        saveBtn.disabled = false;
                        loadingSpinner.classList.add('d-none');
                        saveIcon.classList.remove('d-none');

                        if (data.success) {
                            showSuccess('Thành công', data.message);

                            formFields.forEach(field => {
                                if (field.name && field.name !== 'BookID') {
                                    originalValues[field.name] = field.value;
                                }
                            });
                            formFields.forEach(field => {
                                if (field.name !== 'BookID') {
                                    field.disabled = true;
                                }
                            });
                            form.querySelectorAll('.extra-category-select').forEach(sel => {
                                sel.disabled = true;
                            });
                            if (addExtraCatBtn) addExtraCatBtn.disabled = true;

                            saveBtn.style.display = 'none';
                            cancelBtn.style.display = 'none';
                            editBtn.style.display = 'block';
                        } else {
                            showError('Lỗi', data.message);
                        }
                    })
                    .catch(error => {
                        saveBtn.disabled = false;
                        loadingSpinner.classList.add('d-none');
                        saveIcon.classList.remove('d-none');

                        showError('Lỗi', 'Đã xảy ra lỗi, vui lòng thử lại sau.');
                        console.error('Error:', error);
                    });
            });
        });
    });

    // ── Xóa/Ẩn và Hiện sản phẩm ──────────────────────────────────
    const bookId = <?= intval($book['BookID']) ?>;
    const bookName = <?= json_encode($book['Name']) ?>;

    function callProductAction(action, confirmTitle, confirmMsg, successMsg) {
        showConfirmation(confirmTitle, confirmMsg, function () {
            const loadingSwal = Swal.fire({
                title: 'Đang xử lý...', allowOutsideClick: false,
                allowEscapeKey: false, showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });
            fetch('/api/products/delete', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: bookId, action })
            })
            .then(r => r.json())
            .then(data => {
                loadingSwal.close();
                if (data.success) {
                    Swal.fire({ title: 'Thành công', text: successMsg, icon: 'success', confirmButtonText: 'OK', confirmButtonColor: '#3085d6' })
                        .then(() => window.location.reload());
                } else {
                    showError('Lỗi', data.message);
                }
            })
            .catch(() => { loadingSwal.close(); showError('Lỗi', 'Đã xảy ra lỗi khi xử lý yêu cầu.'); });
        });
    }

    const deleteBtn = document.getElementById('delete-btn');
    if (deleteBtn) {
        deleteBtn.addEventListener('click', function () {
            callProductAction('delete', 'Xác nhận xóa sản phẩm',
                'Nếu sản phẩm đã được bán/đặt trước đó, nó sẽ bị ẩn.',
                'Sản phẩm đã được ẩn thành công.');
        });
    }

    const restoreBtn = document.getElementById('restore-btn');
    if (restoreBtn) {
        restoreBtn.addEventListener('click', function () {
            callProductAction('restore', 'Xác nhận hiển thị lại sản phẩm',
                `Bạn có chắc chắn muốn hiển thị lại sản phẩm "${bookName}"?`,
                'Sản phẩm đã được hiển thị lại thành công.');
        });
    }
</script>
