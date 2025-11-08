<?php

declare(strict_types=1);

namespace App\Tests\Unit\Product\Domain\ValueObject;

use App\Product\Domain\ValueObject\Price;
use PHPUnit\Framework\TestCase;

/**
 * Test unitario para el Value Object Price
 */
final class PriceTest extends TestCase
{
    public function testCreateValidPrice(): void
    {
        $price = new Price(99.99);

        $this->assertEquals(99.99, $price->value());
    }

    public function testPriceIsRoundedToTwoDecimals(): void
    {
        $price = new Price(99.999);

        $this->assertEquals(100.0, $price->value());
    }

    public function testNegativePriceThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Price cannot be negative');

        new Price(-10.0);
    }

    public function testPriceExceedsMaximumThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Price exceeds maximum allowed value');

        new Price(1000000.0);
    }

    public function testZeroPriceIsValid(): void
    {
        $price = new Price(0.0);

        $this->assertEquals(0.0, $price->value());
    }

    public function testPriceEquality(): void
    {
        $price1 = new Price(99.99);
        $price2 = new Price(99.99);
        $price3 = new Price(100.0);

        $this->assertTrue($price1->equals($price2));
        $this->assertFalse($price1->equals($price3));
    }

    public function testPriceToString(): void
    {
        $price = new Price(99.99);

        $this->assertEquals('99.99', (string) $price);
    }
}
