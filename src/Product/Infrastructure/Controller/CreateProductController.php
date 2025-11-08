<?php

declare(strict_types=1);

namespace App\Product\Infrastructure\Controller;

use App\Product\Application\UseCase\CreateProduct\CreateProductCommand;
use App\Product\Application\UseCase\CreateProduct\CreateProductUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Controller: CreateProductController
 *
 * Controlador REST para la creación de productos.
 * Requiere autenticación mediante token Bearer.
 */
#[Route('/api/products', name: 'api_products_create', methods: ['POST'])]
final class CreateProductController extends AbstractController
{
    public function __construct(
        private CreateProductUseCase $createProductUseCase
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if ($data === null) {
                return new JsonResponse(
                    ['error' => 'Invalid JSON'],
                    Response::HTTP_BAD_REQUEST
                );
            }

            // Validar datos requeridos
            $errors = $this->validateRequest($data);
            if (!empty($errors)) {
                return new JsonResponse(
                    ['errors' => $errors],
                    Response::HTTP_BAD_REQUEST
                );
            }

            // Ejecutar caso de uso
            $command = new CreateProductCommand(
                $data['name'],
                $data['description'] ?? '',
                (float) $data['price_without_vat'],
                (int) $data['vat_rate']
            );

            $response = $this->createProductUseCase->execute($command);

            return new JsonResponse(
                $response->toArray(),
                Response::HTTP_CREATED
            );
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(
                ['error' => $e->getMessage()],
                Response::HTTP_BAD_REQUEST
            );
        } catch (\Exception $e) {
            return new JsonResponse(
                ['error' => 'Internal server error'],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    private function validateRequest(array $data): array
    {
        $errors = [];

        if (!isset($data['name'])) {
            $errors['name'] = 'Name is required';
        }

        if (!isset($data['price_without_vat'])) {
            $errors['price_without_vat'] = 'Price without VAT is required';
        } elseif (!is_numeric($data['price_without_vat'])) {
            $errors['price_without_vat'] = 'Price without VAT must be a number';
        }

        if (!isset($data['vat_rate'])) {
            $errors['vat_rate'] = 'VAT rate is required';
        } elseif (!in_array((int)$data['vat_rate'], [4, 10, 21], true)) {
            $errors['vat_rate'] = 'VAT rate must be 4, 10, or 21';
        }

        return $errors;
    }
}
