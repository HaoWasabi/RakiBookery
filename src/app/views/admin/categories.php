<div class="container-fluid">
    <div class="admin-page-header d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Quản lý thể loại</h1>
        <a href="/admin/categories/add" class="btn btn-primary">
            <i class="fas fa-plus mr-2"></i> Thêm thể loại mới
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover category-table">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="22%">Tên thể loại</th>
                            <th width="43%">Mô tả</th>
                            <th width="10%">Trạng thái</th>
                            <th width="20%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td data-label="ID"><?= $category['CategoryID'] ?></td>
                                    <td data-label="Tên thể loại" class="fw-bold"><?= htmlspecialchars($category['Name']) ?></td>
                                    <td data-label="Mô tả"><?= htmlspecialchars($category['Description'] ?? 'Không có mô tả') ?></td>
                                    <td data-label="Trạng thái">
                                        <?php if ($category['Status'] == 1): ?>
                                            <span class="badge bg-success">Hiển thị</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Ẩn</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Thao tác">
                                        <a href="/admin/categories/category?id=<?= $category['CategoryID'] ?>"
                                            class="btn btn-sm btn-primary fw-bold">
                                            <i class="fas fa-eye"></i> Xem
                                        </a>
                                        <?php if ($category['Status'] == 1): ?>
                                            <button type="button"
                                                class="btn btn-sm btn-danger fw-bold ms-1 toggle-category-btn"
                                                data-id="<?= $category['CategoryID'] ?>"
                                                data-name="<?= htmlspecialchars($category['Name'], ENT_QUOTES) ?>"
                                                data-status="1">
                                                <i class="fas fa-trash"></i> Ẩn
                                            </button>
                                        <?php else: ?>
                                            <button type="button"
                                                class="btn btn-sm btn-success fw-bold ms-1 restore-btn toggle-category-btn"
                                                data-id="<?= $category['CategoryID'] ?>"
                                                data-name="<?= htmlspecialchars($category['Name'], ENT_QUOTES) ?>"
                                                data-status="0">
                                                <i class="fas fa-undo"></i> Hiện
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-3">Chưa có thể loại nào</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-category-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id      = this.dataset.id;
            const name    = this.dataset.name;
            const current = parseInt(this.dataset.status);
            const action  = current === 1 ? 'ẩn' : 'hiển thị lại';

            showConfirmation(
                `Xác nhận ${action} thể loại`,
                `Bạn có chắc chắn muốn ${action} thể loại "<strong>${name}</strong>"?`,
                function () {
                    const loading = Swal.fire({
                        title: 'Đang xử lý...', allowOutsideClick: false,
                        showConfirmButton: false, didOpen: () => Swal.showLoading()
                    });
                    fetch('/api/categories/toggle-status', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: parseInt(id) })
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
    });
});
</script>