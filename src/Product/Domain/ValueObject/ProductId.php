<?php

declare(strict_types=1);

namespace App\Product\Domain\ValueObject;

use Symfony\Component\Uid\Uuid;

/**
 * Value Object: ProductId
 *
 * Representa el identificador único de un producto
 */
final class ProductId
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    public static function generate(): self
    {
        return new self(Uuid::v4()->toRfc4122());
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(ProductId $other): bool
    {
        return $this->value === $other->value;
    }

    private function validate(string $value): void
    {
        if (!Uuid::isValid($value)) {
            throw new \InvalidArgumentException(
                sprintf('Invalid UUID format for ProductId: %s', $value)
            );
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
