<?php

declare(strict_types=1);

namespace App\Product\Application\UseCase\CreateProduct;

use App\Product\Domain\Model\Product;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use App\Product\Domain\ValueObject\ProductName;
use App\Product\Domain\ValueObject\Price;
use App\Product\Domain\ValueObject\VatRate;

/**
 * Use Case: CreateProductUseCase
 *
 * Caso de uso para la creación de un producto.
 * Implementa la lógica de aplicación según los principios de Clean Architecture.
 */
final class CreateProductUseCase
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    /**
     * Ejecuta el caso de uso de crear un producto
     *
     * @throws \InvalidArgumentException Si los datos del producto no son válidos
     */
    public function execute(CreateProductCommand $command): CreateProductResponse
    {
        // Crear value objects con validaciones
        $productId = ProductId::generate();
        $name = new ProductName($command->name);
        $priceWithoutVat = new Price($command->priceWithoutVat);
        $vatRate = new VatRate($command->vatRate);

        // Crear el agregado Product
        $product = new Product(
            $productId,
            $name,
            $command->description,
            $priceWithoutVat,
            $vatRate
        );

        // Persistir el producto
        $this->productRepository->save($product);

        // Retornar respuesta
        return new CreateProductResponse(
            $product->id()->value(),
            $product->name()->value(),
            $product->description(),
            $product->priceWithoutVat()->value(),
            $product->priceWithVat()->value(),
            $product->vatRate()->value(),
            $product->createdAt()
        );
    }
}
