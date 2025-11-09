<?php

declare(strict_types=1);

namespace App\Tests\Functional\Product;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Test funcional (E2E) para el endpoint de listado de productos
 */
final class ListProductsTest extends WebTestCase
{
    public function testListProductsReturnsEmptyArrayWhenNoProducts(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/products');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/json');

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertIsArray($data['products']);
        $this->assertArrayHasKey('pagination', $data);
        // Verificar que la estructura de paginación es correcta
        $this->assertArrayHasKey('total', $data['pagination']);
        $this->assertArrayHasKey('page', $data['pagination']);
        $this->assertArrayHasKey('limit', $data['pagination']);
        $this->assertArrayHasKey('pages', $data['pagination']);
    }

    public function testListProductsWithPagination(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/products?page=1&limit=5');

        $this->assertResponseIsSuccessful();

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals(1, $data['pagination']['page']);
        $this->assertEquals(5, $data['pagination']['limit']);
    }

    public function testListProductsWithInvalidPageReturnsError(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/products?page=0');

        $this->assertResponseStatusCodeSame(400);

        $data = json_decode($client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('error', $data);
    }
}
