<?php
$esc = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$kind = $directoryKind;
$label = $kind === 'authors' ? 'tác giả' : 'nhà xuất bản';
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
        <a class="btn btn-primary"
           href="<?= $isList ? $base . '/add' : $base ?>">
            <?= $isList ? 'Thêm ' . $label : 'Danh sách' ?>
        </a>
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
                <div class="card">
                    <div class="card-header fw-bold">
                        Thông tin <?= $label ?>
                    </div>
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
                                       value="<?= $esc($profile['Name'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label for="directoryDescription"
                                       class="form-label">
                                    Giới thiệu
                                </label>
                                <textarea id="directoryDescription"
                                          name="Description"
                                          rows="7"
                                          maxlength="15000"
                                          class="form-control"><?= $esc($profile['Description'] ?? '') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="directoryState" class="form-label">
                                    Trạng thái
                                </label>
                                <select id="directoryState"
                                        name="Status"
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

                            <button type="submit"
                                    id="saveDirectory"
                                    class="btn btn-primary">
                                Lưu thông tin
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header fw-bold">
                        Sách của <?= $label ?>
                    </div>
                    <div class="card-body">
                        <?php if (!$profile): ?>
                            <p class="text-muted">
                                Tạo hồ sơ trước, sau đó chọn tại form sách.
                            </p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Tên sách</th>
                                            <th>Trạng thái</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($directoryBooks['items'] as $item): ?>
                                            <tr>
                                                <td><?= (int) $item['BookID'] ?></td>
                                                <td><?= $esc($item['Name']) ?></td>
                                                <td>
                                                    <?= (int) $item['Status'] === 1 ? 'Hiển thị' : 'Ẩn' ?>
                                                </td>
                                                <td>
                                                    <a class="btn btn-sm btn-outline-primary"
                                                       href="/admin/products/product-detail?id=<?= (int) $item['BookID'] ?>">
                                                        Xem sách
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php if (!$directoryBooks['items']): ?>
                                <p class="text-muted">Chưa có sách liên kết.</p>
                            <?php endif; ?>

                            <?php
                            $paginationTotal = $directoryBooks['total'];
                            $paginationPage = $directoryPageNumber;
                            $paginationUrl = $base . '/detail';
                            $paginationParams = ['id' => (int) $profile['ID']];
                            include __DIR__ . '/../shared/directory-pagination.php';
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
        saveForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (!saveForm.reportValidity()) return;

            const button = document.getElementById('saveDirectory');
            const error = document.getElementById('saveError');

            button.disabled = true;
            error.classList.add('d-none');

            try {
                const data = new FormData(saveForm);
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

                window.location.assign(result.redirect);
            } catch (failure) {
                error.textContent = failure.message;
                error.classList.remove('d-none');
            } finally {
                button.disabled = false;
            }
        });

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
            {data: 'Name', render: jq.fn.dataTable.render.text()},
            {data: 'BookCount'},
            {
                data: 'Status',
                render: function (value, type) {
                    if (type !== 'display') return Number(value);

                    return Number(value) === 1
                        ? '<span class="badge bg-success">Hiển thị</span>'
                        : '<span class="badge bg-secondary">Ẩn</span>';
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function (row) {
                    return '<a class="btn btn-sm btn-primary me-2 fw-bold" ' +
                        'href="/admin/' + kind + '/detail?id=' +
                        encodeURIComponent(row.ID) + '">' +
                        '<i class="fas fa-eye me-1"></i>Xem chi tiết</a>';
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