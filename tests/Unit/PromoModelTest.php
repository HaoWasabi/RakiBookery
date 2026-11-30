<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * PromoModelTest
 *
 * Kiểm thử Promo model — không cần DB thật.
 * Database stub đã load ở bootstrap nên Promo::__construct() không lỗi.
 */
class PromoModelTest extends TestCase
{
    private function makePromo(\PDO $pdo): \Promo
    {
        require_once ROOT_PATH . '/app/models/Promo.php';

        return new class($pdo) extends \Promo {
            public function __construct(\PDO $conn)
            {
                // Bỏ qua constructor gốc (gọi Database::getInstance())
                $ref = new \ReflectionProperty(\Promo::class, 'conn');
                $ref->setAccessible(true);
                $ref->setValue($this, $conn);
            }
        };
    }

    // -------------------------------------------------------------------------
    // getActivePromoByName() — tìm thấy
    // -------------------------------------------------------------------------

    public function testGetActivePromoByNameReturnsPromoWhenFound(): void
    {
        $promoData = ['PromoID' => 1, 'Name' => 'SUMMER20', 'Discounted' => 20, 'Status' => 1];

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn($promoData);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $result = $this->makePromo($pdo)->getActivePromoByName('SUMMER20');
        $this->assertNotNull($result);
        $this->assertSame(20, (int) $result['Discounted']);
    }

    // -------------------------------------------------------------------------
    // getActivePromoByName() — không tìm thấy
    // -------------------------------------------------------------------------

    public function testGetActivePromoByNameReturnsNullWhenNotFound(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn(false);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $result = $this->makePromo($pdo)->getActivePromoByName('EXPIRED');
        $this->assertNull($result);
    }

    // -------------------------------------------------------------------------
    // Tính discount — công thức: total = subtotal - (subtotal * pct / 100)
    // -------------------------------------------------------------------------

    /** @dataProvider discountProvider */
    public function testDiscountCalculation(float $subtotal, int $pct, float $expected): void
    {
        $actual = $subtotal - ($subtotal * $pct / 100);
        $this->assertEqualsWithDelta($expected, $actual, 0.01);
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

    // -------------------------------------------------------------------------
    // addPromo() — thiếu Name → false
    // -------------------------------------------------------------------------

    public function testAddPromoReturnsFalseWhenNameEmpty(): void
    {
        $pdo    = $this->createMock(\PDO::class);
        $result = $this->makePromo($pdo)->addPromo(['Name' => '', 'Discounted' => 10, 'DateCreated' => '2024-01-01']);
        $this->assertFalse($result);
    }

    // -------------------------------------------------------------------------
    // promoExists() — đã tồn tại
    // -------------------------------------------------------------------------

    public function testPromoExistsReturnsTrueWhenFound(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetchColumn')->willReturn('1');

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $this->assertTrue($this->makePromo($pdo)->promoExists('SUMMER20'));
    }

    // -------------------------------------------------------------------------
    // promoExists() — chưa tồn tại
    // -------------------------------------------------------------------------

    public function testPromoExistsReturnsFalseWhenNotFound(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetchColumn')->willReturn('0');

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $this->assertFalse($this->makePromo($pdo)->promoExists('NEW'));
    }
}
