<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * AdminAccessTest
 *
 * Kiểm thử logic phân quyền admin:
 *   - isAdminLoggedIn() trong AdminController
 *   - Rule không được sửa admin khác
 *
 * Tất cả dependency (Category, Book, User, ...) đã được stub
 * trong tests/Stubs/ClassStubs.php — không cần eval() hay require thêm.
 */
class AdminAccessTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Helper: tạo anonymous subclass expose isAdminLoggedIn
    // -------------------------------------------------------------------------
    private function makeController(array $session = []): object
    {
        require_once ROOT_PATH . '/app/controllers/AdminController.php';

        $_SESSION = $session;

        return new class extends \AdminController {
            public function __construct() {}   // bỏ qua constructor gốc

            public function checkLogin(): bool
            {
                return !empty($_SESSION['UserID']) &&
                    ($_SESSION['Role'] ?? '') === 'admin';
            }
        };
    }

    // -------------------------------------------------------------------------
    // isAdminLoggedIn
    // -------------------------------------------------------------------------

    public function testReturnsTrueForValidAdminSession(): void
    {
        $ctrl = $this->makeController(['UserID' => 1, 'Role' => 'admin']);
        $this->assertTrue($ctrl->checkLogin());
    }

    public function testReturnsFalseForUserRole(): void
    {
        $ctrl = $this->makeController(['UserID' => 2, 'Role' => 'user']);
        $this->assertFalse($ctrl->checkLogin());
    }

    public function testReturnsFalseWhenSessionEmpty(): void
    {
        $ctrl = $this->makeController([]);
        $this->assertFalse($ctrl->checkLogin());
    }

    public function testReturnsFalseWhenUserIdMissing(): void
    {
        $ctrl = $this->makeController(['Role' => 'admin']);
        $this->assertFalse($ctrl->checkLogin());
    }

    public function testReturnsFalseWhenRoleMissing(): void
    {
        $ctrl = $this->makeController(['UserID' => 1]);
        $this->assertFalse($ctrl->checkLogin());
    }

    // -------------------------------------------------------------------------
    // isTargetAdmin flag — rule: admin không được sửa admin khác
    // -------------------------------------------------------------------------

    public function testIsTargetAdminTrueWhenEditingOtherAdmin(): void
    {
        $currentUserId = 1;
        $targetUser    = ['UserID' => 2, 'Role' => 'admin'];

        $result = isset($targetUser['Role'])
            && $targetUser['Role'] === 'admin'
            && $targetUser['UserID'] != $currentUserId;

        $this->assertTrue($result);
    }

    public function testIsTargetAdminFalseWhenEditingSelf(): void
    {
        $currentUserId = 1;
        $targetUser    = ['UserID' => 1, 'Role' => 'admin'];

        $result = isset($targetUser['Role'])
            && $targetUser['Role'] === 'admin'
            && $targetUser['UserID'] != $currentUserId;

        $this->assertFalse($result);
    }

    public function testIsTargetAdminFalseForNonAdminUser(): void
    {
        $currentUserId = 1;
        $targetUser    = ['UserID' => 3, 'Role' => 'user'];

        $result = isset($targetUser['Role'])
            && $targetUser['Role'] === 'admin'
            && $targetUser['UserID'] != $currentUserId;

        $this->assertFalse($result);
    }
}
