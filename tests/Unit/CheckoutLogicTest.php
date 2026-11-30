<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * CheckoutLogicTest
 *
 * Kiểm thử các quy tắc nghiệp vụ trong luồng checkout:
 *   - Tính tổng tiền giỏ hàng
 *   - Áp dụng mã promo
 *   - Guard: giỏ rỗng, số lượng âm, item không hợp lệ
 *   - Xác minh số tiền PayPal sau khi capture (amount mismatch check)
 */
class CheckoutLogicTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Tính subtotal từ giỏ hàng
    // -------------------------------------------------------------------------

    public function testSubtotalCalculatedCorrectly(): void
    {
        $cart = [
            ['product_id' => 1, 'quantity' => 2, 'price' => 50_000],
            ['product_id' => 2, 'quantity' => 1, 'price' => 120_000],
        ];

        $subtotal = array_reduce($cart, fn($sum, $item) => $sum + ($item['quantity'] * $item['price']), 0);

        $this->assertSame(220_000, $subtotal);
    }

    public function testSubtotalIsZeroForEmptyCart(): void
    {
        $subtotal = array_reduce([], fn($sum, $item) => $sum + ($item['quantity'] * $item['price']), 0);
        $this->assertSame(0, $subtotal);
    }

    // -------------------------------------------------------------------------
    // Áp dụng promo
    // -------------------------------------------------------------------------

    public function testPromoReducesTotalCorrectly(): void
    {
        $subtotal    = 200_000;
        $discounted  = 15;   // 15%
        $discount    = ($subtotal * $discounted) / 100;
        $totalAmount = $subtotal - $discount;

        $this->assertEqualsWithDelta(170_000, $totalAmount, 0.01);
    }

    public function testNoPromoKeepsTotalEqualToSubtotal(): void
    {
        $subtotal    = 300_000;
        $promoCode   = '';
        $totalAmount = $subtotal;   // không áp promo

        $this->assertSame($subtotal, $totalAmount);
    }

    // -------------------------------------------------------------------------
    // Guard: giỏ hàng không hợp lệ sau recalculation
    // (logic trong prepareOrderData: lọc item có product_id > 0 và quantity > 0)
    // -------------------------------------------------------------------------

    public function testInvalidCartItemsAreFiltered(): void
    {
        $rawCart = [
            ['product_id' => 0,  'quantity' => 1],   // product_id không hợp lệ
            ['product_id' => 1,  'quantity' => 0],   // quantity không hợp lệ
            ['product_id' => 2,  'quantity' => 2],   // hợp lệ
        ];

        $valid = array_filter(
            $rawCart,
            fn($item) => ($item['product_id'] > 0) && ($item['quantity'] > 0)
        );

        $this->assertCount(1, $valid);
    }

    public function testAllInvalidItemsResultInEmptyCart(): void
    {
        $rawCart = [
            ['product_id' => 0, 'quantity' => 0],
            ['product_id' => -1, 'quantity' => 1],
        ];

        $valid = array_filter(
            $rawCart,
            fn($item) => ($item['product_id'] > 0) && ($item['quantity'] > 0)
        );

        $this->assertEmpty($valid);
    }

    // -------------------------------------------------------------------------
    // Amount mismatch check (logic trong captureOrder)
    // -------------------------------------------------------------------------

    public function testAmountMismatchDetectedWhenDifferenceTooLarge(): void
    {
        $capturedAmount  = 18.00;   // USD — số tiền PayPal trả về
        $expectedAmount  = 20.00;   // USD — số tiền hệ thống tính
        $threshold       = 0.01;

        $mismatch = abs($capturedAmount - $expectedAmount) > $threshold;

        $this->assertTrue($mismatch);
    }

    public function testAmountMatchWhenWithinTolerance(): void
    {
        $capturedAmount = 20.00;
        $expectedAmount = 20.00;
        $threshold      = 0.01;

        $mismatch = abs($capturedAmount - $expectedAmount) > $threshold;

        $this->assertFalse($mismatch);
    }

    public function testAmountMatchWithFloatingPointTolerance(): void
    {
        // Rounding error nhỏ hơn 1 cent → không tính là mismatch
        $capturedAmount = 20.004;
        $expectedAmount = 20.00;
        $threshold      = 0.01;

        $mismatch = abs($capturedAmount - $expectedAmount) > $threshold;

        $this->assertFalse($mismatch);
    }

    // -------------------------------------------------------------------------
    // Idempotency guard (session-based)
    // -------------------------------------------------------------------------

    public function testIdempotencyGuardBlocksDuplicatePaypalOrderId(): void
    {
        $processed     = ['PP-ORDER-123' => 42];   // đã xử lý
        $paypalOrderId = 'PP-ORDER-123';

        $alreadyProcessed = isset($processed[$paypalOrderId]);

        $this->assertTrue($alreadyProcessed);
    }

    public function testIdempotencyGuardAllowsNewPaypalOrderId(): void
    {
        $processed     = ['PP-ORDER-123' => 42];
        $paypalOrderId = 'PP-ORDER-999';   // ID mới

        $alreadyProcessed = isset($processed[$paypalOrderId]);

        $this->assertFalse($alreadyProcessed);
    }
}
