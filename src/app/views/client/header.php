<?php
require_once ROOT_PATH . '/app/models/BookDirectory.php';

$directoryEscape = static fn($value) => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$directoryIndex = [];

if (env('BOOK_DATA_SOURCE', 'live') !== 'mock') {
    $directoryRows = (new BookDirectory())->decorate($books ?? []);

    foreach ($directoryRows as $directoryRow) {
        $directoryIndex[(string) $directoryRow['BookID']] = [
            'Authors' => $directoryRow['Authors'],
            'PublisherProfile' => $directoryRow['PublisherProfile']
        ];
    }
}

$headerPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

$headerMenus = [
    ['/', 'fas fa-home', 'Trang chủ'],
    ['/shop', 'fas fa-book', 'Sách'],
    ['/authors', 'fas fa-pen-nib', 'Tác giả'],
    ['/publishers', 'fas fa-building', 'Nhà xuất bản'],
    ['/about-us', 'fas fa-info-circle', 'Giới thiệu'],
    ['/contact-us', 'fas fa-phone-alt', 'Liên hệ']
];

$headerCartDisabled = in_array(
    $headerPath,
    ['/cart', '/cart/checkout'],
    true
);
?>

<script>
window.rakiDirectory = <?= json_encode(
    (object) $directoryIndex,
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_UNESCAPED_UNICODE
) ?: '{}' ?>;
</script>

<div class="top-bar py-1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 d-flex">
                <a href="#" class="me-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="me-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="me-2"><i class="fab fa-youtube"></i></a>
            </div>

            <div class="col-md-6 text-center fw-bold">
                <span>Chào mừng bạn đến với RakiBookery</span>
            </div>

            <div class="col-md-3 text-end d-flex flex-column align-items-end">
                <a href="tel:+84123456789"
                   class="d-inline-flex align-items-center mb-1 text-white text-decoration-none">
                    <i class="fas fa-phone-alt me-1"></i>
                    <span>(+84) 0123456789</span>
                </a>
                <a href="mailto:mbkery@gmail.com"
                   class="d-inline-flex align-items-center text-white text-decoration-none">
                    <i class="fas fa-envelope me-1"></i>
                    <span>mbkery@gmail.com</span>
                </a>
            </div>
        </div>
    </div>
</div>

<header class="main-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="logo me-3">
                <a href="/">
                    <img src="/img/logo.jpg"
                         alt="RakiBookery Logo"
                         class="img-fluid">
                </a>
            </div>

            <div class="search-wrapper flex-grow-1">
                <form action="/shop" method="GET" id="searchForm">
                    <div class="input-group">
                        <div class="dropdown">
                            <button class="category-toggle dropdown-toggle"
                                    type="button"
                                    id="categoryDropdown"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                Danh mục
                            </button>

                            <ul class="dropdown-menu"
                                aria-labelledby="categoryDropdown">
                                <li>
                                    <a class="dropdown-item"
                                       href="/shop"
                                       data-category-id="">
                                        Tất cả thể loại
                                    </a>
                                </li>

                                <?php foreach ($categories ?? [] as $category): ?>
                                    <li>
                                        <a class="dropdown-item"
                                           href="/shop?category=<?= urlencode($category['Name']) ?>"
                                           data-category-id="<?= (int) $category['CategoryID'] ?>">
                                            <?= $directoryEscape($category['Name']) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Nhập tên sách..."
                               aria-label="Search">

                        <button class="btn search-btn" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="header-actions d-flex ms-3">
                <div class="account-hover-area me-2">
                    <?php if (isset($_SESSION['UserID'])): ?>
                        <?php
                        $headerNameParts = explode(
                            ' ',
                            trim($_SESSION['Name'] ?? 'User')
                        );
                        $headerUserName = end($headerNameParts);
                        ?>

                        <a href="#"
                           class="btn btn-danger account-btn logged-in-btn">
                            <div class="btn-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="btn-text">
                                <span>
                                    Chào, <?= $directoryEscape($headerUserName) ?>
                                </span>
                            </div>
                        </a>

                        <div class="account-popup account-menu-dropdown">
                            <div class="account-popup-buttons">
                                <a href="/my-account"
                                   class="account-popup-link my-account">
                                    <i class="fas fa-user"></i>
                                    Tài khoản của tôi
                                </a>
                                <a href="/cart"
                                   class="account-popup-link my-cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    Giỏ hàng của tôi
                                </a>
                                <a href="/my-account/order-history"
                                   class="account-popup-link my-orders">
                                    <i class="fas fa-clipboard-list"></i>
                                    Đơn hàng của tôi
                                </a>
                                <a href="/logout"
                                   class="account-popup-link logout"
                                   id="logoutBtn">
                                    <i class="fas fa-sign-out-alt"></i>
                                    Đăng xuất
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="#"
                           class="btn btn-danger account-btn"
                           data-bs-toggle="modal"
                           data-bs-target="#authModal"
                           data-auth-action="login">
                            <div class="btn-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="btn-text">
                                <span>Đăng nhập</span>
                            </div>
                        </a>

                        <div class="account-popup">
                            <div class="account-popup-buttons">
                                <a href="#"
                                   class="account-popup-link login"
                                   data-bs-toggle="modal"
                                   data-bs-target="#authModal"
                                   data-auth-action="login">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Đăng nhập
                                </a>
                                <a href="#"
                                   class="account-popup-link register"
                                   data-bs-toggle="modal"
                                   data-bs-target="#authModal"
                                   data-auth-action="register">
                                    <i class="fas fa-user-plus"></i>
                                    Đăng ký
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <a href="<?= $headerCartDisabled ? 'javascript:void(0)' : '/cart' ?>"
                   class="btn btn-danger cart-btn position-relative <?= $headerCartDisabled ? 'disabled opacity-75' : '' ?>"
                   <?= $headerCartDisabled ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                    <div class="btn-icon">
                        <div class="cart-icon-wrapper">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="badge bg-white text-danger cart-count">
                                0
                            </span>
                        </div>
                    </div>
                    <div class="btn-text"><span>Giỏ hàng</span></div>
                </a>
            </div>
        </div>
    </div>
</header>

<?php if ($show_nav ?? true): ?>
    <nav class="main-navigation">
        <div class="container">
            <ul class="nav-menu">
                <?php foreach ($headerMenus as $menu): ?>
                    <?php
                    $headerActive = $menu[0] === '/'
                        ? in_array($headerPath, ['/', '/index'], true)
                        : str_starts_with($headerPath, $menu[0]);
                    ?>
                    <li class="nav-item <?= $headerActive ? 'active' : '' ?>">
                        <a href="<?= $menu[0] ?>" class="nav-link">
                            <div class="nav-icon">
                                <i class="<?= $menu[1] ?>"></i>
                            </div>
                            <div class="nav-text"><?= $menu[2] ?></div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
<?php endif; ?>

<?php if (!isset($_SESSION['UserID'])): ?>
    <?php require_once __DIR__ . '/auth-modal.php'; ?>
<?php endif; ?>