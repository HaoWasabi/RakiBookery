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
        const form        = document.getElementById('product-form');
        const editBtn     = document.getElementById('edit-btn');
        const cancelBtn   = document.getElementById('cancel-btn');
        const saveBtn     = document.getElementById('save-btn');
        const loadingSpinner = document.getElementById('loading-spinner');
        const saveIcon    = document.getElementById('save-icon');

        // formFields: tất cả input/textarea/select NGOẠI TRỪ các select động
        const formFields = form.querySelectorAll(
            'input, textarea, select:not(.extra-category-select):not(.author-select):not(#publisher_select)'
        );

        // Lưu giá trị gốc
        const originalValues = {};
        formFields.forEach(field => {
            if (field.name && field.name !== 'BookID') {
                originalValues[field.name] = field.value;
            }
        });

        // --- Hàm toggle author/publisher display <-> edit ---
        function showAuthorEdit(show) {
            const display = document.getElementById('author-display');
            const edit    = document.getElementById('author-edit');
            if (!display || !edit) return;
            if (show) {
                display.classList.add('d-none');
                edit.classList.remove('d-none');
                // enable tất cả select author
                edit.querySelectorAll('select').forEach(s => s.disabled = false);
                const addBtn = document.getElementById('add-author-btn');
                if (addBtn) addBtn.disabled = false;
            } else {
                display.classList.remove('d-none');
                edit.classList.add('d-none');
                // disable tất cả select author
                edit.querySelectorAll('select').forEach(s => s.disabled = true);
                const addBtn = document.getElementById('add-author-btn');
                if (addBtn) addBtn.disabled = true;
            }
        }

        function showPublisherEdit(show) {
            const display = document.getElementById('publisher-display');
            const edit    = document.getElementById('publisher-edit');
            if (!display || !edit) return;
            if (show) {
                display.classList.add('d-none');
                edit.classList.remove('d-none');
                const sel = edit.querySelector('select');
                if (sel) sel.disabled = false;
            } else {
                display.classList.remove('d-none');
                edit.classList.add('d-none');
                const sel = edit.querySelector('select');
                if (sel) sel.disabled = true;
            }
        }

        // Ban đầu: disabled tất cả field + ẩn select author/publisher
        formFields.forEach(field => {
            if (field.name !== 'BookID') field.disabled = true;
        });
        form.querySelectorAll('.extra-category-select').forEach(s => s.disabled = true);
        const addExtraCatBtn = document.getElementById('add-extra-cat-btn');
        if (addExtraCatBtn) addExtraCatBtn.disabled = true;
        showAuthorEdit(false);
        showPublisherEdit(false);

        // --- Chỉnh sửa ---
        editBtn.addEventListener('click', function () {
            formFields.forEach(field => {
                if (field.name !== 'BookID') field.disabled = false;
            });
            form.querySelectorAll('.extra-category-select').forEach(s => s.disabled = false);
            if (addExtraCatBtn) addExtraCatBtn.disabled = false;
            showAuthorEdit(true);
            showPublisherEdit(true);

            saveBtn.style.display = 'block';
            cancelBtn.style.display = 'block';
            editBtn.style.display = 'none';
        });

        // --- Hủy ---
        cancelBtn.addEventListener('click', function () {
            document.getElementById('image').value = '';
            restorePreviewState(getInitialPreviewState('<?= $book['ImageURL'] ?>'));

            formFields.forEach(field => {
                if (originalValues[field.name] !== undefined) field.value = originalValues[field.name];
                if (field.name !== 'BookID') field.disabled = true;
                field.classList.remove('is-invalid');
            });
            form.querySelectorAll('.extra-category-select').forEach(s => s.disabled = true);
            if (addExtraCatBtn) addExtraCatBtn.disabled = true;
            showAuthorEdit(false);
            showPublisherEdit(false);

            saveBtn.style.display = 'none';
            cancelBtn.style.display = 'none';
            editBtn.style.display = 'block';
        });

        // --- Submit ---
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            // Validate required fields (chỉ những field visible + enabled)
            let isValid = true;
            form.querySelectorAll('[required]').forEach(field => {
                if (!field.disabled && !field.closest('.d-none') && !field.value.trim()) {
                    showInvalidFeedback(field, 'Trường này không được để trống');
                    isValid = false;
                }
            });
            if (!isValid) return;

            showConfirmation('Xác nhận thay đổi', 'Bạn có chắc chắn muốn lưu thay đổi cho sản phẩm này không?', function () {
                saveBtn.disabled = true;
                loadingSpinner.classList.remove('d-none');
                saveIcon.classList.add('d-none');

                const formData = new FormData();

                // Append các field thường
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

                // Append thể loại phụ
                form.querySelectorAll('.extra-category-select').forEach(sel => {
                    if (sel.value) formData.append('ExtraCategoryIDs[]', sel.value);
                });

                // Append AuthorIDs[] từ author-edit
                const authorEdit = document.getElementById('author-edit');
                if (authorEdit) {
                    authorEdit.querySelectorAll('select.author-select').forEach(sel => {
                        if (sel.value) formData.append('AuthorIDs[]', sel.value);
                    });
                }

                // Append PublisherID từ publisher-edit
                const publisherEdit = document.getElementById('publisher-edit');
                if (publisherEdit) {
                    const pubSel = publisherEdit.querySelector('select');
                    if (pubSel && pubSel.value) formData.append('PublisherID', pubSel.value);
                }

                // Ảnh
                const imageInput = document.getElementById('image');
                if (imageInput.files.length > 0) {
                    formData.append('image', imageInput.files[0]);
                } else {
                    const imageUrl = document.querySelector('input[name="ImageURL"]');
                    if (imageUrl && imageUrl.value) formData.append('ImageURL', imageUrl.value);
                }

                fetch('/api/products/update', {
                    method: 'POST',
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    saveBtn.disabled = false;
                    loadingSpinner.classList.add('d-none');
                    saveIcon.classList.remove('d-none');

                    if (data.success) {
                        showSuccess('Thành công', data.message);

                        formFields.forEach(field => {
                            if (field.name && field.name !== 'BookID') {
                                originalValues[field.name] = field.value;
                                field.disabled = true;
                            }
                        });
                        form.querySelectorAll('.extra-category-select').forEach(s => s.disabled = true);
                        if (addExtraCatBtn) addExtraCatBtn.disabled = true;
                        showAuthorEdit(false);
                        showPublisherEdit(false);

                        saveBtn.style.display = 'none';
                        cancelBtn.style.display = 'none';
                        editBtn.style.display = 'block';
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

    // ── Xóa/Ẩn và Hiện sản phẩm ──────────────────────────────────
    const bookId   = <?= intval($book['BookID']) ?>;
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
                    Swal.fire({ title: 'Thành công', text: successMsg, icon: 'success',
                        confirmButtonText: 'OK', confirmButtonColor: '#3085d6' })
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
