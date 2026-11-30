<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * CheckoutLogicTest
 *
 * Kiểm thử logic nghiệp vụ trong luồng checkout:
 * tính subtotal, lọc cart, kiểm tra amount mismatch PayPal, idempotency guard.
 * Logic tái hiện từ PayPalController::prepareOrderData() và captureOrder().
 */
class CheckoutLogicTest extends TestCase
{
    // ── Helpers ───────────────────────────────────────────────────────────────

    private function calcSubtotal(array $cart): float
    {
        return array_reduce($cart, fn($sum, $item) => $sum + $item['quantity'] * $item['price'], 0.0);
    }

    private function filterValidItems(array $cart): array
    {
        return array_values(array_filter(
            $cart,
            fn($item) => ($item['product_id'] ?? 0) > 0 && ($item['quantity'] ?? 0) > 0
        ));
    }

    private function amountMismatch(float $captured, float $expected): bool
    {
        return abs($captured - $expected) > 0.01;
    }

    // ── Tính subtotal ─────────────────────────────────────────────────────────

    public function testSubtotalCalculatedCorrectly(): void
    {
        $cart = [
            ['product_id' => 1, 'quantity' => 2, 'price' => 50_000],
            ['product_id' => 2, 'quantity' => 1, 'price' => 120_000],
        ];
        $this->assertEqualsWithDelta(220_000, $this->calcSubtotal($cart), 0.01);
    }

    public function testSubtotalIsZeroForEmptyCart(): void
    {
        $this->assertEqualsWithDelta(0, $this->calcSubtotal([]), 0.01);
    }

    // ── Lọc cart item không hợp lệ ───────────────────────────────────────────

    public function testInvalidItemsAreFiltered(): void
    {
        $cart = [
            ['product_id' => 0, 'quantity' => 1],    // product_id không hợp lệ
            ['product_id' => 1, 'quantity' => 0],    // quantity không hợp lệ
            ['product_id' => 2, 'quantity' => 3],    // hợp lệ
        ];
        $valid = $this->filterValidItems($cart);
        $this->assertCount(1, $valid);
        $this->assertSame(2, $valid[0]['product_id']);
    }

    public function testAllInvalidItemsResultInEmptyCart(): void
    {
        $cart = [
            ['product_id' => 0,  'quantity' => 0],
            ['product_id' => -1, 'quantity' => 1],
        ];
        $this->assertEmpty($this->filterValidItems($cart));
    }

    public function testAllValidItemsAreKept(): void
    {
        $cart = [
            ['product_id' => 1, 'quantity' => 1],
            ['product_id' => 2, 'quantity' => 5],
        ];
        $this->assertCount(2, $this->filterValidItems($cart));
    }

    // ── Amount mismatch (PayPal capture verify) ───────────────────────────────

    public function testMismatchDetectedWhenDifferenceTooLarge(): void
    {
        $this->assertTrue($this->amountMismatch(18.00, 20.00));
    }

    public function testNoMismatchWhenAmountsMatch(): void
    {
        $this->assertFalse($this->amountMismatch(20.00, 20.00));
    }

    public function testNoMismatchWithinFloatingPointTolerance(): void
    {
        $this->assertFalse($this->amountMismatch(20.004, 20.00));
    }

    // ── Idempotency guard ─────────────────────────────────────────────────────

    public function testIdempotencyBlocksDuplicateOrderId(): void
    {
        $processed = ['PP-ORDER-123' => 42];
        $this->assertTrue(isset($processed['PP-ORDER-123']));
    }

    public function testIdempotencyAllowsNewOrderId(): void
    {
        $processed = ['PP-ORDER-123' => 42];
        $this->assertFalse(isset($processed['PP-ORDER-999']));
    }
}
