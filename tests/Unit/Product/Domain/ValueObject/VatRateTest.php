<?php

declare(strict_types=1);

namespace App\Tests\Unit\Product\Domain\ValueObject;

use App\Product\Domain\ValueObject\VatRate;
use PHPUnit\Framework\TestCase;

/**
 * Test unitario para el Value Object VatRate
 */
final class VatRateTest extends TestCase
{
    public function testCreateValidVatRate4(): void
    {
        $vatRate = new VatRate(4);

        $this->assertEquals(4, $vatRate->value());
    }

    public function testCreateValidVatRate10(): void
    {
        $vatRate = new VatRate(10);

        $this->assertEquals(10, $vatRate->value());
    }

    public function testCreateValidVatRate21(): void
    {
        $vatRate = new VatRate(21);

        $this->assertEquals(21, $vatRate->value());
    }

    public function testInvalidVatRateThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid VAT rate');

        new VatRate(15);
    }

    public function testVatRateEquality(): void
    {
        $vatRate1 = new VatRate(21);
        $vatRate2 = new VatRate(21);
        $vatRate3 = new VatRate(10);

        $this->assertTrue($vatRate1->equals($vatRate2));
        $this->assertFalse($vatRate1->equals($vatRate3));
    }

    public function testVatRateToString(): void
    {
        $vatRate = new VatRate(21);

        $this->assertEquals('21', (string) $vatRate);
    }
}
