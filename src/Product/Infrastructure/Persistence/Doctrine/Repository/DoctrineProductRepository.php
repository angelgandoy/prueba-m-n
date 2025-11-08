<?php

declare(strict_types=1);

namespace App\Product\Infrastructure\Persistence\Doctrine\Repository;

use App\Product\Domain\Model\Product;
use App\Product\Domain\Repository\ProductRepositoryInterface;
use App\Product\Domain\ValueObject\ProductId;
use App\Product\Domain\ValueObject\ProductName;
use App\Product\Domain\ValueObject\Price;
use App\Product\Domain\ValueObject\VatRate;
use App\Product\Infrastructure\Persistence\Doctrine\Entity\ProductEntity;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\Paginator;

/**
 * Repository: DoctrineProductRepository
 *
 * Implementación del repositorio de productos usando Doctrine ORM.
 * Actúa como adaptador entre el dominio y la infraestructura de persistencia.
 */
final class DoctrineProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function save(Product $product): void
    {
        $entity = $this->entityManager->getRepository(ProductEntity::class)->find(
            $product->id()->value()
        );

        if ($entity === null) {
            // Create new entity
            $entity = new ProductEntity(
                $product->id()->value(),
                $product->name()->value(),
                $product->description(),
                $product->priceWithoutVat()->value(),
                $product->priceWithVat()->value(),
                $product->vatRate()->value(),
                $product->createdAt()
            );
            $this->entityManager->persist($entity);
        } else {
            // Update existing entity
            $entity->update(
                $product->name()->value(),
                $product->description(),
                $product->priceWithoutVat()->value(),
                $product->priceWithVat()->value(),
                $product->vatRate()->value()
            );
        }

        $this->entityManager->flush();
    }

    public function findById(ProductId $id): ?Product
    {
        $entity = $this->entityManager->getRepository(ProductEntity::class)->find($id->value());

        return $entity ? $this->toDomain($entity) : null;
    }

    public function findAll(?string $nameFilter = null, int $page = 1, int $limit = 10): array
    {
        $queryBuilder = $this->entityManager->createQueryBuilder();
        $queryBuilder
            ->select('p')
            ->from(ProductEntity::class, 'p')
            ->orderBy('p.createdAt', 'DESC');

        if ($nameFilter !== null && $nameFilter !== '') {
            $queryBuilder
                ->andWhere('p.name LIKE :name')
                ->setParameter('name', '%' . $nameFilter . '%');
        }

        $queryBuilder
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        $paginator = new Paginator($queryBuilder->getQuery());
        $total = count($paginator);

        $items = array_map(
            fn(ProductEntity $entity) => $this->toDomain($entity),
            iterator_to_array($paginator)
        );

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
        ];
    }

    public function delete(Product $product): void
    {
        $entity = $this->entityManager->getRepository(ProductEntity::class)->find(
            $product->id()->value()
        );

        if ($entity !== null) {
            $this->entityManager->remove($entity);
            $this->entityManager->flush();
        }
    }

    /**
     * Convierte una entidad de Doctrine en un modelo de dominio
     */
    private function toDomain(ProductEntity $entity): Product
    {
        $product = new Product(
            ProductId::fromString($entity->getId()),
            new ProductName($entity->getName()),
            $entity->getDescription(),
            new Price($entity->getPriceWithoutVat()),
            new VatRate($entity->getVatRate())
        );

        // Usamos reflexión para establecer el createdAt ya que es inmutable
        $reflection = new \ReflectionClass($product);
        $property = $reflection->getProperty('createdAt');
        $property->setAccessible(true);
        $property->setValue($product, $entity->getCreatedAt());

        return $product;
    }
}
