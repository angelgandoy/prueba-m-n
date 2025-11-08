<?php

declare(strict_types=1);

namespace App\Tests\Unit\Product\Domain\Model;

use App\Product\Domain\Model\Product;
use App\Product\Domain\ValueObject\Price;
use App\Product\Domain\ValueObject\ProductId;
use App\Product\Domain\ValueObject\ProductName;
use App\Product\Domain\ValueObject\VatRate;
use PHPUnit\Framework\TestCase;

/**
 * Test unitario para el Agregado Product
 */
final class ProductTest extends TestCase
{
    public function testCreateProduct(): void
    {
        $productId = ProductId::generate();
        $name = new ProductName('Laptop Gaming');
        $description = 'High-end gaming laptop';
        $priceWithoutVat = new Price(999.99);
        $vatRate = new VatRate(21);

        $product = new Product(
            $productId,
            $name,
            $description,
            $priceWithoutVat,
            $vatRate
        );

        $this->assertEquals($productId, $product->id());
        $this->assertEquals($name, $product->name());
        $this->assertEquals($description, $product->description());
        $this->assertEquals($priceWithoutVat, $product->priceWithoutVat());
        $this->assertEquals($vatRate, $product->vatRate());
    }

    public function testProductCalculatesPriceWithVat21Percent(): void
    {
        $product = new Product(
            ProductId::generate(),
            new ProductName('Test Product'),
            'Description',
            new Price(100.0),
            new VatRate(21)
        );

        // 100 + 21% = 121
        $this->assertEquals(121.0, $product->priceWithVat()->value());
    }

    public function testProductCalculatesPriceWithVat10Percent(): void
    {
        $product = new Product(
            ProductId::generate(),
            new ProductName('Test Product'),
            'Description',
            new Price(100.0),
            new VatRate(10)
        );

        // 100 + 10% = 110
        $this->assertEquals(110.0, $product->priceWithVat()->value());
    }

    public function testProductCalculatesPriceWithVat4Percent(): void
    {
        $product = new Product(
            ProductId::generate(),
            new ProductName('Test Product'),
            'Description',
            new Price(100.0),
            new VatRate(4)
        );

        // 100 + 4% = 104
        $this->assertEquals(104.0, $product->priceWithVat()->value());
    }

    public function testUpdateProduct(): void
    {
        $product = new Product(
            ProductId::generate(),
            new ProductName('Original Name'),
            'Original Description',
            new Price(100.0),
            new VatRate(21)
        );

        $newName = new ProductName('Updated Name');
        $newDescription = 'Updated Description';
        $newPrice = new Price(200.0);
        $newVatRate = new VatRate(10);

        $product->update($newName, $newDescription, $newPrice, $newVatRate);

        $this->assertEquals($newName, $product->name());
        $this->assertEquals($newDescription, $product->description());
        $this->assertEquals($newPrice, $product->priceWithoutVat());
        $this->assertEquals($newVatRate, $product->vatRate());
        // 200 + 10% = 220
        $this->assertEquals(220.0, $product->priceWithVat()->value());
    }
}
