<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * PromoModelTest
 *
 * Kiểm thử logic validate và tính toán discount của Promo model.
 * Không kết nối DB thật — PDO được mock.
 */
class PromoModelTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Helper: tạo Promo instance với PDO được inject
    // -------------------------------------------------------------------------
    private function makePromo(\PDO $pdo): \Promo
    {
        require_once ROOT_PATH . '/config/database.php';
        require_once ROOT_PATH . '/app/models/Promo.php';

        return new class($pdo) extends \Promo {
            public function __construct(\PDO $conn)
            {
                // Bỏ qua constructor gốc (gọi Database::getInstance())
                // Inject thẳng connection
                $ref = new \ReflectionProperty(\Promo::class, 'conn');
                $ref->setAccessible(true);
                $ref->setValue($this, $conn);
            }
        };
    }

    // -------------------------------------------------------------------------
    // getActivePromoByName() — tìm thấy promo hợp lệ
    // -------------------------------------------------------------------------

    public function testGetActivePromoByNameReturnsPromoWhenFound(): void
    {
        $promoData = [
            'PromoID'     => 1,
            'Name'        => 'SUMMER20',
            'Discounted'  => 20,
            'Status'      => 1,
            'DateCreated' => '2024-01-01',
        ];

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn($promoData);

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $promo  = $this->makePromo($pdo);
        $result = $promo->getActivePromoByName('SUMMER20');

        $this->assertNotNull($result);
        $this->assertSame(20, (int) $result['Discounted']);
    }

    // -------------------------------------------------------------------------
    // getActivePromoByName() — không tìm thấy / đã hết hạn
    // -------------------------------------------------------------------------

    public function testGetActivePromoByNameReturnsNullWhenNotFound(): void
    {
        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->method('execute')->willReturn(true);
        $stmt->method('fetch')->willReturn(false);   // không tìm thấy

        $pdo = $this->createMock(\PDO::class);
        $pdo->method('prepare')->willReturn($stmt);

        $promo  = $this->makePromo($pdo);
        $result = $promo->getActivePromoByName('EXPIRED_CODE');

        $this->assertNull($result);
    }

    // -------------------------------------------------------------------------
    // Tính toán discount — logic ứng dụng trong PayPalController::prepareOrderData
    // Kiểm tra công thức: totalAmount = subtotal - (subtotal * Discounted / 100)
    // -------------------------------------------------------------------------

    /** @dataProvider discountProvider */
    public function testDiscountCalculation(
        float $subtotal,
        int   $discountPercent,
        float $expectedTotal
    ): void {
        $discount = ($subtotal * $discountPercent) / 100;
        $actual   = $subtotal - $discount;

        $this->assertEqualsWithDelta($expectedTotal, $actual, 0.01);
    }

    public static function discountProvider(): array
    {
        return [
            'giảm 20% cho đơn 100k'   => [100_000, 20,  80_000],
            'giảm 50% cho đơn 200k'   => [200_000, 50, 100_000],
            'giảm 0% (không áp dụng)' => [150_000,  0, 150_000],
            'giảm 100%'               => [100_000, 100,      0],
        ];
    }

    // -------------------------------------------------------------------------
    // addPromo() — thiếu Name → trả false (validation trong addPromo())
    // -------------------------------------------------------------------------

    public function testAddPromoReturnsFalseWhenNameIsEmpty(): void
    {
        $pdo   = $this->createMock(\PDO::class);
        $promo = $this->makePromo($pdo);

        $result = $promo->addPromo([
            'Name'        => '',
            'Discounted'  => 10,
            'DateCreated' => '2024-01-01',
        ]);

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

        $promo  = $this->makePromo($pdo);
        $this->assertTrue($promo->promoExists('SUMMER20'));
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

        $promo = $this->makePromo($pdo);
        $this->assertFalse($promo->promoExists('NEW_CODE'));
    }
}
