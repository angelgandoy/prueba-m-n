<?php

declare(strict_types=1);

namespace App\Product\Application\UseCase\ListProducts;

use App\Product\Domain\Repository\ProductRepositoryInterface;

/**
 * Use Case: ListProductsUseCase
 *
 * Caso de uso para listar productos con filtros y paginación.
 */
final class ListProductsUseCase
{
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {
    }

    /**
     * Ejecuta el caso de uso de listar productos
     */
    public function execute(ListProductsQuery $query): ListProductsResponse
    {
        $result = $this->productRepository->findAll(
            $query->nameFilter,
            $query->page,
            $query->limit
        );

        $products = array_map(
            fn($product) => [
                'id' => $product->id()->value(),
                'name' => $product->name()->value(),
                'description' => $product->description(),
                'price_without_vat' => $product->priceWithoutVat()->value(),
                'price_with_vat' => $product->priceWithVat()->value(),
                'vat_rate' => $product->vatRate()->value(),
                'created_at' => $product->createdAt()->format('Y-m-d H:i:s'),
            ],
            $result['items']
        );

        return new ListProductsResponse(
            $products,
            $result['total'],
            $result['page'],
            $result['limit']
        );
    }
}
