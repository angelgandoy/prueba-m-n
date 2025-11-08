<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Security;

use Symfony\Component\Security\Core\User\UserInterface;

/**
 * User: ApiUser
 *
 * Implementación simple de UserInterface para la autenticación basada en token.
 */
final class ApiUser implements UserInterface
{
    public function __construct(
        private string $identifier,
        private array $roles = []
    ) {
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function eraseCredentials(): void
    {
        // No hay credenciales que borrar
    }

    public function getUserIdentifier(): string
    {
        return $this->identifier;
    }
}
