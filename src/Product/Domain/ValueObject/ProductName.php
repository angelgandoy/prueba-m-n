<?php

declare(strict_types=1);

namespace App\Product\Domain\ValueObject;

/**
 * Value Object: ProductName
 *
 * Representa el nombre de un producto con sus reglas de validación
 */
final class ProductName
{
    private const MIN_LENGTH = 3;
    private const MAX_LENGTH = 255;

    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(ProductName $other): bool
    {
        return $this->value === $other->value;
    }

    private function validate(string $value): void
    {
        $trimmedValue = trim($value);

        if (empty($trimmedValue)) {
            throw new \InvalidArgumentException('Product name cannot be empty');
        }

        if (strlen($trimmedValue) < self::MIN_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('Product name must be at least %d characters long', self::MIN_LENGTH)
            );
        }

        if (strlen($trimmedValue) > self::MAX_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('Product name cannot exceed %d characters', self::MAX_LENGTH)
            );
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
