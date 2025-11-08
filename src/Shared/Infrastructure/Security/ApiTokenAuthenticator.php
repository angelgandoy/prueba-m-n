<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

/**
 * Authenticator: ApiTokenAuthenticator
 *
 * Autenticador personalizado que valida tokens Bearer en la cabecera Authorization.
 * Valida que el token coincida con ADMIN_TOKEN para conceder rol ROLE_ADMIN.
 */
final class ApiTokenAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private string $adminToken
    ) {
    }

    public function supports(Request $request): ?bool
    {
        return $request->headers->has('Authorization');
    }

    public function authenticate(Request $request): Passport
    {
        $authHeader = $request->headers->get('Authorization');

        if ($authHeader === null) {
            throw new AuthenticationException('No Authorization header found');
        }

        // Extraer el token del formato "Bearer {token}"
        if (!preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            throw new AuthenticationException('Invalid Authorization header format');
        }

        $token = $matches[1];

        if ($token !== $this->adminToken) {
            throw new AuthenticationException('Invalid token');
        }

        return new SelfValidatingPassport(
            new UserBadge('admin', function () {
                return new ApiUser('admin', ['ROLE_ADMIN']);
            })
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // No hacer nada, dejar que la petición continúe
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new JsonResponse(
            ['error' => 'Authentication failed: ' . $exception->getMessage()],
            Response::HTTP_UNAUTHORIZED
        );
    }
}
