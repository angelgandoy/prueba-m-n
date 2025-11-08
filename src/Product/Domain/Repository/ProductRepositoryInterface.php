<?php

declare(strict_types=1);

namespace App\Product\Domain\Repository;

use App\Product\Domain\Model\Product;
use App\Product\Domain\ValueObject\ProductId;

/**
 * Repository Interface: ProductRepositoryInterface
 *
 * Define el contrato para la persistencia de productos.
 * Parte del patrón Repository de DDD.
 */
interface ProductRepositoryInterface
{
    /**
     * Guarda un producto (create o update)
     */
    public function save(Product $product): void;

    /**
     * Encuentra un producto por su ID
     */
    public function findById(ProductId $id): ?Product;

    /**
     * Lista todos los productos con filtros opcionales y paginación
     *
     * @param string|null $nameFilter Filtro por nombre
     * @param int $page Número de página (comenzando en 1)
     * @param int $limit Límite de resultados por página
     * @return array{items: Product[], total: int, page: int, limit: int}
     */
    public function findAll(?string $nameFilter = null, int $page = 1, int $limit = 10): array;

    /**
     * Elimina un producto
     */
    public function delete(Product $product): void;
}
