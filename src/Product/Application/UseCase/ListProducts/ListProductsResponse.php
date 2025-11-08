<?php

declare(strict_types=1);

namespace App\Product\Application\UseCase\ListProducts;

/**
 * DTO: ListProductsResponse
 *
 * Respuesta del caso de uso de listado de productos con paginación
 */
final class ListProductsResponse
{
    public function __construct(
        public readonly array $products,
        public readonly int $total,
        public readonly int $page,
        public readonly int $limit
    ) {
    }

    public function toArray(): array
    {
        return [
            'products' => $this->products,
            'pagination' => [
                'total' => $this->total,
                'page' => $this->page,
                'limit' => $this->limit,
                'pages' => (int) ceil($this->total / $this->limit),
            ],
        ];
    }
}
