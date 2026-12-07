<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Book.php';

class BookDirectory
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getInstance()->getConnection();
    }

    private function config(string $kind): array
    {
        return match ($kind) {
            'authors' => [
                'author',
                'AuthorID',
                'book_author',
                'AvatarURL'
            ],
            'publishers' => [
                'publisher',
                'PublisherID',
                'book_publisher',
                'LogoURL'
            ],
            default => throw new InvalidArgumentException(
                'Danh mục không hợp lệ.'
            )
        };
    }

    private function atomic(callable $callback)
    {
        $owned = !$this->db->inTransaction();

        if ($owned) {
            $this->db->beginTransaction();
        }

        try {
            $result = $callback();

            if ($owned) {
                $this->db->commit();
            }

            return $result;
        } catch (Throwable $e) {
            if ($owned && $this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    private function positiveId($value): int
    {
        if (!is_int($value) && !is_string($value)) {
            throw new InvalidArgumentException('Mã dữ liệu không hợp lệ.');
        }

        $id = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            throw new InvalidArgumentException('Mã dữ liệu không hợp lệ.');
        }

        return $id;
    }

    public function find(
        string $kind,
        int $id,
        bool $public = false
    ): ?array {
        [$table, $key] = $this->config($kind);

        $sql = "SELECT e.*, e.$key AS ID
                FROM $table e
                WHERE e.$key = ?";

        if ($public) {
            $sql .= ' AND e.Status = 1';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function search(
        string $kind,
        array $queries = [],
        ?int $status = null,
        int $start = 0,
        int $length = 12,
        int $column = 1,
        string $direction = 'asc',
        bool $public = false
    ): array {
        [$table, $key, $link] = $this->config($kind);

        if ($public) {
            $status = 1;
        }

        if ($status !== null && !in_array($status, [0, 1], true)) {
            throw new InvalidArgumentException('Trạng thái không hợp lệ.');
        }

        $where = '1=1';
        $params = [];

        if ($status !== null) {
            $where .= ' AND e.Status = ?';
            $params[] = $status;
        }

        foreach ($queries as $query) {
            if (!is_string($query) || strlen($query) > 2000) {
                throw new InvalidArgumentException('Từ khóa không hợp lệ.');
            }

            $query = trim($query);

            if ($query !== '') {
                $where .= " AND e.Name LIKE ? ESCAPE '!'";
                $params[] = '%' . str_replace(
                    ['!', '%', '_'],
                    ['!!', '!%', '!_'],
                    $query
                ) . '%';
            }
        }

        $all = (int) $this->db
            ->query("SELECT COUNT(*) FROM $table")
            ->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM $table e WHERE $where"
        );
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $start = max(0, $start);
        $length = max(1, min(100, $length));

        $columns = [
            0 => "e.$key",
            1 => 'e.Name',
            2 => 'BookCount',
            3 => 'e.Status'
        ];

        $sort = $columns[$column] ?? 'e.Name';
        $direction = $direction === 'desc' ? 'DESC' : 'ASC';
        $visible = $public ? ' AND b.Status = 1' : '';

        $stmt = $this->db->prepare(
            "SELECT e.*, e.$key AS ID,
                (
                    SELECT COUNT(DISTINCT l.BookID)
                    FROM $link l
                    JOIN book b ON b.BookID = l.BookID
                    WHERE l.$key = e.$key $visible
                ) AS BookCount
             FROM $table e
             WHERE $where
             ORDER BY $sort $direction, e.$key ASC
             LIMIT $length OFFSET $start"
        );
        $stmt->execute($params);

        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'all' => $all
        ];
    }

    public function choices(string $kind, int $bookId = 0): array
    {
        [$table, $key, $link] = $this->config($kind);

        $stmt = $this->db->prepare(
            "SELECT e.*, e.$key AS ID
             FROM $table e
             WHERE e.Status = 1
                OR EXISTS (
                    SELECT 1 FROM $link l
                    WHERE l.$key = e.$key AND l.BookID = ?
                )
             ORDER BY e.Name, e.$key"
        );
        $stmt->execute([$bookId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selection(int $bookId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.AuthorID AS ID, a.Name, a.Status, a.AvatarURL
             FROM book_author l
             JOIN author a ON a.AuthorID = l.AuthorID
             WHERE l.BookID = ?
             ORDER BY l.SortOrder, a.AuthorID'
        );
        $stmt->execute([$bookId]);
        $authors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare(
            'SELECT p.PublisherID AS ID, p.Name, p.Status, p.LogoURL
             FROM book_publisher l
             JOIN publisher p ON p.PublisherID = l.PublisherID
             WHERE l.BookID = ?'
        );
        $stmt->execute([$bookId]);
        $publisher = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        return [
            'Authors' => $authors,
            'PublisherProfile' => $publisher,
            'AuthorIDs' => array_map(
                'intval',
                array_column($authors, 'ID')
            ),
            'PublisherID' => (int) ($publisher['ID'] ?? 0)
        ];
    }

    private function findLegacyRecords(string $kind, array $names): array
    {
        [$table, $key] = $this->config($kind);
        $stmt = $this->db->prepare(
            "SELECT $key AS ID, Name, Status
             FROM $table
             WHERE Name = ? AND Status = 1"
        );
        $records = [];

        foreach ($names as $name) {
            $stmt->execute([$name]);
            $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($matches) !== 1) {
                return [];
            }

            $records[] = $matches[0];
        }

        return $records;
    }

    public function selectionForEdit(int $bookId): array
    {
        $selection = $this->selection($bookId);

        if ($selection['AuthorIDs'] && $selection['PublisherID']) {
            return $selection;
        }

        $stmt = $this->db->prepare(
            'SELECT Author, Publisher FROM book WHERE BookID = ?'
        );
        $stmt->execute([$bookId]);
        $legacy = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$legacy) {
            return $selection;
        }

        if (!$selection['AuthorIDs']) {
            $legacyAuthor = trim((string) $legacy['Author']);
            $authorRecords = $this->findLegacyRecords(
                'authors',
                $legacyAuthor === '' ? [] : [$legacyAuthor]
            );

            if (!$authorRecords && $legacyAuthor !== '') {
                $authorNames = preg_split(
                    '/\s*,\s*/u',
                    $legacyAuthor,
                    -1,
                    PREG_SPLIT_NO_EMPTY
                );

                if (
                    is_array($authorNames)
                    && count($authorNames) > 1
                    && count($authorNames) <= 20
                ) {
                    $authorRecords = $this->findLegacyRecords(
                        'authors',
                        $authorNames
                    );
                }
            }

            $selection['Authors'] = $authorRecords;
            $selection['AuthorIDs'] = array_map(
                'intval',
                array_column($authorRecords, 'ID')
            );
        }

        if (!$selection['PublisherID']) {
            $publisherName = trim((string) $legacy['Publisher']);
            $publisherRecords = $this->findLegacyRecords(
                'publishers',
                $publisherName === '' ? [] : [$publisherName]
            );
            $selection['PublisherProfile'] = $publisherRecords[0] ?? null;
            $selection['PublisherID'] = (int) (
                $selection['PublisherProfile']['ID'] ?? 0
            );
        }

        return $selection;
    }

    public function decorate(array $books): array
    {
        if (!$books) {
            return [];
        }

        $ids = array_values(array_unique(array_map(
            'intval',
            array_column($books, 'BookID')
        )));

        $marks = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $this->db->prepare(
            "SELECT l.BookID, a.AuthorID AS ID, a.Name, a.Description,
                    a.Status, a.AvatarURL
             FROM book_author l
             JOIN author a ON a.AuthorID = l.AuthorID
             WHERE l.BookID IN ($marks)
             ORDER BY l.SortOrder, a.AuthorID"
        );
        $stmt->execute($ids);

        $authors = [];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $authors[(int) $row['BookID']][] = $row;
        }

        $stmt = $this->db->prepare(
            "SELECT l.BookID, p.PublisherID AS ID, p.Name, p.Description,
                    p.Status, p.LogoURL
             FROM book_publisher l
             JOIN publisher p ON p.PublisherID = l.PublisherID
             WHERE l.BookID IN ($marks)"
        );
        $stmt->execute($ids);

        $publishers = [];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $publishers[(int) $row['BookID']] = $row;
        }

        foreach ($books as &$book) {
            $book['Authors'] =
                $authors[(int) $book['BookID']] ?? [];

            $book['PublisherProfile'] =
                $publishers[(int) $book['BookID']] ?? null;
        }
        unset($book);

        return $books;
    }

    public function books(
        string $kind,
        int $id,
        bool $public = true,
        int $start = 0,
        int $length = 12
    ): array {
        [, $key, $link] = $this->config($kind);

        $where = "EXISTS (
            SELECT 1 FROM $link l
            WHERE l.BookID = b.BookID AND l.$key = ?
        )";

        if ($public) {
            $where .= ' AND b.Status = 1';
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM book b WHERE $where"
        );
        $stmt->execute([$id]);
        $total = (int) $stmt->fetchColumn();

        $start = max(0, $start);
        $length = max(1, min(100, $length));

        $stmt = $this->db->prepare(
            "SELECT b.*, c.Name AS Category
             FROM book b
             LEFT JOIN category c ON c.CategoryID = b.CategoryID
             WHERE $where
             ORDER BY b.BookID DESC
             LIMIT $length OFFSET $start"
        );
        $stmt->execute([$id]);

        return [
            'items' => $this->decorate(
                $stmt->fetchAll(PDO::FETCH_ASSOC)
            ),
            'total' => $total
        ];
    }

    private function syncLabels(int $bookId): void
    {
        $selected = $this->selection($bookId);

        if ($selected['Authors']) {
            $stmt = $this->db->prepare(
                'UPDATE book SET Author = ? WHERE BookID = ?'
            );
            $stmt->execute([
                implode(', ', array_column($selected['Authors'], 'Name')),
                $bookId
            ]);
        }

        if ($selected['PublisherProfile']) {
            $stmt = $this->db->prepare(
                'UPDATE book SET Publisher = ? WHERE BookID = ?'
            );
            $stmt->execute([
                $selected['PublisherProfile']['Name'],
                $bookId
            ]);
        }
    }

    private function replaceLinks(
        int $bookId,
        array $authorIds,
        int $publisherId
    ): void {
        $stmt = $this->db->prepare(
            'DELETE FROM book_author WHERE BookID = ?'
        );
        $stmt->execute([$bookId]);

        $stmt = $this->db->prepare(
            'INSERT INTO book_author (BookID, AuthorID, SortOrder)
             VALUES (?, ?, ?)'
        );

        foreach (array_values(array_unique($authorIds)) as $order => $id) {
            $stmt->execute([$bookId, $id, $order]);
        }

        $stmt = $this->db->prepare(
            'DELETE FROM book_publisher WHERE BookID = ?'
        );
        $stmt->execute([$bookId]);

        if ($publisherId > 0) {
            $stmt = $this->db->prepare(
                'INSERT INTO book_publisher (BookID, PublisherID)
                 VALUES (?, ?)'
            );
            $stmt->execute([$bookId, $publisherId]);
        }

        $this->syncLabels($bookId);
    }

    public function save(
        string $kind,
        ?int $id,
        array $data
    ): int {
        [$table, $key, $link, $imageField] = $this->config($kind);

        $name = $data['Name'] ?? '';
        $description = $data['Description'] ?? '';
        $imageUrl = $data[$imageField] ?? null;

        if (
            !is_string($name) ||
            !is_string($description) ||
            ($imageUrl !== null && !is_string($imageUrl))
        ) {
            throw new InvalidArgumentException('Nội dung không hợp lệ.');
        }

        $name = trim($name);
        $description = trim($description);
        $nameLength = preg_match_all('/./us', $name);

        if (
            $nameLength === false ||
            $nameLength < 1 ||
            $nameLength > 255 ||
            preg_match('/[<>]/u', $name)
        ) {
            throw new InvalidArgumentException(
                'Tên phải có 1–255 ký tự và không chứa dấu < hoặc >.'
            );
        }

        if (strlen($description) > 60000) {
            throw new InvalidArgumentException('Phần giới thiệu quá dài.');
        }

        if ($imageUrl !== null && strlen($imageUrl) > 2048) {
            throw new InvalidArgumentException('Đường dẫn ảnh quá dài.');
        }

        $status = filter_var(
            $data['Status'] ?? 1,
            FILTER_VALIDATE_INT
        );

        if (!in_array($status, [0, 1], true)) {
            throw new InvalidArgumentException('Trạng thái không hợp lệ.');
        }

        return $this->atomic(function () use (
            $kind,
            $table,
            $key,
            $link,
            $imageField,
            $id,
            $name,
            $description,
            $imageUrl,
            $status
        ) {
            if ($id !== null) {
                if (!$this->find($kind, $id)) {
                    throw new InvalidArgumentException(
                        'Không tìm thấy bản ghi.'
                    );
                }

                $stmt = $this->db->prepare(
                    "UPDATE $table
                     SET Name = ?, Description = ?, $imageField = ?, Status = ?
                     WHERE $key = ?"
                );
                $stmt->execute([
                    $name,
                    $description,
                    $imageUrl,
                    $status,
                    $id
                ]);

                $stmt = $this->db->prepare(
                    "SELECT BookID FROM $link WHERE $key = ?"
                );
                $stmt->execute([$id]);

                foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $bookId) {
                    $this->syncLabels((int) $bookId);
                }

                return $id;
            }

            $stmt = $this->db->prepare(
                "INSERT INTO $table
                    (Name, Description, $imageField, Status)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$name, $description, $imageUrl, $status]);

            return (int) $this->db->lastInsertId();
        });
    }

    public function saveBook(
        Book $bookModel,
        ?int $bookId,
        array $data
    ): int {
        return $this->atomic(function () use ($bookModel, $bookId, $data) {
            if (!is_array($data['AuthorIDs'] ?? null)) {
                throw new InvalidArgumentException(
                    'Hãy chọn ít nhất một tác giả.'
                );
            }

            $authorIds = array_values(array_unique(array_map(
                fn($id) => $this->positiveId($id),
                $data['AuthorIDs']
            )));

            if (!$authorIds || count($authorIds) > 20) {
                throw new InvalidArgumentException(
                    'Hãy chọn từ 1 đến 20 tác giả.'
                );
            }

            $publisherId = $this->positiveId(
                $data['PublisherID'] ?? null
            );

            if ($bookId !== null) {
                $stmt = $this->db->prepare(
                    'SELECT BookID FROM book WHERE BookID = ?'
                );
                $stmt->execute([$bookId]);

                if ($bookId <= 0 || !$stmt->fetchColumn()) {
                    throw new InvalidArgumentException(
                        'Không tìm thấy sách.'
                    );
                }
            }

            $old = $bookId
                ? $this->selection($bookId)
                : ['AuthorIDs' => [], 'PublisherID' => 0];

            $authorNames = [];

            foreach ($authorIds as $id) {
                $author = $this->find('authors', $id);

                if (
                    !$author ||
                    (
                        (int) $author['Status'] !== 1 &&
                        !in_array($id, $old['AuthorIDs'], true)
                    )
                ) {
                    throw new InvalidArgumentException(
                        'Tác giả không tồn tại hoặc đang bị ẩn.'
                    );
                }

                $authorNames[] = $author['Name'];
            }

            $publisher = $this->find('publishers', $publisherId);

            if (
                !$publisher ||
                (
                    (int) $publisher['Status'] !== 1 &&
                    $old['PublisherID'] !== $publisherId
                )
            ) {
                throw new InvalidArgumentException(
                    'Nhà xuất bản không tồn tại hoặc đang bị ẩn.'
                );
            }

            $data['Author'] = implode(', ', $authorNames);
            $data['Publisher'] = $publisher['Name'];

            $savedId = $bookId === null
                ? $bookModel->addBook($data)
                : (
                    $bookModel->updateBook($bookId, $data)
                        ? $bookId
                        : false
                );

            if (!$savedId) {
                throw new RuntimeException('Không lưu được sách.');
            }

            $savedId = (int) $savedId;
            $this->replaceLinks($savedId, $authorIds, $publisherId);

            $extras = $data['ExtraCategoryIDs'] ?? [];

            if (!is_array($extras)) {
                throw new InvalidArgumentException(
                    'Danh sách thể loại phụ không hợp lệ.'
                );
            }

            $categoryIds = [];

            foreach ($extras as $value) {
                if ($value === '' || $value === null) {
                    continue;
                }

                $id = $this->positiveId($value);

                if ($id !== (int) ($data['CategoryID'] ?? 0)) {
                    $categoryIds[$id] = $id;
                }
            }

            $stmt = $this->db->prepare(
                'DELETE FROM book_category WHERE BookID = ?'
            );
            $stmt->execute([$savedId]);

            $stmt = $this->db->prepare(
                'INSERT INTO book_category (BookID, CategoryID)
                 VALUES (?, ?)'
            );

            foreach ($categoryIds as $id) {
                $stmt->execute([$savedId, $id]);
            }

            return $savedId;
        });
    }

    public function importLegacy(array $mapping = []): int
    {
        return $this->atomic(function () use ($mapping) {
            $getOrCreate = function (string $kind, string $name): int {
                [$table, $key] = $this->config($kind);

                $stmt = $this->db->prepare(
                    "SELECT $key FROM $table WHERE Name = ?"
                );
                $stmt->execute([$name]);
                $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

                if (count($ids) > 1) {
                    throw new RuntimeException(
                        'Có nhiều hồ sơ cùng tên, cần ánh xạ thủ công: '
                        . $name
                    );
                }

                return $ids
                    ? (int) $ids[0]
                    : $this->save($kind, null, [
                        'Name' => $name,
                        'Description' => '',
                        'Status' => 1
                    ]);
            };

            $books = $this->db->query(
                'SELECT BookID, Author, Publisher
                 FROM book ORDER BY BookID'
            )->fetchAll(PDO::FETCH_ASSOC);

            $changed = 0;

            foreach ($books as $book) {
                $id = (int) $book['BookID'];
                $old = $this->selection($id);

                if ($old['AuthorIDs'] && $old['PublisherID']) {
                    continue;
                }

                $authorIds = $old['AuthorIDs'];
                $publisherId = $old['PublisherID'];

                if (!$authorIds) {
                    $raw = trim($book['Author']);
                    $names = $mapping[$raw]
                        ?? ($raw === '' ? [] : [$raw]);

                    if (!is_array($names) || count($names) > 20) {
                        throw new RuntimeException(
                            'Mapping tác giả không hợp lệ.'
                        );
                    }

                    foreach ($names as $name) {
                        if (!is_string($name) || trim($name) === '') {
                            throw new RuntimeException(
                                'Tên trong mapping không hợp lệ.'
                            );
                        }

                        $authorIds[] = $getOrCreate(
                            'authors',
                            trim($name)
                        );
                    }
                }

                if (!$publisherId && trim($book['Publisher']) !== '') {
                    $publisherId = $getOrCreate(
                        'publishers',
                        trim($book['Publisher'])
                    );
                }

                $this->replaceLinks($id, $authorIds, $publisherId);
                $changed++;
            }

            return $changed;
        });
    }
}