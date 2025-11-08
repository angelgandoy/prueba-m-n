<?php

declare(strict_types=1);

namespace App\Product\Domain\Model;

use App\Product\Domain\ValueObject\ProductId;
use App\Product\Domain\ValueObject\ProductName;
use App\Product\Domain\ValueObject\Price;
use App\Product\Domain\ValueObject\VatRate;

/**
 * Product Aggregate Root
 *
 * Representa un producto en el sistema de e-commerce.
 * Incluye lógica de negocio para el cálculo del precio con IVA.
 */
class Product
{
    private ProductId $id;
    private ProductName $name;
    private string $description;
    private Price $priceWithoutVat;
    private Price $priceWithVat;
    private VatRate $vatRate;
    private \DateTimeImmutable $createdAt;

    public function __construct(
        ProductId $id,
        ProductName $name,
        string $description,
        Price $priceWithoutVat,
        VatRate $vatRate
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->priceWithoutVat = $priceWithoutVat;
        $this->vatRate = $vatRate;
        $this->priceWithVat = $this->calculatePriceWithVat();
        $this->createdAt = new \DateTimeImmutable();
    }

    /**
     * Calcula el precio con IVA basado en el precio sin IVA y la tasa de IVA
     */
    private function calculatePriceWithVat(): Price
    {
        $priceWithoutVat = $this->priceWithoutVat->value();
        $vatRateValue = $this->vatRate->value();
        $priceWithVat = $priceWithoutVat * (1 + $vatRateValue / 100);

        return new Price($priceWithVat);
    }

    public function id(): ProductId
    {
        return $this->id;
    }

    public function name(): ProductName
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function priceWithoutVat(): Price
    {
        return $this->priceWithoutVat;
    }

    public function priceWithVat(): Price
    {
        return $this->priceWithVat;
    }

    public function vatRate(): VatRate
    {
        return $this->vatRate;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * Actualiza el producto
     */
    public function update(
        ProductName $name,
        string $description,
        Price $priceWithoutVat,
        VatRate $vatRate
    ): void {
        $this->name = $name;
        $this->description = $description;
        $this->priceWithoutVat = $priceWithoutVat;
        $this->vatRate = $vatRate;
        $this->priceWithVat = $this->calculatePriceWithVat();
    }
}
