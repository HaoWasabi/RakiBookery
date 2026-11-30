<?php
/**
 * ClassStubs.php
 *
 * Khai báo tất cả stub class một lần duy nhất tại bootstrap.
 * Mỗi stub chỉ implement constructor rỗng và __call để không throw error
 * khi bất kỳ method nào được gọi.
 *
 * KHÔNG dùng eval() trong test — tránh "class already declared" khi
 * PHPUnit load nhiều file test trong cùng một process.
 */

// ── Models cần DB ─────────────────────────────────────────────────────────────

class Category
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
}

class Book
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
    public function getAvailableBookById(int $id): array|false { return false; }
    public function decrementStock(int $id, int $qty): bool { return true; }
    public function restoreStock(int $id, int $qty): bool { return true; }
}

class MockBookData
{
    public static function getCategories(): array { return []; }
    public function __call(string $name, array $args): mixed { return null; }
}

class User
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
}

class Order
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
    public function beginTransaction(): void {}
    public function commit(): void {}
    public function rollBack(): void {}
    public function createOrder(): int|false { return 1; }
    public function updateOrderStatus(): bool { return true; }
}

class Address
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
}

class OrderDetail
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
    public function createOrderDetail(): bool { return true; }
}

class PaymentMethod
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
    public function getAllPaymentMethods(): array { return []; }
}

// ── Services ──────────────────────────────────────────────────────────────────

class SnsService
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
    public function publish(string $subject, string $message): void {}
    public function notifyNewOrder(int $orderId, float $amount, string $method): void {}
}

// ── Controllers ───────────────────────────────────────────────────────────────

class BookController
{
    public function __construct() {}
    public function __call(string $name, array $args): mixed { return null; }
    public function getAllBooks(): array { return []; }
    public function getAllAvailableBooks(): array { return []; }
}
