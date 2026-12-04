<?php
$sidebarGroups = [
    [
        'title' => 'THỐNG KÊ',
        'icon' => 'fas fa-chart-line',
        'items' => [
            ['dashboard', '/admin/dashboard', 'fas fa-tachometer-alt', 'Tổng quan'],
            ['top-customers', '/admin/top-customers', 'fas fa-crown', 'Top khách hàng']
        ]
    ],
    [
        'title' => 'QUẢN LÝ',
        'icon' => 'fas fa-th-large',
        'items' => [
            ['products', '/admin/products', 'fas fa-book-open', 'Quản lý sản phẩm'],
            ['authors', '/admin/authors', 'fas fa-pen-nib', 'Quản lý tác giả'],
            ['publishers', '/admin/publishers', 'fas fa-building', 'Quản lý nhà xuất bản'],
            ['categories', '/admin/categories', 'fas fa-layer-group', 'Quản lý thể loại'],
            ['orders', '/admin/orders', 'fas fa-file-invoice-dollar', 'Quản lý đơn hàng'],
            ['users', '/admin/users', 'fas fa-users', 'Quản lý người dùng'],
            ['promos', '/admin/promos', 'fas fa-tag', 'Quản lý khuyến mãi']
        ]
    ]
];
?>

<div class="col-md-3 col-lg-2 sidebar d-md-block">
    <div class="d-flex flex-column p-3 h-100">
        <div class="sidebar-header d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center logo-container">
                <div class="logo-wrapper">
                    <img src="/img/logo.jpg"
                         alt="RakiBookery Logo"
                         class="img-fluid rounded-circle shadow-sm logo-img">
                </div>
                <h5 class="ms-2 mb-0 text-white fw-bold logo-text">
                    RakiBookery
                </h5>
            </div>
        </div>

        <?php foreach ($sidebarGroups as $group): ?>
            <div class="sidebar-section">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center mb-2">
                    <span class="section-text">
                        <i class="<?= $group['icon'] ?> me-2 opacity-50"></i>
                        <?= $group['title'] ?>
                    </span>
                    <span class="heading-line"></span>
                </h6>

                <ul class="nav nav-pills flex-column mb-4">
                    <?php foreach ($group['items'] as $menu): ?>
                        <li class="nav-item mb-1">
                            <a href="<?= $menu[1] ?>"
                               class="nav-link d-flex align-items-center <?= ($active_menu ?? '') === $menu[0] ? 'active' : '' ?>">
                                <span class="menu-icon-wrapper">
                                    <i class="<?= $menu[2] ?> menu-icon"></i>
                                </span>
                                <span class="nav-text"><?= $menu[3] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>

        <div class="mt-auto">
            <hr class="border-light opacity-10">
            <a href="/admin/logout"
               id="logoutBtn"
               class="nav-link text-danger d-flex align-items-center">
                <span class="menu-icon-wrapper">
                    <i class="fas fa-sign-out-alt menu-icon"></i>
                </span>
                <span class="nav-text">Đăng xuất</span>
            </a>
        </div>
    </div>
</div>

<div class="sidebar-overlay"></div>