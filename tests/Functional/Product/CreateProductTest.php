<?php

declare(strict_types=1);

namespace App\Tests\Functional\Product;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Test funcional (E2E) para el endpoint de creación de productos
 */
final class CreateProductTest extends WebTestCase
{
    public function testCreateProductWithoutAuthenticationReturnsUnauthorized(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'name' => 'Test Product',
                'description' => 'Test Description',
                'price_without_vat' => 99.99,
                'vat_rate' => 21
            ])
        );

        $this->assertResponseStatusCodeSame(401);
    }

    public function testCreateProductWithValidDataReturnsCreated(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_AUTHORIZATION' => 'Bearer admintoken'
            ],
            json_encode([
                'name' => 'Test Product',
                'description' => 'Test Description',
                'price_without_vat' => 99.99,
                'vat_rate' => 21
            ])
        );

        $this->assertResponseStatusCodeSame(201);
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('id', $data);
        $this->assertEquals('Test Product', $data['name']);
        $this->assertEquals(99.99, $data['price_without_vat']);
        $this->assertEquals(120.99, $data['price_with_vat']);
        $this->assertEquals(21, $data['vat_rate']);
    }

    public function testCreateProductWithInvalidVatRateReturnsBadRequest(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_AUTHORIZATION' => 'Bearer admintoken'
            ],
            json_encode([
                'name' => 'Test Product',
                'description' => 'Test Description',
                'price_without_vat' => 99.99,
                'vat_rate' => 15
            ])
        );

        $this->assertResponseStatusCodeSame(400);
    }

    public function testCreateProductWithMissingFieldsReturnsBadRequest(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_AUTHORIZATION' => 'Bearer admintoken'
            ],
            json_encode([
                'name' => 'Test Product'
            ])
        );

        $this->assertResponseStatusCodeSame(400);

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('errors', $data);
    }
}
