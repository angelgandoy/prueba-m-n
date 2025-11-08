<?php

declare(strict_types=1);

namespace App\Product\Domain\ValueObject;

/**
 * Value Object: Price
 *
 * Representa un precio con validaciones de negocio
 */
final class Price
{
    private float $value;

    public function __construct(float $value)
    {
        $this->validate($value);
        $this->value = round($value, 2);
    }

    public function value(): float
    {
        return $this->value;
    }

    public function equals(Price $other): bool
    {
        return abs($this->value - $other->value) < 0.01;
    }

    private function validate(float $value): void
    {
        if ($value < 0) {
            throw new \InvalidArgumentException('Price cannot be negative');
        }

        if ($value > 999999.99) {
            throw new \InvalidArgumentException('Price exceeds maximum allowed value');
        }
    }

    public function __toString(): string
    {
        return number_format($this->value, 2, '.', '');
    }
}
