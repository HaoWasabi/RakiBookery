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

    $pdo = Database::getInstance()->getConnection();
    $verifyLinks = static function () use ($pdo): array {
        return $pdo->query(
            'SELECT COUNT(*) AS TotalBooks,
                COALESCE(SUM(NOT EXISTS (
                    SELECT 1 FROM book_author ba
                    WHERE ba.BookID = b.BookID
                )), 0) AS MissingAuthors,
                COALESCE(SUM(NOT EXISTS (
                    SELECT 1 FROM book_publisher bp
                    WHERE bp.BookID = b.BookID
                )), 0) AS MissingPublishers
             FROM book b'
        )->fetch(PDO::FETCH_ASSOC);
    };
    $reportLinks = static function () use ($verifyLinks): array {
        $result = $verifyLinks();
        echo 'Kiểm tra liên kết: ';
        echo json_encode($result, JSON_UNESCAPED_UNICODE) . PHP_EOL;

        return $result;
    };
    $assertLinksComplete = static function (array $result): void {
        if (
            (int) $result['MissingAuthors'] > 0
            || (int) $result['MissingPublishers'] > 0
        ) {
            throw new RuntimeException(
                'Vẫn còn sách thiếu liên kết tác giả hoặc nhà xuất bản. '
                . 'Kiểm tra dữ liệu Author/Publisher cũ rồi chạy lại.'
            );
        }
    };

    if (in_array('--verify', $argv, true)) {
        $assertLinksComplete($reportLinks());
        exit(0);
    }

    if (!in_array('--apply', $argv, true)) {
        $reportLinks();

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
        echo 'sau khi đã chạy SQL mục 1. Dùng --verify để kiểm tra ';
        echo 'độ bao phủ liên kết.' . PHP_EOL;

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
    $assertLinksComplete($reportLinks());
} catch (Throwable $failure) {
    fwrite(
        STDERR,
        'Không chuyển được dữ liệu: '
        . $failure->getMessage()
        . PHP_EOL
    );

    exit(1);
}