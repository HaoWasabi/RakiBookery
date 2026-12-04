<?php
$esc = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$kind = $directoryKind;
$label = $kind === 'authors' ? 'Tác giả' : 'Nhà xuất bản';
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
        <a class="text-danger text-decoration-none" href="<?= $base ?>">
            ← Danh sách <?= $label ?>
        </a>

        <div class="card border-0 shadow-sm my-4">
            <div class="card-body p-4">
                <p class="text-danger mb-2"><?= $label ?></p>
                <h1 class="h2"><?= $esc($profile['Name']) ?></h1>
                <div class="text-secondary mt-3">
                    <?= !empty($profile['Description'])
                        ? nl2br($esc($profile['Description']))
                        : 'Thông tin giới thiệu đang được cập nhật.' ?>
                </div>
            </div>
        </div>

        <h2 class="h4 mb-4">
            Sách của <?= $label ?>
            (<?= (int) $directoryData['total'] ?>)
        </h2>

        <div class="row g-4">
            <?php foreach ($directoryData['items'] as $item): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <a href="/product-detail?id=<?= (int) $item['BookID'] ?>">
                            <img class="card-img-top p-3"
                                 style="height:240px;object-fit:contain"
                                 src="<?= $esc($item['ImageURL']) ?>"
                                 alt="<?= $esc($item['Name']) ?>"
                                 loading="lazy">
                        </a>
                        <div class="card-body">
                            <h3 class="h6">
                                <a class="text-dark text-decoration-none"
                                   href="/product-detail?id=<?= (int) $item['BookID'] ?>">
                                    <?= $esc($item['Name']) ?>
                                </a>
                            </h3>
                            <p class="small mb-2">
                                <?= $directoryLinks('authors', $item) ?>
                            </p>
                            <p class="small text-muted">
                                <?= $directoryLinks('publishers', $item) ?>
                            </p>
                            <p class="text-danger fw-bold mb-0">
                                <?= number_format(
                                    (float) $item['Price'],
                                    0,
                                    ',',
                                    '.'
                                ) ?> ₫
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!$directoryData['items']): ?>
            <p class="text-muted">Hiện chưa có sách đang hiển thị.</p>
        <?php endif; ?>
    <?php endif; ?>

    <?php
    $paginationTotal = $directoryData['total'];
    $paginationPage = $directoryPageNumber;
    $paginationUrl = $profile ? $base . '/detail' : $base;
    $paginationParams = $profile
        ? ['id' => (int) $profile['ID']]
        : ['q' => $directoryQuery];

    include __DIR__ . '/../shared/directory-pagination.php';
    ?>
</div>