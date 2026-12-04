<?php

$paginationPages = max(1, (int) ceil($paginationTotal / 12));

$paginationLink = static function ($page) use (
    $paginationUrl,
    $paginationParams
) {
    return htmlspecialchars(
        $paginationUrl . '?' . http_build_query(
            array_merge($paginationParams, ['page' => $page])
        ),
        ENT_QUOTES,
        'UTF-8'
    );
};
?>

<?php if ($paginationPages > 1): ?>
    <nav class="d-flex justify-content-between align-items-center mt-4"
         aria-label="Phân trang">
        <div>
            <?php if ($paginationPage > 1): ?>
                <a class="btn btn-outline-secondary btn-sm"
                   href="<?= $paginationLink($paginationPage - 1) ?>">
                    Trang trước
                </a>
            <?php endif; ?>
        </div>

        <span class="text-muted">
            Trang <?= (int) $paginationPage ?>
            / <?= $paginationPages ?>
        </span>

        <div>
            <?php if ($paginationPage < $paginationPages): ?>
                <a class="btn btn-outline-secondary btn-sm"
                   href="<?= $paginationLink($paginationPage + 1) ?>">
                    Trang sau
                </a>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>