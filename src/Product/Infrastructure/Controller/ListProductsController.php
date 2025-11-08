<?php

declare(strict_types=1);

namespace App\Product\Infrastructure\Controller;

use App\Product\Application\UseCase\ListProducts\ListProductsQuery;
use App\Product\Application\UseCase\ListProducts\ListProductsUseCase;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Controller: ListProductsController
 *
 * Controlador REST para listar productos con filtros y paginación.
 * Este endpoint es público y no requiere autenticación.
 */
#[Route('/api/products', name: 'api_products_list', methods: ['GET'])]
final class ListProductsController extends AbstractController
{
    public function __construct(
        private ListProductsUseCase $listProductsUseCase
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        try {
            // Obtener parámetros de query
            $nameFilter = $request->query->get('name');
            $page = (int) $request->query->get('page', 1);
            $limit = (int) $request->query->get('limit', 10);

            // Validar parámetros
            if ($page < 1) {
                return new JsonResponse(
                    ['error' => 'Page must be greater than 0'],
                    Response::HTTP_BAD_REQUEST
                );
            }

            if ($limit < 1 || $limit > 100) {
                return new JsonResponse(
                    ['error' => 'Limit must be between 1 and 100'],
                    Response::HTTP_BAD_REQUEST
                );
            }

            // Ejecutar caso de uso
            $query = new ListProductsQuery(
                $nameFilter,
                $page,
                $limit
            );

            $response = $this->listProductsUseCase->execute($query);

            return new JsonResponse(
                $response->toArray(),
                Response::HTTP_OK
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
}
