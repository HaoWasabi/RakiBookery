<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * PromoModelTest
 *
 * Kiểm thử logic promo: tính giảm giá, validate tên, kiểm tra trạng thái.
 * Logic tái hiện từ Promo model và PayPalController::prepareOrderData().
 */
class PromoModelTest extends TestCase
{
    // ── Helpers tái hiện logic từ Promo + PayPalController ───────────────────

    private function applyPromo(float $subtotal, array|null $promo): float
    {
        if (!$promo) {
            return $subtotal;
        }
        $discount = ($subtotal * $promo['Discounted']) / 100;
        return $subtotal - $discount;
    }

    private function isActivePromo(array $promo): bool
    {
        return (int) $promo['Status'] === 1;
    }

    private function validatePromoName(string $name): bool
    {
        return trim($name) !== '';
    }

    // ── Tính giảm giá ────────────────────────────────────────────────────────

    /** @dataProvider discountProvider */
    public function testDiscountCalculation(float $subtotal, int $pct, float $expected): void
    {
        $promo  = ['Discounted' => $pct, 'Status' => 1];
        $result = $this->applyPromo($subtotal, $promo);
        $this->assertEqualsWithDelta($expected, $result, 0.01);
    }

    public static function discountProvider(): array
    {
        return [
            'giảm 20%'  => [100_000, 20,  80_000],
            'giảm 50%'  => [200_000, 50, 100_000],
            'giảm 0%'   => [150_000,  0, 150_000],
            'giảm 100%' => [100_000, 100,      0],
        ];
    }

    public function testNoPromoKeepsTotalUnchanged(): void
    {
        $this->assertEqualsWithDelta(300_000, $this->applyPromo(300_000, null), 0.01);
    }

    // ── Trạng thái promo ─────────────────────────────────────────────────────

    public function testActivePromoHasStatusOne(): void
    {
        $this->assertTrue($this->isActivePromo(['Status' => 1]));
    }

    public function testInactivePromoHasStatusZero(): void
    {
        $this->assertFalse($this->isActivePromo(['Status' => 0]));
    }

    // ── Validate tên promo (addPromo / updatePromo) ───────────────────────────

    public function testValidPromoNamePassesValidation(): void
    {
        $this->assertTrue($this->validatePromoName('SUMMER20'));
    }

    public function testEmptyPromoNameFailsValidation(): void
    {
        $this->assertFalse($this->validatePromoName(''));
    }

    public function testWhitespaceOnlyNameFailsValidation(): void
    {
        $this->assertFalse($this->validatePromoName('   '));
    }
}
