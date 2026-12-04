<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Chỉ chạy bằng PHP CLI.');
}

require_once __DIR__ . '/../src/config/env.php';

loadEnv(__DIR__ . '/../.env');

require_once __DIR__ . '/../src/app/models/BookDirectory.php';

try {
    if (env('BOOK_DATA_SOURCE', 'db') === 'mock') {
        throw new RuntimeException(
            'Cần dùng BOOK_DATA_SOURCE=db để chuyển dữ liệu.'
        );
    }

    if (!in_array('--apply', $argv, true)) {
        $pdo = Database::getInstance()->getConnection();

        $rows = $pdo->query(
            'SELECT BookID, Author, Publisher
             FROM book
             ORDER BY BookID'
        )->fetchAll(PDO::FETCH_ASSOC);

        echo 'CHỈ XEM TRƯỚC, chưa ghi dữ liệu. Số sách: ';
        echo count($rows) . PHP_EOL;

        foreach ($rows as $row) {
            echo json_encode(
                $row,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ) . PHP_EOL;
        }

        echo 'Chạy lại với --apply để chuyển dữ liệu ';
        echo 'sau khi đã chạy SQL mục 1.' . PHP_EOL;

        exit(0);
    }

    $knownAuthors = [
        'Stephen Hawking, Leonard Mlodinow' => [
            'Stephen Hawking',
            'Leonard Mlodinow',
        ],
        'Henry Brighton, Howard Selina' => [
            'Henry Brighton',
            'Howard Selina',
        ],
    ];

    $result = (new BookDirectory())->importLegacy($knownAuthors);

    echo 'Đã chuyển dữ liệu: ';
    echo json_encode(
        $result,
        JSON_UNESCAPED_UNICODE
    ) . PHP_EOL;
} catch (Throwable $failure) {
    fwrite(
        STDERR,
        'Không chuyển được dữ liệu: '
        . $failure->getMessage()
        . PHP_EOL
    );

    exit(1);
}