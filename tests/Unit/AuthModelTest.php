<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * AuthModelTest
 *
 * Kiểm thử logic Auth model không cần DB thật.
 * Database stub (SQLite in-memory) đã được load ở bootstrap,
 * nên BaseModel::__construct() sẽ không throw khi tạo Auth.
 */
class AuthModelTest extends TestCase
{
    private function makeAuth(\PDO $pdo): \Auth
    {
        require_once ROOT_PATH . '/app/models/BaseModel.php';
        require_once ROOT_PATH . '/app/models/Auth.php';

        // Inject PDO mock trực tiếp để kiểm soát query trả về
        return new class($pdo) extends \Auth {
            public function __construct(\PDO $conn)
            {
                $this->conn = $conn;
            }
        };
    }

    // -------------------------------------------------------------------------
    // isAdmin()
    // -------------------------------------------------------------------------

    public function testIsAdminTrueForAdminRole(): void
    {
        $auth = $this->makeAuth($this->createMock(\PDO::class));
        $this->assertTrue($auth->isAdmin(['Role' => 'admin']));
    }

    public function testIsAdminFalseForUserRole(): void
    {
        $auth = $this->makeAuth($this->createMock(\PDO::class));
        $this->assertFalse($auth->isAdmin(['Role' => 'user']));
    }

    public function testIsAdminFalseWhenRoleKeyMissing(): void
    {
        $auth = $this->makeAuth($this->createMock(\PDO::class));
        $this->assertFalse($auth->isAdmin([]));
    }

    // -------------------------------------------------------------------------
    // login() — tài khoản bị khóa
    // -------------------------------------------------------------------------

    public function testLoginReturnsAccountLockedWhenStatusZero(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn([
            'UserID' => 1, 'Name' => 'Test', 'Email' => 'a@b.com',
            'Password' => password_hash('secret', PASSWORD_BCRYPT),
            'Role' => 'user', 'Status' => 0,
        ]);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $result = $this->makeAuth($pdo)->login('a@b.com', 'secret');
        $this->assertSame(['error' => 'account_locked'], $result);
    }

    // -------------------------------------------------------------------------
    // login() — sai mật khẩu
    // -------------------------------------------------------------------------

    public function testLoginReturnsInvalidCredentialsOnWrongPassword(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn([
            'UserID' => 1, 'Name' => 'Test', 'Email' => 'a@b.com',
            'Password' => password_hash('correct', PASSWORD_BCRYPT),
            'Role' => 'user', 'Status' => 1,
        ]);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $result = $this->makeAuth($pdo)->login('a@b.com', 'wrong');
        $this->assertSame(['error' => 'invalid_credentials'], $result);
    }

    // -------------------------------------------------------------------------
    // login() — không tìm thấy user
    // -------------------------------------------------------------------------

    public function testLoginReturnsInvalidCredentialsWhenUserNotFound(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn(false);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $result = $this->makeAuth($pdo)->login('nobody@x.com', 'any');
        $this->assertSame(['error' => 'invalid_credentials'], $result);
    }

    // -------------------------------------------------------------------------
    // login() — thành công
    // -------------------------------------------------------------------------

    public function testLoginReturnsUserDataOnSuccess(): void
    {
        $hash = password_hash('correct', PASSWORD_BCRYPT);
        $userData = [
            'UserID' => 42, 'Name' => 'Alice', 'Email' => 'alice@x.com',
            'Password' => $hash, 'Role' => 'user', 'Status' => 1,
        ];

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn($userData);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $result = $this->makeAuth($pdo)->login('alice@x.com', 'correct');
        $this->assertSame(42, $result['UserID']);
        $this->assertSame('alice@x.com', $result['Email']);
    }
}
