<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/BookDirectory.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../../config/s3.php';

class DirectoryController extends BaseController
{
    private BookDirectory $directory;

    public function __construct()
    {
        $this->directory = new BookDirectory();
    }

    private function requireLive(): void
    {
        if (env('BOOK_DATA_SOURCE', 'live') === 'mock') {
            $this->responseJson([
                'success' => false,
                'message' => 'Hãy đặt BOOK_DATA_SOURCE=live để dùng dữ liệu thật.'
            ], 400);
        }
    }

    private function imageField(string $kind): string
    {
        return match ($kind) {
            'authors' => 'AvatarURL',
            'publishers' => 'LogoURL',
            default => throw new InvalidArgumentException(
                'Danh mục không hợp lệ.'
            )
        };
    }

    private function validateProfileImage(array $image): void
    {
        $allowedTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp'
        ];
        $fileName = $image['name'] ?? null;
        $extension = is_string($fileName)
            ? strtolower(pathinfo($fileName, PATHINFO_EXTENSION))
            : '';
        $tmpName = $image['tmp_name'] ?? '';
        $size = $image['size'] ?? 0;
        $imageInfo = is_string($tmpName) && is_file($tmpName)
            ? @getimagesize($tmpName)
            : false;

        if (
            !isset($allowedTypes[$extension]) ||
            !is_int($size) ||
            $size < 1 ||
            $size > 5 * 1024 * 1024 ||
            !is_array($imageInfo) ||
            ($imageInfo['mime'] ?? '') !== $allowedTypes[$extension]
        ) {
            throw new InvalidArgumentException(
                'Ảnh phải là JPG, PNG, GIF hoặc WEBP và tối đa 5 MB.'
            );
        }
    }

    private function requireToken(array $data): void
    {
        $token = $data['csrf_token'] ?? null;

        if (
            !is_string($token) ||
            empty($_SESSION['directory_csrf']) ||
            !hash_equals($_SESSION['directory_csrf'], $token)
        ) {
            $this->responseJson([
                'success' => false,
                'message' => 'Phiên biểu mẫu đã hết hạn. Hãy tải lại trang.'
            ], 403);
        }
    }

    private function notFound(bool $admin = false): void
    {
        http_response_code(404);

        include ROOT_PATH . '/app/views/'
            . ($admin ? 'admin/error/404.php' : 'error/404.php');
    }

    private function links(string $kind, array $book): string
    {
        $esc = static fn($value) => htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        if ($kind === 'authors') {
            $parts = [];

            foreach ($book['Authors'] ?? [] as $author) {
                $name = $esc($author['Name']);
                $image = !empty($author['AvatarURL'])
                    ? '<img src="' . $esc(s3_url($author['AvatarURL']))
                        . '" alt="" class="directory-inline-image">'
                    : '';

                $parts[] = (int) $author['Status'] === 1
                    ? '<a href="/authors/detail?id='
                        . (int) $author['ID'] . '">' . $image . $name . '</a>'
                    : $name;
            }

            return $parts
                ? implode(', ', $parts)
                : $esc($book['Author'] ?? '');
        }

        $publisher = $book['PublisherProfile'] ?? null;
        $name = $esc($book['Publisher'] ?? '');
        $image = $publisher && !empty($publisher['LogoURL'])
            ? '<img src="' . $esc(s3_url($publisher['LogoURL']))
                . '" alt="" class="directory-inline-image">'
            : '';

        return $publisher && (int) $publisher['Status'] === 1
            ? '<a href="/publishers/detail?id='
                . (int) $publisher['ID'] . '">' . $image . $name . '</a>'
            : $name;
    }

    private function clientView(
        string $view,
        array $payload,
        string $title,
        array $navigation = []
    ): void {
        if (
            !empty($_SESSION['UserID']) &&
            ($_SESSION['Role'] ?? '') === 'admin'
        ) {
            $this->redirect('/admin/dashboard');
        }

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        $page_title = htmlspecialchars(
            $title,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $show_breadcrumb = true;
        $show_nav = true;
        $breadcrumbs = $navigation;
        $categories = (new Category())->getAll();

        $books = (new Book())->getAllAvailableBooks();

        foreach ($books as &$row) {
            $row['ImageURL'] = s3_url($row['ImageURL'] ?? null);
        }
        unset($row);

        if (isset($payload['book'])) {
            $payload['book']['ImageURL'] = s3_url(
                $payload['book']['ImageURL'] ?? null
            );
        }

        $directoryLinks = fn($kind, $book) => $this->links($kind, $book);

        extract($payload, EXTR_SKIP);

        ob_start();
        include ROOT_PATH . "/app/views/client/$view.php";
        $content = ob_get_clean();

        include ROOT_PATH . '/app/views/client/index.php';
    }

    public function adminPage(
        string $kind,
        string $action = 'list'
    ): void {
        if (
            empty($_SESSION['UserID']) ||
            ($_SESSION['Role'] ?? '') !== 'admin'
        ) {
            $this->redirect('/admin/login');
        }

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        $directoryKind = $kind;
        $directoryAction = $action;
        $directoryQuery = is_string($_GET['q'] ?? '')
            ? trim($_GET['q'] ?? '')
            : '';

        $directoryStatus = in_array(
            $_GET['status'] ?? '',
            ['0', '1'],
            true
        ) ? $_GET['status'] : '';

        $directoryProfile = null;
        $directoryBooks = ['items' => [], 'total' => 0];
        $directoryPageNumber = max(1, (int) ($_GET['page'] ?? 1));

        if ($action === 'detail') {
            $id = (int) ($_GET['id'] ?? 0);
            $directoryProfile = $this->directory->find($kind, $id);

            if (!$directoryProfile) {
                $this->notFound(true);
                return;
            }

            $imageField = $this->imageField($kind);
            $directoryProfile[$imageField] = $directoryProfile[$imageField]
                ? s3_url($directoryProfile[$imageField])
                : null;

            $directoryBooks = $this->directory->books(
                $kind,
                $id,
                false,
                ($directoryPageNumber - 1) * 12
            );
        }

        if (empty($_SESSION['directory_csrf'])) {
            $_SESSION['directory_csrf'] = bin2hex(random_bytes(32));
        }

        $page_title = $kind === 'authors'
            ? 'Quản lý tác giả'
            : 'Quản lý nhà xuất bản';

        $active_menu = $kind;

        ob_start();
        include ROOT_PATH . '/app/views/admin/directory.php';
        $content = ob_get_clean();

        include ROOT_PATH . '/app/views/admin/index.php';
    }

    public function publicPage(
        string $kind,
        bool $detail = false
    ): void {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $query = is_string($_GET['q'] ?? '')
            ? trim($_GET['q'] ?? '')
            : '';

        $profile = null;

        if ($detail) {
            $id = (int) ($_GET['id'] ?? 0);
            $profile = $this->directory->find($kind, $id, true);

            if (!$profile) {
                $this->notFound();
                return;
            }

            $imageField = $this->imageField($kind);
            $profile[$imageField] = $profile[$imageField]
                ? s3_url($profile[$imageField])
                : null;

            $data = $this->directory->books(
                $kind,
                $id,
                true,
                ($page - 1) * 12
            );

            foreach ($data['items'] as &$row) {
                $row['ImageURL'] = s3_url($row['ImageURL'] ?? null);
            }
            unset($row);
        } else {
            $data = $this->directory->search(
                $kind,
                [$query],
                1,
                ($page - 1) * 12,
                12,
                1,
                'asc',
                true
            );
        }

        if (!$detail) {
            $imageField = $this->imageField($kind);
            foreach ($data['items'] as &$item) {
                $item[$imageField] = $item[$imageField]
                    ? s3_url($item[$imageField])
                    : null;
            }
            unset($item);
        }

        $label = $kind === 'authors' ? 'Tác giả' : 'Nhà xuất bản';

        $this->clientView(
            'directory',
            [
                'directoryKind' => $kind,
                'directoryQuery' => $query,
                'directoryProfile' => $profile,
                'directoryData' => $data,
                'directoryPageNumber' => $page
            ],
            $label,
            [['title' => $label, 'url' => '/' . $kind]]
        );
    }

    public function productDetail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $model = new Book();
        $book = $model->getAvailableBookById($id);

        if (!$book || (int) $book['Status'] !== 1) {
            $this->notFound();
            return;
        }

        $book = $this->directory->decorate([$book])[0];

        $viewBook = $book;
        $viewBook['Author'] = $this->links('authors', $book);
        $viewBook['Publisher'] = $this->links('publishers', $book);

        $this->clientView(
            'product-detail',
            [
                'book' => $viewBook,
                'bookExtraCategories' => $model->getExtraCategories($id)
            ],
            'Sách ' . $book['Name'],
            [
                ['title' => 'Cửa hàng', 'url' => '/shop'],
                ['title' => 'Sách ' . $book['Name'], 'url' => '#']
            ]
        );
    }

    public function catalog(): void
    {
        $books = (new Book())->getFilteredBooks(
            0,
            0,
            '',
            '',
            '',
            1
        );

        $books = $this->directory->decorate($books);

        foreach ($books as &$row) {
            $row['ImageURL'] = s3_url($row['ImageURL'] ?? null);
        }
        unset($row);

        $this->responseJson([
            'success' => true,
            'data' => [
                'books' => $books,
                'categories' => (new Category())->getAllActive()
            ]
        ]);
    }

    public function listing(string $kind): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->responseJson([
                'success' => false,
                'message' => 'Phương thức không hợp lệ.'
            ], 405);
        }

        try {
            $rawStatus = $_GET['status'] ?? '';

            if (!in_array($rawStatus, ['', '0', '1'], true)) {
                throw new InvalidArgumentException(
                    'Trạng thái không hợp lệ.'
                );
            }

            $length = (int) ($_GET['length'] ?? 10);
            $length = in_array($length, [10, 20], true) ? $length : 10;

            $order = $_GET['order'][0] ?? [];
            $order = is_array($order) ? $order : [];

            $search = $_GET['search'] ?? [];
            $search = is_array($search) ? $search : [];

            $result = $this->directory->search(
                $kind,
                [$_GET['q'] ?? '', $search['value'] ?? ''],
                $rawStatus === '' ? null : (int) $rawStatus,
                max(0, (int) ($_GET['start'] ?? 0)),
                $length,
                (int) ($order['column'] ?? 1),
                ($order['dir'] ?? '') === 'desc' ? 'desc' : 'asc'
            );

            $imageField = $this->imageField($kind);
            foreach ($result['items'] as &$item) {
                $item[$imageField] = $item[$imageField]
                    ? s3_url($item[$imageField])
                    : null;
            }
            unset($item);

            $this->responseJson([
                'draw' => max(0, (int) ($_GET['draw'] ?? 0)),
                'recordsTotal' => $result['all'],
                'recordsFiltered' => $result['total'],
                'data' => $result['items']
            ]);
        } catch (InvalidArgumentException $e) {
            $this->responseJson([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (Throwable $e) {
            error_log('Directory list: ' . $e->getMessage());

            $this->responseJson([
                'success' => false,
                'message' => 'Chưa tải được danh sách.'
            ], 500);
        }
    }

    public function save(string $kind): void
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->requireLive();

        $data = $this->getRequestData();

        if (!is_array($data)) {
            $this->responseJson([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ.'
            ], 400);
        }

        $this->requireToken($data);

        $uploadedImage = null;

        try {
            $rawId = $data['id'] ?? '';

            $id = $rawId === ''
                ? null
                : filter_var(
                    $rawId,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

            if ($id === false) {
                throw new InvalidArgumentException('Mã không hợp lệ.');
            }

            $imageField = $this->imageField($kind);
            $existing = $id === null
                ? null
                : $this->directory->find($kind, $id);

            if ($id !== null && !$existing) {
                throw new InvalidArgumentException('Không tìm thấy bản ghi.');
            }

            $oldImage = $existing[$imageField] ?? null;
            $imageUrl = $oldImage;
            $removeImage = filter_var(
                $data['remove_image'] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );

            if ($removeImage) {
                $imageUrl = null;
            }

            $image = $_FILES['image'] ?? null;

            if (
                is_array($image) &&
                ($image['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
            ) {
                if (($image['error'] ?? null) !== UPLOAD_ERR_OK) {
                    throw new InvalidArgumentException(
                        'Tải ảnh thất bại. Kiểm tra dung lượng file.'
                    );
                }

                $this->validateProfileImage($image);
                $uploadedImage = s3_upload($image);

                if (!$uploadedImage) {
                    throw new RuntimeException(
                        'Không tải được ảnh đại diện lên bộ lưu trữ.'
                    );
                }

                $imageUrl = $uploadedImage;
            }

            $data[$imageField] = $imageUrl;
            $savedId = $this->directory->save($kind, $id, $data);

            if ($oldImage && $oldImage !== $imageUrl) {
                s3_delete($oldImage);
            }

            $this->responseJson([
                'success' => true,
                'message' => 'Đã lưu thông tin.',
                'redirect' => "/admin/$kind/detail?id=$savedId",
                'imageURL' => $imageUrl,
                'imagePreviewURL' => $imageUrl ? s3_url($imageUrl) : null
            ]);
        } catch (InvalidArgumentException $e) {
            if ($uploadedImage) {
                s3_delete($uploadedImage);
            }

            $this->responseJson([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (Throwable $e) {
            if ($uploadedImage) {
                s3_delete($uploadedImage);
            }

            error_log('Directory save: ' . $e->getMessage());

            $this->responseJson([
                'success' => false,
                'message' => 'Chưa lưu được dữ liệu. Kiểm tra nhật ký PHP.'
            ], 500);
        }
    }

    public function saveBook(bool $create): void
    {
        $this->requireAdmin();
        $this->requirePost();
        $this->requireLive();

        $data = $this->getRequestData();

        if (!is_array($data)) {
            $this->responseJson([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ.'
            ], 400);
        }

        $this->requireToken($data);

        $model = new Book();
        $savedId = null;
        $temporaryImage = null;

        try {
            $id = null;
            $existing = null;

            if (!$create) {
                $id = filter_var(
                    $data['id'] ?? null,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

                if ($id === false) {
                    throw new InvalidArgumentException('Mã sách không hợp lệ.');
                }

                $existing = $model->getBookById($id);

                if (!$existing) {
                    throw new InvalidArgumentException('Không tìm thấy sách.');
                }
            }

            foreach (['Length', 'Weight'] as $field) {
                if (($data[$field] ?? '') === '') {
                    $data[$field] = null;
                }
            }

            $imageURL = $existing['ImageURL']
                ?? '/img/img-not-available.png';

            if (filter_var(
                $data['use_default_image'] ?? false,
                FILTER_VALIDATE_BOOLEAN
            )) {
                $imageURL = '/img/img-not-available.png';
            }

            $image = $_FILES['image'] ?? null;

            if ($image && $image['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($image['error'] !== UPLOAD_ERR_OK) {
                    throw new InvalidArgumentException(
                        'Tải ảnh thất bại. Kiểm tra dung lượng file.'
                    );
                }

                $uploaded = s3_upload($image, $id);

                if (!$uploaded) {
                    throw new RuntimeException('Không tải được ảnh lên S3.');
                }

                $imageURL = $uploaded;

                if ($create) {
                    $temporaryImage = $uploaded;
                }
            }

            $data['ImageURL'] = $imageURL;

            $savedId = $this->directory->saveBook(
                $model,
                $id,
                $data
            );

            if ($create && $temporaryImage && $image) {
                try {
                    $finalImage = s3_upload($image, $savedId);

                    if (
                        $finalImage &&
                        $model->updateBook(
                            $savedId,
                            ['ImageURL' => $finalImage]
                        )
                    ) {
                        $imageURL = $finalImage;
                        s3_delete($temporaryImage);
                    }
                } catch (Throwable $e) {
                    error_log(
                        'Keep temporary book image: ' . $e->getMessage()
                    );
                }
            }

            $this->responseJson([
                'success' => true,
                'message' => $create
                    ? 'Thêm sản phẩm thành công'
                    : 'Cập nhật sản phẩm thành công',
                'redirect' => '/admin/products',
                'imageURL' => $imageURL,
                'imagePreviewURL' => s3_url($imageURL)
            ]);
        } catch (Throwable $e) {
            if ($create && !$savedId && $temporaryImage) {
                try {
                    s3_delete($temporaryImage);
                } catch (Throwable $ignored) {
                    error_log('Không dọn được ảnh tạm.');
                }
            }

            error_log('Directory book save: ' . $e->getMessage());

            $this->responseJson([
                'success' => false,
                'message' => $e instanceof InvalidArgumentException
                    ? $e->getMessage()
                    : 'Chưa lưu được sách. Kiểm tra nhật ký PHP.'
            ], $e instanceof InvalidArgumentException ? 400 : 500);
        }
    }
}