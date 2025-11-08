<?php

declare(strict_types=1);

namespace App\Product\Application\UseCase\CreateProduct;

/**
 * DTO: CreateProductCommand
 *
 * Comando que encapsula los datos necesarios para crear un producto
 */
final class CreateProductCommand
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly float $priceWithoutVat,
        public readonly int $vatRate
    ) {
    }
}
