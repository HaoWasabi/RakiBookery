<?php
$esc = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$kind = $directoryKind;
$label = $kind === 'authors' ? 'tác giả' : 'nhà xuất bản';
$imageField = $kind === 'authors' ? 'AvatarURL' : 'LogoURL';
$imageLabel = $kind === 'authors' ? 'Ảnh đại diện' : 'Logo';
$base = '/admin/' . $kind;
$isList = $directoryAction === 'list';
$profile = $directoryProfile;
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <?= $isList ? 'Quản lý' : ($profile ? 'Chi tiết' : 'Thêm') ?>
            <?= $label ?>
        </h1>
        <?php if ($isList): ?>
            <a class="btn btn-primary" href="<?= $base . '/add' ?>">
                Thêm <?= $label ?>
            </a>
        <?php else: ?>
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Quay lại
            </a>
        <?php endif; ?>
    </div>

    <?php if ($isList): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Tìm kiếm &amp; Lọc</h6>
            </div>
            <div class="card-body">
                <form id="filterForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="directoryQuery" class="form-label">
                                Tên <?= $label ?>
                            </label>
                            <input id="directoryQuery"
                                   class="form-control"
                                   maxlength="255"
                                   value="<?= $esc($directoryQuery) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="directoryStatus" class="form-label">
                                Trạng thái
                            </label>
                            <select id="directoryStatus" class="form-select">
                                <option value="">Tất cả</option>
                                <option value="1"
                                    <?= $directoryStatus === '1' ? 'selected' : '' ?>>
                                    Hiển thị
                                </option>
                                <option value="0"
                                    <?= $directoryStatus === '0' ? 'selected' : '' ?>>
                                    Ẩn
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button"
                                id="resetFilterBtn"
                                class="btn btn-secondary me-2">
                            <i class="fas fa-redo mr-2"></i> Đặt lại
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search mr-2"></i> Tìm kiếm
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <input id="directoryCsrfToken"
               type="hidden"
               value="<?= $esc($_SESSION['directory_csrf'] ?? '') ?>">

        <div id="loading-indicator" class="text-center my-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
            <p class="mt-2">Đang tải danh sách <?= $label ?>...</p>
        </div>

        <div id="directoryError"
             class="alert alert-danger d-none"
             role="alert"></div>

        <div class="card mb-4 d-none" id="data-container">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="directoryTable"
                           class="table table-bordered table-hover w-100">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Tên <?= $label ?></th>
                                <th>Số sách</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-body">
                        <form id="directoryForm"
                              action="/api/directory/<?= $kind ?>/save">
                            <input type="hidden"
                                   name="id"
                                   value="<?= $profile ? (int) $profile['ID'] : '' ?>">
                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= $esc($_SESSION['directory_csrf']) ?>">

                            <div class="mb-3">
                                <label for="directoryName" class="form-label">
                                    Tên <?= $label ?>
                                </label>
                                <input id="directoryName"
                                       name="Name"
                                       class="form-control"
                                       required
                                       maxlength="255"
                                       <?= $profile ? 'disabled' : '' ?>
                                       value="<?= $esc($profile['Name'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="directoryImageInput" class="form-label">
                                    <?= $imageLabel ?>
                                </label>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div id="directoryImagePlaceholder"
                                         class="border rounded d-flex align-items-center justify-content-center text-muted <?= !empty($profile[$imageField]) ? 'd-none' : '' ?>"
                                         style="width:96px;height:96px;">
                                        <i class="fas <?= $kind === 'authors' ? 'fa-user' : 'fa-building' ?> fa-2x"></i>
                                    </div>
                                    <img id="directoryImagePreview"
                                         src="<?= $esc($profile[$imageField] ?? '') ?>"
                                         alt="<?= $esc($imageLabel . ' ' . ($profile['Name'] ?? '')) ?>"
                                         class="border rounded <?= empty($profile[$imageField]) ? 'd-none' : '' ?>"
                                         data-current-url="<?= $esc($profile[$imageField] ?? '') ?>"
                                         style="width:96px;height:96px;object-fit:contain;">
                                    <div>
                                        <input id="directoryImageInput"
                                               name="image"
                                               type="file"
                                               class="form-control"
                                               accept="image/jpeg,image/png,image/gif,image/webp"
                                               <?= $profile ? 'disabled' : '' ?>>
                                        <div class="form-text">JPG, PNG, GIF hoặc WEBP; tối đa 5 MB.</div>
                                        <button id="removeDirectoryImage"
                                                type="button"
                                                class="btn btn-sm btn-outline-danger mt-2 d-none">
                                            Gỡ ảnh
                                        </button>
                                    </div>
                                </div>
                                <input id="removeDirectoryImageFlag"
                                       type="hidden"
                                       name="remove_image"
                                       value="0">
                            </div>

                            <div class="mb-3">
                                <label for="directoryDescription" class="form-label">
                                    Giới thiệu
                                </label>
                                <textarea id="directoryDescription"
                                          name="Description"
                                          rows="7"
                                          maxlength="15000"
                                          <?= $profile ? 'disabled' : '' ?>
                                          class="form-control"><?= $esc($profile['Description'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="directoryState" class="form-label">
                                    Trạng thái
                                </label>
                                <select id="directoryState"
                                        name="Status"
                                        <?= $profile ? 'disabled' : '' ?>
                                        class="form-select">
                                    <option value="1"
                                        <?= (int) ($profile['Status'] ?? 1) === 1 ? 'selected' : '' ?>>
                                        Hiển thị
                                    </option>
                                    <option value="0"
                                        <?= (int) ($profile['Status'] ?? 1) === 0 ? 'selected' : '' ?>>
                                        Ẩn
                                    </option>
                                </select>
                                <div class="form-text">
                                    Ẩn hồ sơ không làm mất sách đã liên kết.
                                </div>
                            </div>

                            <div id="saveError"
                                 class="alert alert-danger d-none"
                                 role="alert"></div>

                            <div class="d-flex justify-content-end">
                                <?php if ($profile): ?>
                                    <button type="button" class="btn btn-secondary me-2 d-none" id="cancelDirectory">
                                        <i class="fas fa-times mr-2"></i> Hủy
                                    </button>
                                    <button type="submit" class="btn btn-primary d-none" id="saveDirectory">
                                        <span class="spinner-border spinner-border-sm me-2 d-none" id="saveSpinner" role="status"></span>
                                        <i class="fas fa-save mr-2" id="saveIcon"></i> Cập nhật
                                    </button>
                                    <button type="button" class="btn btn-primary" id="editDirectory">
                                        <i class="fas fa-edit mr-2"></i> Chỉnh sửa
                                    </button>
                                    <?php if ((int) ($profile['Status'] ?? 1) === 1): ?>
                                        <button type="button" class="btn btn-danger ms-2" id="toggleStatusBtn" data-status="1">
                                            <i class="fas fa-trash me-1"></i> Ẩn
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-success ms-2" id="toggleStatusBtn" data-status="0">
                                            <i class="fas fa-eye me-1"></i> Hiện
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button type="submit" class="btn btn-primary" id="saveDirectory">
                                        <span class="spinner-border spinner-border-sm me-2 d-none" id="saveSpinner" role="status"></span>
                                        <i class="fas fa-save mr-2" id="saveIcon"></i> Lưu thông tin
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">Sách của <?= $label ?></h5>
                        <?php if ($profile): ?>
                            <span class="badge bg-primary rounded-pill"><?= (int) $directoryBooks['total'] ?> sách</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!$profile): ?>
                            <div class="p-4 text-muted">
                                Tạo hồ sơ trước, sau đó chọn tại form sách.
                            </div>
                        <?php else: ?>
                            <?php if ($directoryBooks['items']): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="8%">STT</th>
                                                <th width="12%">Ảnh</th>
                                                <th>Tên sách</th>
                                                <th width="15%" class="text-end">Giá</th>
                                                <th width="12%" class="text-center">Trạng thái</th>
                                                <th width="8%" class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($directoryBooks['items'] as $i => $item): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td>
                                                        <img src="<?= s3_url($item['ImageURL'] ?? null) ?>"
                                                             alt=""
                                                             style="width:50px;height:65px;object-fit:cover;border-radius:4px;">
                                                    </td>
                                                    <td>
                                                        <div class="fw-medium"><?= $esc($item['Name']) ?></div>
                                                        <div class="text-secondary small"><?= $esc($item['Category'] ?? '') ?></div>
                                                    </td>
                                                    <td class="text-end">
                                                        <?= number_format((float)($item['Price'] ?? 0), 0, ',', '.') ?> đ
                                                    </td>
                                                    <td class="text-center">
                                                        <?php if ((int) $item['Status'] === 1): ?>
                                                            <span class="badge bg-success">Hiển thị</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Ẩn</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <a class="btn btn-sm btn-outline-primary"
                                                           href="/admin/products/product-detail?id=<?= (int) $item['BookID'] ?>"
                                                           title="Xem sách">
                                                            <i class="fas fa-external-link-alt"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="p-4 text-muted">Chưa có sách liên kết.</div>
                            <?php endif; ?>

                            <?php
                            $paginationTotal = $directoryBooks['total'];
                            $paginationPage = $directoryPageNumber;
                            $paginationUrl = $base . '/detail';
                            $paginationParams = ['id' => (int) $profile['ID']];
                            include __DIR__ . '/../directory-pagination.php';
                            ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const saveForm = document.getElementById('directoryForm');

    if (saveForm) {
        const editBtn   = document.getElementById('editDirectory');
        const cancelBtn = document.getElementById('cancelDirectory');
        const saveBtn   = document.getElementById('saveDirectory');
        const saveSpinner = document.getElementById('saveSpinner');
        const saveIcon  = document.getElementById('saveIcon');
        const error     = document.getElementById('saveError');
        const isDetail  = !!editBtn; // trang chi tiết có nút Chỉnh sửa

        const imageInput = document.getElementById('directoryImageInput');
        const imagePreview = document.getElementById('directoryImagePreview');
        const imagePlaceholder = document.getElementById('directoryImagePlaceholder');
        const removeImageButton = document.getElementById('removeDirectoryImage');
        const removeImageFlag = document.getElementById('removeDirectoryImageFlag');
        let previewObjectUrl = null;
        const formFields = saveForm.querySelectorAll('input:not([type=hidden]), textarea, select');
        const originalValues = {};
        formFields.forEach(f => { originalValues[f.name] = f.value; });

        function setImagePreview(url) {
            if (previewObjectUrl && previewObjectUrl !== url) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }

            if (url) {
                imagePreview.src = url;
                imagePreview.classList.remove('d-none');
                imagePlaceholder.classList.add('d-none');
            } else {
                imagePreview.removeAttribute('src');
                imagePreview.classList.add('d-none');
                imagePlaceholder.classList.remove('d-none');
            }
        }

        imageInput.addEventListener('change', function () {
            removeImageFlag.value = '0';
            const file = imageInput.files && imageInput.files[0];
            if (file) {
                previewObjectUrl = URL.createObjectURL(file);
                setImagePreview(previewObjectUrl);
                removeImageButton.classList.remove('d-none');
            } else {
                setImagePreview(imagePreview.dataset.currentUrl);
                removeImageButton.classList.toggle(
                    'd-none',
                    !imagePreview.dataset.currentUrl
                );
            }
        });

        removeImageButton.addEventListener('click', function () {
            imageInput.value = '';
            removeImageFlag.value = '1';
            setImagePreview('');
        });

        if (isDetail) {
            // Chỉnh sửa
            editBtn.addEventListener('click', function () {
                formFields.forEach(f => { f.disabled = false; });
                saveBtn.classList.remove('d-none');
                cancelBtn.classList.remove('d-none');
                editBtn.classList.add('d-none');
                const toggleBtn = document.getElementById('toggleStatusBtn');
                if (toggleBtn) toggleBtn.classList.add('d-none');
                removeImageButton.classList.toggle(
                    'd-none',
                    !imagePreview.dataset.currentUrl
                );
            });

            // Hủy
            cancelBtn.addEventListener('click', function () {
                formFields.forEach(f => {
                    if (originalValues[f.name] !== undefined) f.value = originalValues[f.name];
                    f.disabled = true;
                });
                imageInput.value = '';
                removeImageFlag.value = '0';
                setImagePreview(imagePreview.dataset.currentUrl);
                removeImageButton.classList.toggle(
                    'd-none',
                    !imagePreview.dataset.currentUrl
                );
                saveBtn.classList.add('d-none');
                cancelBtn.classList.add('d-none');
                editBtn.classList.remove('d-none');
                const toggleBtn = document.getElementById('toggleStatusBtn');
                if (toggleBtn) toggleBtn.classList.remove('d-none');
                error.classList.add('d-none');
            });
        }

        // Submit (thêm mới hoặc cập nhật)
        saveForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (!saveForm.reportValidity()) return;

            saveBtn.disabled = true;
            saveSpinner.classList.remove('d-none');
            if (saveIcon) saveIcon.classList.add('d-none');
            error.classList.add('d-none');

            try {
                const data = new FormData(saveForm);
                // Đọc lại các field bị disabled (không submit tự động)
                formFields.forEach(f => {
                    if (f.disabled && f.name && !data.has(f.name)) {
                        data.set(f.name, f.value);
                    }
                });
                data.set('Name', String(data.get('Name') || '').trim());

                const response = await fetch(saveForm.action, {
                    method: 'POST',
                    body: data,
                    credentials: 'same-origin'
                });

                const result = await response.json();

                if (!result.success) {
                    throw new Error(result.message || 'Chưa lưu được dữ liệu.');
                }

                if (isDetail) {
                    showSuccess('Thành công', result.message || 'Đã cập nhật thành công.');
                    imageInput.value = '';
                    imagePreview.dataset.currentUrl = result.imagePreviewURL || '';
                    removeImageFlag.value = '0';
                    setImagePreview(imagePreview.dataset.currentUrl);
                    removeImageButton.classList.toggle(
                        'd-none',
                        !imagePreview.dataset.currentUrl
                    );
                    formFields.forEach(f => {
                        originalValues[f.name] = f.value;
                        f.disabled = true;
                    });
                    saveBtn.classList.add('d-none');
                    cancelBtn.classList.add('d-none');
                    editBtn.classList.remove('d-none');
                    const toggleBtn = document.getElementById('toggleStatusBtn');
                    if (toggleBtn) toggleBtn.classList.remove('d-none');
                } else {
                    window.location.assign(result.redirect);
                }
            } catch (failure) {
                error.textContent = failure.message;
                error.classList.remove('d-none');
            } finally {
                saveBtn.disabled = false;
                saveSpinner.classList.add('d-none');
                if (saveIcon) saveIcon.classList.remove('d-none');
            }
        });

        // Ẩn / Hiện
        const toggleBtn = document.getElementById('toggleStatusBtn');
        if (toggleBtn) {
            const profileId   = <?= $profile ? (int) $profile['ID'] : 0 ?>;
            const profileName = <?= $profile ? json_encode($profile['Name'], JSON_UNESCAPED_UNICODE) : '""' ?>;
            const kindLabel   = <?= json_encode($label, JSON_UNESCAPED_UNICODE) ?>;

            toggleBtn.addEventListener('click', function () {
                const current = parseInt(this.dataset.status);
                const action  = current === 1 ? 'ẩn' : 'hiển thị lại';
                showConfirmation(
                    'Xác nhận ' + action + ' ' + kindLabel,
                    'Bạn có chắc chắn muốn ' + action + ' <strong>' + profileName + '</strong>?',
                    function () {
                        const loading = Swal.fire({
                            title: 'Đang xử lý...', allowOutsideClick: false,
                            showConfirmButton: false, didOpen: () => Swal.showLoading()
                        });
                        fetch('/api/directory/<?= $kind ?>/save', {
                            method: 'POST',
                            body: (() => {
                                const fd = new FormData();
                                fd.set('id', profileId);
                                fd.set('csrf_token', document.querySelector('[name=csrf_token]').value);
                                fd.set('Name', profileName);
                                fd.set('Description', document.getElementById('directoryDescription').value);
                                fd.set('Status', current === 1 ? '0' : '1');
                                return fd;
                            })(),
                            credentials: 'same-origin'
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
                    }
                );
            });
        }

        return;
    }

    const jq = window.jQuery;
    const loading = document.getElementById('loading-indicator');
    const container = document.getElementById('data-container');
    const error = document.getElementById('directoryError');

    if (!jq || !jq.fn.DataTable) {
        loading.classList.add('d-none');
        error.textContent = 'Không tải được thư viện bảng. Hãy tải lại trang.';
        error.classList.remove('d-none');
        return;
    }

    const kind = <?= json_encode($kind) ?>;
    const label = <?= json_encode($label, JSON_UNESCAPED_UNICODE) ?>;
    const imageField = kind === 'authors' ? 'AvatarURL' : 'LogoURL';
    const query = document.getElementById('directoryQuery');
    const status = document.getElementById('directoryStatus');

    const table = jq('#directoryTable').DataTable({
        responsive: true,
        serverSide: true,
        pageLength: 10,
        lengthMenu: [[10, 20], [10, 20]],
        order: [[1, 'asc']],

        ajax: {
            url: '/api/directory/' + kind + '/list',

            data: function (request) {
                loading.classList.remove('d-none');
                error.classList.add('d-none');
                request.q = query.value.trim();
                request.status = status.value;
            },

            dataSrc: function (result) {
                loading.classList.add('d-none');
                container.classList.remove('d-none');
                return result.data || [];
            },

            error: function (xhr) {
                loading.classList.add('d-none');
                container.classList.remove('d-none');
                error.textContent =
                    xhr.responseJSON?.message || 'Chưa tải được danh sách.';
                error.classList.remove('d-none');
            }
        },

        columns: [
            {data: 'ID'},
            {
                data: 'Name',
                render: function (value, type, row) {
                    if (type !== 'display') return value;

                    const wrapper = document.createElement('span');
                    wrapper.className = 'd-inline-flex align-items-center gap-2';

                    if (row[imageField]) {
                        const image = document.createElement('img');
                        image.src = row[imageField];
                        image.alt = '';
                        image.loading = 'lazy';
                        image.className = 'border rounded';
                        image.style.width = '36px';
                        image.style.height = '36px';
                        image.style.objectFit = 'contain';
                        wrapper.appendChild(image);
                    }

                    const name = document.createElement('span');
                    name.textContent = value || '';
                    wrapper.appendChild(name);
                    return wrapper.outerHTML;
                }
            },
            {data: 'BookCount'},
            {
                data: 'Status',
                render: function (value, type) {
                    if (type !== 'display') return Number(value);

                    return Number(value) === 1
                        ? '<span class="badge bg-success">Hiển thị</span>'
                        : '<span class="badge bg-danger">Ẩn</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function (row) {
                    const isActive = Number(row.Status) === 1;
                    const action = isActive ? 'Ẩn' : 'Hiện';
                    const actionClass = isActive
                        ? 'btn-danger'
                        : 'btn-success';
                    const actionBehaviorClass = isActive
                        ? 'directory-status-toggle'
                        : 'restore-btn directory-status-toggle';
                    const actionIcon = isActive ? 'fa-trash' : 'fa-undo';
                    const id = encodeURIComponent(String(row.ID));
                    const name = encodeURIComponent(String(row.Name || ''));
                    const description = encodeURIComponent(
                        String(row.Description || '')
                    );

                    return '<div class="directory-actions">' +
                        '<a class="btn btn-sm btn-primary fw-bold" ' +
                        'href="/admin/' + kind + '/detail?id=' +
                        encodeURIComponent(row.ID) + '">' +
                        '<i class="fas fa-eye me-1"></i>Xem</a>' +
                        '<button type="button" class="btn btn-sm ' +
                        actionClass + ' fw-bold ' +
                        actionBehaviorClass + '" ' +
                        'data-id="' + id + '" data-name="' + name +
                        '" data-description="' + description +
                        '" data-status="' + (isActive ? '1' : '0') + '">' +
                        '<i class="fas ' + actionIcon + '"></i> ' +
                        action + '</button></div>';
                }
            }
        ],

        language: {
            search: 'Tìm kiếm: _INPUT_',
            searchPlaceholder: 'Tên ' + label,
            lengthMenu: 'Hiển thị _MENU_ ' + label,
            info: 'Hiển thị _START_ đến _END_ trong tổng số _TOTAL_ ' + label,
            infoEmpty: 'Chưa có dữ liệu',
            infoFiltered: '',
            zeroRecords: 'Không tìm thấy kết quả',
            emptyTable: 'Chưa có dữ liệu',
            paginate: {
                first: 'Đầu',
                last: 'Cuối',
                next: "<i class='fas fa-chevron-right'></i>",
                previous: "<i class='fas fa-chevron-left'></i>"
            }
        },

        initComplete: function () {
            this.api().columns.adjust();
        },

        drawCallback: function () {
            const wrapper = jq(this).closest('.dataTables_wrapper');

            wrapper.find('.dataTables_paginate')
                .toggle(this.api().page.info().pages > 1)
                .addClass('pagination-sm');

            wrapper.find('.dataTables_filter input')
                .addClass('form-control form-control-sm');

            wrapper.find('.dataTables_length select')
                .addClass('form-select form-select-sm');
        }
    });

    document.getElementById('directoryTable')
        .addEventListener('click', function (event) {
            if (!(event.target instanceof Element)) return;

            const button = event.target.closest('.directory-status-toggle');
            if (!button) return;

            const currentStatus = Number(button.dataset.status);
            const nextStatus = currentStatus === 1 ? 0 : 1;
            const action = nextStatus === 0 ? 'ẩn' : 'hiển thị lại';
            const name = decodeURIComponent(button.dataset.name || '');
            const token = document.getElementById('directoryCsrfToken').value;

            showConfirmation(
                'Xác nhận ' + action + ' ' + label,
                'Bạn có chắc chắn muốn ' + action + ' "' + name + '"?',
                function () {
                    button.disabled = true;
                    Swal.fire({
                        title: 'Đang xử lý...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => Swal.showLoading()
                    });

                    const data = new FormData();
                    data.set('id', decodeURIComponent(button.dataset.id || ''));
                    data.set('csrf_token', token);
                    data.set('Name', name);
                    data.set(
                        'Description',
                        decodeURIComponent(button.dataset.description || '')
                    );
                    data.set('Status', String(nextStatus));

                    fetch('/api/directory/' + kind + '/save', {
                        method: 'POST',
                        body: data,
                        credentials: 'same-origin'
                    })
                    .then(async function (response) {
                        const result = await response.json();
                        if (!response.ok || !result.success) {
                            throw new Error(
                                result.message || 'Chưa cập nhật được trạng thái.'
                            );
                        }
                        return result;
                    })
                    .then(function (result) {
                        Swal.close();
                        Swal.fire({
                            title: 'Thành công',
                            text: result.message,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#3085d6'
                        }).then(() => table.ajax.reload(null, false));
                    })
                    .catch(function (failure) {
                        Swal.close();
                        button.disabled = false;
                        showError(
                            'Lỗi',
                            failure.message || 'Chưa cập nhật được trạng thái.'
                        );
                    });
                }
            );
        });

    document.getElementById('filterForm')
        .addEventListener('submit', function (event) {
            event.preventDefault();
            table.ajax.reload(null, true);
        });

    document.getElementById('resetFilterBtn')
        .addEventListener('click', function () {
            query.value = '';
            status.value = '';
            table.search('');
            table.ajax.reload(null, true);
        });
});
</script>