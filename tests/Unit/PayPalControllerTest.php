<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * PayPalControllerTest
 *
 * Kiểm thử các helper thuần-logic trong PayPalController
 * mà không cần HTTP, session hay kết nối thật đến PayPal.
 *
 * convertToPayPalAmount() và một số guard được test qua
 * anonymous subclass để truy cập private method.
 */
class PayPalControllerTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Helper: tạo subclass expose private method
    // -------------------------------------------------------------------------
    private function makeController(): object
    {
        // Load các dependency tối thiểu (stub các class cần DB)
        $this->stubClassIfNotExists('Order');
        $this->stubClassIfNotExists('Address');
        $this->stubClassIfNotExists('OrderDetail');
        $this->stubClassIfNotExists('Promo');
        $this->stubClassIfNotExists('PaymentMethod');
        $this->stubClassIfNotExists('SnsService');
        $this->stubClassIfNotExists('Book');

        require_once ROOT_PATH . '/app/controllers/BaseController.php';
        require_once ROOT_PATH . '/app/controllers/PayPalController.php';

        return new class extends \PayPalController {
            public function __construct()
            {
                // Bỏ qua constructor gốc (tạo model/DB)
            }

            // Expose private method để test
            public function exposeConvert(float $amount): string
            {
                return $this->convertToPayPalAmount($amount);
            }
        };
    }

    private function stubClassIfNotExists(string $className): void
    {
        if (!class_exists($className)) {
            eval("class {$className} { public function __construct() {} public function __call(\$n,\$a){} }");
        }
    }

    // -------------------------------------------------------------------------
    // convertToPayPalAmount() — chuyển VND → USD
    // -------------------------------------------------------------------------

    public function testConvertVndToUsdRoundsToTwoDecimals(): void
    {
        $ctrl = $this->makeController();

        // 500,000 VND / 25,000 = 20.00 USD
        $result = $ctrl->exposeConvert(500_000);
        $this->assertSame('20.00', $result);
    }

    public function testConvertSmallAmountDoesNotReturnZero(): void
    {
        $ctrl   = $this->makeController();
        $result = (float) $ctrl->exposeConvert(25_000);  // 1 USD

        $this->assertGreaterThan(0, $result);
    }

    public function testConvertLargeAmountFormatsCorrectly(): void
    {
        $ctrl = $this->makeController();
        // 2,500,000 VND / 25,000 = 100.00 USD
        $this->assertSame('100.00', $ctrl->exposeConvert(2_500_000));
    }

    public function testConvertReturnsStringType(): void
    {
        $ctrl = $this->makeController();
        $this->assertIsString($ctrl->exposeConvert(100_000));
    }
}
