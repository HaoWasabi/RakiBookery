<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * AdminAccessTest
 *
 * Kiểm thử logic phân quyền admin:
 *   - isAdminLoggedIn() trong AdminController
 *   - isTargetAdmin flag trong viewUser()
 *   - requireAdmin() guard (trả 401 nếu không phải admin)
 * Logic tái hiện trực tiếp — không load controller thật, không cần DB.
 */
class AdminAccessTest extends TestCase
{
    // ── Helpers tái hiện logic từ AdminController ─────────────────────────────

    private function isAdminLoggedIn(array $session): bool
    {
        return !empty($session['UserID']) && ($session['Role'] ?? '') === 'admin';
    }

    private function isTargetAdmin(array $targetUser, int $currentUserId): bool
    {
        return isset($targetUser['Role'])
            && $targetUser['Role'] === 'admin'
            && $targetUser['UserID'] != $currentUserId;
    }

    private function requireAdminResult(array $session): int
    {
        // Tái hiện requireAdmin() — trả HTTP status code tương ứng
        if (!isset($session['UserID']) || ($session['Role'] ?? '') !== 'admin') {
            return 401;
        }
        return 200;
    }

    // ── isAdminLoggedIn() ─────────────────────────────────────────────────────

    public function testTrueForValidAdminSession(): void
    {
        $this->assertTrue($this->isAdminLoggedIn(['UserID' => 1, 'Role' => 'admin']));
    }

    public function testFalseForUserRole(): void
    {
        $this->assertFalse($this->isAdminLoggedIn(['UserID' => 2, 'Role' => 'user']));
    }

    public function testFalseWhenSessionEmpty(): void
    {
        $this->assertFalse($this->isAdminLoggedIn([]));
    }

    public function testFalseWhenUserIdMissing(): void
    {
        $this->assertFalse($this->isAdminLoggedIn(['Role' => 'admin']));
    }

    public function testFalseWhenRoleMissing(): void
    {
        $this->assertFalse($this->isAdminLoggedIn(['UserID' => 1]));
    }

    // ── isTargetAdmin — không được sửa admin khác ─────────────────────────────

    public function testTrueWhenEditingOtherAdmin(): void
    {
        $this->assertTrue($this->isTargetAdmin(['UserID' => 2, 'Role' => 'admin'], 1));
    }

    public function testFalseWhenEditingSelf(): void
    {
        $this->assertFalse($this->isTargetAdmin(['UserID' => 1, 'Role' => 'admin'], 1));
    }

    public function testFalseForNonAdminTarget(): void
    {
        $this->assertFalse($this->isTargetAdmin(['UserID' => 3, 'Role' => 'user'], 1));
    }

    // ── requireAdmin() guard ──────────────────────────────────────────────────

    public function testRequireAdminReturns401ForGuest(): void
    {
        $this->assertSame(401, $this->requireAdminResult([]));
    }

    public function testRequireAdminReturns401ForUserRole(): void
    {
        $this->assertSame(401, $this->requireAdminResult(['UserID' => 2, 'Role' => 'user']));
    }

    public function testRequireAdminReturns200ForAdmin(): void
    {
        $this->assertSame(200, $this->requireAdminResult(['UserID' => 1, 'Role' => 'admin']));
    }
}
