<?php
$esc = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$kind = $directoryKind;
$label = $kind === 'authors' ? 'Tác giả' : 'Nhà xuất bản';
$imageField = $kind === 'authors' ? 'AvatarURL' : 'LogoURL';
$imageLabel = $kind === 'authors' ? 'Ảnh đại diện' : 'Logo';
$base = '/' . $kind;
$profile = $directoryProfile;
?>

<div class="container py-5">
    <?php if (!$profile): ?>
        <div class="row align-items-end g-3 mb-4">
            <div class="col-md-6">
                <h1 class="h2"><?= $label ?></h1>
                <p class="text-muted mb-0">
                    Khám phá thông tin và những cuốn sách liên quan.
                </p>
            </div>

            <div class="col-md-6">
                <form action="<?= $base ?>" method="get">
                    <label for="directorySearch" class="form-label">
                        Tìm <?= $label ?>
                    </label>
                    <div class="input-group">
                        <input type="search"
                               id="directorySearch"
                               name="q"
                               class="form-control"
                               maxlength="255"
                               value="<?= $esc($directoryQuery) ?>">
                        <button class="btn btn-danger" type="submit">
                            Tìm kiếm
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <p class="text-muted">
            <?= (int) $directoryData['total'] ?> kết quả
        </p>

        <div class="row g-4">
            <?php foreach ($directoryData['items'] as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <a class="card h-100 shadow-sm text-decoration-none text-dark"
                       href="<?= $base ?>/detail?id=<?= (int) $item['ID'] ?>">
                        <div class="card-body p-4">
                            <?php if (!empty($item[$imageField])): ?>
                                <img src="<?= $esc($item[$imageField]) ?>"
                                     alt="<?= $esc($imageLabel . ' ' . $item['Name']) ?>"
                                     loading="lazy"
                                     class="mb-3 border rounded"
                                     style="width:72px;height:72px;object-fit:contain;">
                            <?php else: ?>
                                <div class="mb-3 border rounded d-flex align-items-center justify-content-center text-muted"
                                     aria-hidden="true"
                                     style="width:72px;height:72px;">
                                    <i class="fas <?= $kind === 'authors' ? 'fa-user' : 'fa-building' ?> fa-lg"></i>
                                </div>
                            <?php endif; ?>
                            <h2 class="h5"><?= $esc($item['Name']) ?></h2>
                            <p class="text-muted">
                                <?= (int) $item['BookCount'] ?> sách
                            </p>
                            <span class="text-danger">
                                Xem thông tin và sách →
                            </span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!$directoryData['items']): ?>
            <p class="text-center text-muted py-5">
                Chưa tìm thấy kết quả phù hợp.
            </p>
        <?php endif; ?>

    <?php else: ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                Chi tiết <?= $label ?>
            </h1>
            <a href="<?= $base ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Danh sách <?= $label ?>
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="h6 mb-0 fw-bold">Thông tin <?= $label ?></h2>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($profile[$imageField])): ?>
                            <img src="<?= $esc($profile[$imageField]) ?>"
                                 alt="<?= $esc($imageLabel . ' ' . $profile['Name']) ?>"
                                 class="mb-3 border rounded"
                                 style="width:128px;height:128px;object-fit:contain;">
                        <?php endif; ?>
                        <div class="mb-3">
                            <div class="form-label fw-semibold">Tên <?= $label ?></div>
                            <div><?= $esc($profile['Name']) ?></div>
                        </div>
                        <div class="mb-3">
                            <div class="form-label fw-semibold">Giới thiệu</div>
                            <div class="text-secondary">
                                <?= !empty($profile['Description'])
                                    ? nl2br($esc($profile['Description']))
                                    : 'Thông tin giới thiệu đang được cập nhật.' ?>
                            </div>
                        </div>
                        <!-- <div>
                            <div class="form-label fw-semibold">Trạng thái</div>
                            <span class="badge bg-success">Hiển thị</span>
                        </div> -->
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h2 class="h5 mb-0 fw-semibold">Sách của <?= $label ?></h2>
                        <span class="badge bg-primary rounded-pill">
                            <?= (int) $directoryData['total'] ?> sách
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($directoryData['items']): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">STT</th>
                                            <th scope="col">Ảnh</th>
                                            <th scope="col">Tên sách</th>
                                            <th scope="col" class="text-end">Giá</th>
                                            <th scope="col" class="text-center">Trạng thái</th>
                                            <th scope="col" class="text-center"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($directoryData['items'] as $i => $item): ?>
                                            <tr>
                                                <td><?= ($directoryPageNumber - 1) * 12 + $i + 1 ?></td>
                                                <td>
                                                    <img src="<?= $esc($item['ImageURL'] ?? '') ?>"
                                                         alt="<?= $esc($item['Name']) ?>"
                                                         loading="lazy"
                                                         style="width:50px;height:65px;object-fit:cover;border-radius:4px;">
                                                </td>
                                                <td>
                                                    <div class="fw-medium">
                                                        <?= $esc($item['Name']) ?>
                                                    </div>
                                                    <div class="text-secondary small">
                                                        <?= $esc($item['Category'] ?? '') ?>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <?= number_format(
                                                        (float) ($item['Price'] ?? 0),
                                                        0,
                                                        ',',
                                                        '.'
                                                    ) ?> đ
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-success">Hiển thị</span>
                                                </td>
                                                <td class="text-center">
                                                    <a class="btn btn-sm btn-outline-primary"
                                                       href="/product-detail?id=<?= (int) $item['BookID'] ?>"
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
                            <div class="p-4 text-muted">
                                Hiện chưa có sách đang hiển thị.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php
    $paginationTotal = $directoryData['total'];
    $paginationPage = $directoryPageNumber;
    $paginationUrl = $profile ? $base . '/detail' : $base;
    $paginationParams = $profile
        ? ['id' => (int) $profile['ID']]
        : ['q' => $directoryQuery];

    include __DIR__ . '/../directory-pagination.php';
    ?>
</div>