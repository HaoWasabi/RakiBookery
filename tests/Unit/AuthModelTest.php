<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * AuthModelTest
 *
 * Kiểm thử các logic trong Auth model mà không cần kết nối DB thật.
 * PDO và PDOStatement được mock hoàn toàn.
 */
class AuthModelTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Helper: tạo Auth instance với PDO mock được inject
    // -------------------------------------------------------------------------
    private function makeAuth(MockObject $pdoMock): \Auth
    {
        // Auth kế thừa BaseModel, inject thẳng vào thuộc tính protected $conn
        require_once ROOT_PATH . '/app/models/BaseModel.php';
        require_once ROOT_PATH . '/app/models/Auth.php';

        $auth = $this->getMockBuilder(\Auth::class)
                     ->disableOriginalConstructor()
                     ->getMock();

        // Dùng Reflection để ghi đè $conn
        $ref = new \ReflectionProperty(\Auth::class, 'conn');
        $ref->setAccessible(true);
        $ref->setValue($auth, $pdoMock);

        // Trả về đối tượng thật (không phải mock method), chỉ mock constructor
        // Tạo lại theo cách inject thủ công
        $realAuth = new class($pdoMock) extends \Auth {
            public function __construct($conn)
            {
                $this->conn = $conn;
            }
        };

        return $realAuth;
    }

    // -------------------------------------------------------------------------
    // isAdmin()
    // -------------------------------------------------------------------------

    public function testIsAdminReturnsTrueForAdminRole(): void
    {
        require_once ROOT_PATH . '/app/models/BaseModel.php';
        require_once ROOT_PATH . '/app/models/Auth.php';

        $pdo  = $this->createMock(\PDO::class);
        $auth = $this->makeAuth($pdo);

        $this->assertTrue($auth->isAdmin(['Role' => 'admin']));
    }

    public function testIsAdminReturnsFalseForUserRole(): void
    {
        $pdo  = $this->createMock(\PDO::class);
        $auth = $this->makeAuth($pdo);

        $this->assertFalse($auth->isAdmin(['Role' => 'user']));
    }

    public function testIsAdminReturnsFalseWhenRoleKeyMissing(): void
    {
        $pdo  = $this->createMock(\PDO::class);
        $auth = $this->makeAuth($pdo);

        $this->assertFalse($auth->isAdmin([]));
    }

    // -------------------------------------------------------------------------
    // login() — tài khoản bị khóa
    // -------------------------------------------------------------------------

    public function testLoginReturnsAccountLockedWhenStatusIsZero(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn([
            'UserID'   => 1,
            'Name'     => 'Test User',
            'Email'    => 'test@example.com',
            'Password' => password_hash('secret', PASSWORD_BCRYPT),
            'Role'     => 'user',
            'Status'   => 0,   // ← bị khóa
        ]);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $auth   = $this->makeAuth($pdo);
        $result = $auth->login('test@example.com', 'secret');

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
            'UserID'   => 1,
            'Name'     => 'Test User',
            'Email'    => 'test@example.com',
            'Password' => password_hash('correct_password', PASSWORD_BCRYPT),
            'Role'     => 'user',
            'Status'   => 1,
        ]);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $auth   = $this->makeAuth($pdo);
        $result = $auth->login('test@example.com', 'wrong_password');

        $this->assertSame(['error' => 'invalid_credentials'], $result);
    }

    // -------------------------------------------------------------------------
    // login() — không tìm thấy user
    // -------------------------------------------------------------------------

    public function testLoginReturnsInvalidCredentialsWhenUserNotFound(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn(false);   // không có user

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $auth   = $this->makeAuth($pdo);
        $result = $auth->login('nonexistent@example.com', 'any');

        $this->assertSame(['error' => 'invalid_credentials'], $result);
    }

    // -------------------------------------------------------------------------
    // login() — thành công
    // -------------------------------------------------------------------------

    public function testLoginReturnsUserDataOnSuccess(): void
    {
        $hashedPw = password_hash('correct', PASSWORD_BCRYPT);
        $userData = [
            'UserID'   => 42,
            'Name'     => 'Alice',
            'Email'    => 'alice@example.com',
            'Password' => $hashedPw,
            'Role'     => 'user',
            'Status'   => 1,
        ];

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn($userData);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $auth   = $this->makeAuth($pdo);
        $result = $auth->login('alice@example.com', 'correct');

        $this->assertSame(42, $result['UserID']);
        $this->assertSame('alice@example.com', $result['Email']);
    }
}
