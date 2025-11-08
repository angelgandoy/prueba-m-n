<?php

declare(strict_types=1);

namespace App\Product\Application\UseCase\CreateProduct;

/**
 * DTO: CreateProductResponse
 *
 * Respuesta del caso de uso de creación de producto
 */
final class CreateProductResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $description,
        public readonly float $priceWithoutVat,
        public readonly float $priceWithVat,
        public readonly int $vatRate,
        public readonly \DateTimeImmutable $createdAt
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price_without_vat' => $this->priceWithoutVat,
            'price_with_vat' => $this->priceWithVat,
            'vat_rate' => $this->vatRate,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
        ];
    }
}
