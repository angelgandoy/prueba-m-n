<?php

declare(strict_types=1);

namespace App\Product\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Entity: ProductEntity
 *
 * Entidad de Doctrine para la persistencia del producto.
 * Esta clase pertenece a la capa de infraestructura y se encarga de mapear
 * el modelo de dominio a la base de datos.
 */
#[ORM\Entity]
#[ORM\Table(name: 'products')]
class ProductEntity
{
    #[ORM\Id]
    #[ORM\Column(type: 'string', length: 36)]
    private string $id;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $priceWithoutVat;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $priceWithVat;

    #[ORM\Column(type: 'integer')]
    private int $vatRate;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        string $id,
        string $name,
        string $description,
        float $priceWithoutVat,
        float $priceWithVat,
        int $vatRate,
        \DateTimeImmutable $createdAt
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->priceWithoutVat = (string) $priceWithoutVat;
        $this->priceWithVat = (string) $priceWithVat;
        $this->vatRate = $vatRate;
        $this->createdAt = $createdAt;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriceWithoutVat(): float
    {
        return (float) $this->priceWithoutVat;
    }

    public function getPriceWithVat(): float
    {
        return (float) $this->priceWithVat;
    }

    public function getVatRate(): int
    {
        return $this->vatRate;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function update(
        string $name,
        string $description,
        float $priceWithoutVat,
        float $priceWithVat,
        int $vatRate
    ): void {
        $this->name = $name;
        $this->description = $description;
        $this->priceWithoutVat = (string) $priceWithoutVat;
        $this->priceWithVat = (string) $priceWithVat;
        $this->vatRate = $vatRate;
    }
}
