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
                $selectedAuthorIds = array_map(
                    'intval',
                    $bookSelection['AuthorIDs'] ?? []
                );
                $authorRecordsById = array_column($authorChoices, null, 'ID');
                $adminAuthorRecords = array_values(array_filter(array_map(
                    fn($id) => $authorRecordsById[$id] ?? null,
                    $selectedAuthorIds
                )));
                $publisherRecordsById = array_column(
                    $publisherChoices,
                    null,
                    'ID'
                );
                $adminPublisherRecord = $publisherRecordsById[
                    (int) ($bookSelection['PublisherID'] ?? 0)
                ] ?? null;
                $hideDirectoryDisplay = true;
                $isEditMode = true;
                ?>

                <?php include __DIR__ . '/partials/product-form-fields.php'; ?>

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
                            <i class="fas fa-trash me-1"></i> Ẩn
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

    <div class="row g-4 mb-4">
        <div class="col-12">
            <section id="author-information-frame" class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin tác giả</h5>
                </div>
                <div class="card-body">
                    <?php if ($adminAuthorRecords): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($adminAuthorRecords as $author): ?>
                                <li class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-3">
                                            <?php if (!empty($author['AvatarURL'])): ?>
                                                <img src="<?= htmlspecialchars(s3_url($author['AvatarURL']), ENT_QUOTES, 'UTF-8') ?>"
                                                     alt="Ảnh đại diện <?= htmlspecialchars($author['Name'], ENT_QUOTES, 'UTF-8') ?>"
                                                     class="rounded-circle border"
                                                     loading="lazy"
                                                     style="width:56px;height:56px;object-fit:cover;">
                                            <?php else: ?>
                                                <div class="rounded-circle border bg-light text-secondary d-flex align-items-center justify-content-center"
                                                     aria-hidden="true"
                                                     style="width:56px;height:56px;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span class="fw-semibold">
                                                <?= htmlspecialchars($author['Name'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge <?= (int) $author['Status'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= (int) $author['Status'] === 1 ? 'Hiển thị' : 'Ẩn' ?>
                                            </span>
                                            <a href="/admin/authors/detail?id=<?= (int) $author['ID'] ?>"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Xem tác giả"
                                               aria-label="Xem tác giả">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="text-secondary small mt-1">
                                        <?= !empty($author['Description'])
                                            ? nl2br(htmlspecialchars($author['Description'], ENT_QUOTES, 'UTF-8'))
                                            : 'Chưa có thông tin giới thiệu.' ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-secondary mb-0">Sách chưa có thông tin tác giả.</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
        <div class="col-12">
            <section id="publisher-information-frame" class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin nhà xuất bản</h5>
                </div>
                <div class="card-body">
                    <?php if ($adminPublisherRecord): ?>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if (!empty($adminPublisherRecord['LogoURL'])): ?>
                                            <img src="<?= htmlspecialchars(s3_url($adminPublisherRecord['LogoURL']), ENT_QUOTES, 'UTF-8') ?>"
                                                 alt="Logo <?= htmlspecialchars($adminPublisherRecord['Name'], ENT_QUOTES, 'UTF-8') ?>"
                                                 class="rounded border"
                                                 loading="lazy"
                                                 style="width:56px;height:56px;object-fit:contain;">
                                        <?php else: ?>
                                            <div class="rounded border bg-light text-secondary d-flex align-items-center justify-content-center"
                                                 aria-hidden="true"
                                                 style="width:56px;height:56px;">
                                                <i class="fas fa-building"></i>
                                            </div>
                                        <?php endif; ?>
                                        <span class="fw-semibold">
                                            <?= htmlspecialchars($adminPublisherRecord['Name'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge <?= (int) $adminPublisherRecord['Status'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= (int) $adminPublisherRecord['Status'] === 1 ? 'Hiển thị' : 'Ẩn' ?>
                                        </span>
                                        <a href="/admin/publishers/detail?id=<?= (int) $adminPublisherRecord['ID'] ?>"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Xem nhà xuất bản"
                                           aria-label="Xem nhà xuất bản">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="text-secondary small mt-1">
                                    <?= !empty($adminPublisherRecord['Description'])
                                        ? nl2br(htmlspecialchars($adminPublisherRecord['Description'], ENT_QUOTES, 'UTF-8'))
                                        : 'Chưa có thông tin giới thiệu.' ?>
                                </div>
                            </li>
                        </ul>
                    <?php else: ?>
                        <p class="text-secondary mb-0">Sách chưa có thông tin nhà xuất bản.</p>
                    <?php endif; ?>
                </div>
            </section>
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
            const edit    = document.getElementById('author-edit');
            const fields  = document.getElementById('author-field-container');
            if (!edit) return;
            if (show) {
                if (fields) fields.classList.remove('d-none');
                edit.classList.remove('d-none');
                // enable tất cả select author
                edit.querySelectorAll('select').forEach(s => s.disabled = false);
                const addBtn = document.getElementById('add-author-btn');
                if (addBtn) addBtn.disabled = false;
            } else {
                if (fields) fields.classList.add('d-none');
                edit.classList.add('d-none');
                // disable tất cả select author
                edit.querySelectorAll('select').forEach(s => s.disabled = true);
                const addBtn = document.getElementById('add-author-btn');
                if (addBtn) addBtn.disabled = true;
            }
        }

        function showPublisherEdit(show) {
            const edit    = document.getElementById('publisher-edit');
            const fields  = document.getElementById('publisher-field-container');
            if (!edit) return;
            if (show) {
                if (fields) fields.classList.remove('d-none');
                edit.classList.remove('d-none');
                const sel = edit.querySelector('select');
                if (sel) sel.disabled = false;
            } else {
                if (fields) fields.classList.add('d-none');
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
                        Swal.fire({
                            title: 'Thành công',
                            text: data.message,
                            icon: 'success',
                            confirmButtonColor: '#e74c3c'
                        }).then(() => {
                            window.location.reload();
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

    // ── Ẩn và Hiện sản phẩm ──────────────────────────────────────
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
