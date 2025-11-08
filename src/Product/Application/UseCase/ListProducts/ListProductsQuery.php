<?php

declare(strict_types=1);

namespace App\Product\Application\UseCase\ListProducts;

/**
 * DTO: ListProductsQuery
 *
 * Query que encapsula los parámetros de búsqueda y paginación
 */
final class ListProductsQuery
{
    public function __construct(
        public readonly ?string $nameFilter = null,
        public readonly int $page = 1,
        public readonly int $limit = 10
    ) {
        if ($this->page < 1) {
            throw new \InvalidArgumentException('Page must be greater than 0');
        }

        if ($this->limit < 1 || $this->limit > 100) {
            throw new \InvalidArgumentException('Limit must be between 1 and 100');
        }
    }
}
