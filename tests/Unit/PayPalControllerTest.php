<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * PayPalControllerTest
 *
 * Kiểm thử helper thuần-logic convertToPayPalAmount() trong PayPalController.
 * Tất cả dependency (Order, Address, Promo, ...) đã stub ở bootstrap.
 */
class PayPalControllerTest extends TestCase
{
    private function makeController(): object
    {
        require_once ROOT_PATH . '/app/controllers/PayPalController.php';

        return new class extends \PayPalController {
            public function __construct() {}   // bỏ qua constructor gốc

            public function exposeConvert(float $amount): string
            {
                return $this->convertToPayPalAmount($amount);
            }
        };
    }

    // -------------------------------------------------------------------------
    // convertToPayPalAmount() — VND → USD
    // -------------------------------------------------------------------------

    public function testConvertVndToUsdRoundsToTwoDecimals(): void
    {
        // 500,000 VND / 25,000 = 20.00 USD
        $this->assertSame('20.00', $this->makeController()->exposeConvert(500_000));
    }

    public function testConvertSmallAmountDoesNotReturnZero(): void
    {
        // 25,000 VND = 1.00 USD
        $this->assertGreaterThan(0, (float) $this->makeController()->exposeConvert(25_000));
    }

    public function testConvertLargeAmountFormatsCorrectly(): void
    {
        // 2,500,000 VND / 25,000 = 100.00 USD
        $this->assertSame('100.00', $this->makeController()->exposeConvert(2_500_000));
    }

    public function testConvertReturnsStringType(): void
    {
        $this->assertIsString($this->makeController()->exposeConvert(100_000));
    }
}
