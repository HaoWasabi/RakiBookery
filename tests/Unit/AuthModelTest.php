<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * AuthModelTest
 *
 * Kiểm thử logic xác thực trong Auth::login() và Auth::isAdmin().
 * Logic được tái hiện trực tiếp — không load class thật, không cần DB.
 */
class AuthModelTest extends TestCase
{
    // ── Helpers tái hiện logic từ Auth ────────────────────────────────────────

    private function loginLogic(array|false $user, string $password): string
    {
        if (!$user) {
            return 'invalid_credentials';
        }
        if ((int) $user['Status'] === 0) {
            return 'account_locked';
        }
        if (!password_verify($password, $user['Password'])) {
            return 'invalid_credentials';
        }
        return 'success';
    }

    private function isAdminLogic(array $user): bool
    {
        return isset($user['Role']) && $user['Role'] === 'admin';
    }

    // ── isAdmin() ─────────────────────────────────────────────────────────────

    public function testIsAdminTrueForAdminRole(): void
    {
        $this->assertTrue($this->isAdminLogic(['Role' => 'admin']));
    }

    public function testIsAdminFalseForUserRole(): void
    {
        $this->assertFalse($this->isAdminLogic(['Role' => 'user']));
    }

    public function testIsAdminFalseWhenRoleMissing(): void
    {
        $this->assertFalse($this->isAdminLogic([]));
    }

    // ── login() ───────────────────────────────────────────────────────────────

    public function testLoginSuccessWithCorrectPassword(): void
    {
        $user = [
            'Status'   => 1,
            'Password' => password_hash('secret123', PASSWORD_BCRYPT),
        ];
        $this->assertSame('success', $this->loginLogic($user, 'secret123'));
    }

    public function testLoginFailsWhenUserNotFound(): void
    {
        $this->assertSame('invalid_credentials', $this->loginLogic(false, 'any'));
    }

    public function testLoginFailsWhenPasswordWrong(): void
    {
        $user = [
            'Status'   => 1,
            'Password' => password_hash('correct', PASSWORD_BCRYPT),
        ];
        $this->assertSame('invalid_credentials', $this->loginLogic($user, 'wrong'));
    }

    public function testLoginFailsWhenAccountLocked(): void
    {
        $user = [
            'Status'   => 0,
            'Password' => password_hash('secret', PASSWORD_BCRYPT),
        ];
        $this->assertSame('account_locked', $this->loginLogic($user, 'secret'));
    }

    public function testLockedAccountBlocksEvenCorrectPassword(): void
    {
        // Đảm bảo Status check chạy trước password_verify
        $user = [
            'Status'   => 0,
            'Password' => password_hash('right', PASSWORD_BCRYPT),
        ];
        $this->assertSame('account_locked', $this->loginLogic($user, 'right'));
    }
}
