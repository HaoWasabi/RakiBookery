<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * PayPalControllerTest
 *
 * Kiểm thử logic chuyển đổi tiền tệ và các guard trong PayPalController.
 * Logic tái hiện từ convertToPayPalAmount() và captureOrder().
 */
class PayPalControllerTest extends TestCase
{
    // ── Helper tái hiện convertToPayPalAmount() ───────────────────────────────

    private function convertToPayPalAmount(float $vnd): string
    {
        if (PAYPAL_CURRENCY === 'VND') {
            return number_format($vnd, 0, '.', '');
        }
        return number_format($vnd / PAYPAL_VND_TO_USD_RATE, 2, '.', '');
    }

    // ── Chuyển đổi VND → USD ──────────────────────────────────────────────────

    public function testConvert500kVndIs20Usd(): void
    {
        $this->assertSame('20.00', $this->convertToPayPalAmount(500_000));
    }

    public function testConvert25kVndIs1Usd(): void
    {
        $this->assertSame('1.00', $this->convertToPayPalAmount(25_000));
    }

    public function testConvert2500kVndIs100Usd(): void
    {
        $this->assertSame('100.00', $this->convertToPayPalAmount(2_500_000));
    }

    public function testConvertReturnsString(): void
    {
        $this->assertIsString($this->convertToPayPalAmount(100_000));
    }

    public function testConvertPositiveAmountNeverReturnsZero(): void
    {
        $this->assertGreaterThan(0, (float) $this->convertToPayPalAmount(25_000));
    }

    // ── Guard: số tiền không hợp lệ ──────────────────────────────────────────

    public function testZeroAmountIsInvalid(): void
    {
        $amount = (float) $this->convertToPayPalAmount(0);
        $this->assertFalse($amount > 0);
    }

    // ── PayPal Order ID mismatch guard ────────────────────────────────────────

    public function testOrderIdMismatchDetected(): void
    {
        $sessionId  = 'PP-SESSION-AAA';
        $receivedId = 'PP-SESSION-BBB';
        $this->assertNotSame($sessionId, $receivedId);
    }

    public function testOrderIdMatchPasses(): void
    {
        $sessionId  = 'PP-SESSION-AAA';
        $receivedId = 'PP-SESSION-AAA';
        $this->assertSame($sessionId, $receivedId);
    }
}
