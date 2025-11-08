<?php

declare(strict_types=1);

namespace App\Product\Domain\ValueObject;

/**
 * Value Object: VatRate
 *
 * Representa las tasas de IVA permitidas en España: 4%, 10%, 21%
 */
final class VatRate
{
    private const ALLOWED_RATES = [4, 10, 21];

    private int $value;

    public function __construct(int $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    public function value(): int
    {
        return $this->value;
    }

    public function equals(VatRate $other): bool
    {
        return $this->value === $other->value;
    }

    private function validate(int $value): void
    {
        if (!in_array($value, self::ALLOWED_RATES, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    'Invalid VAT rate. Allowed rates are: %s',
                    implode(', ', self::ALLOWED_RATES)
                )
            );
        }
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
