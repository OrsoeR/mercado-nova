<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\User;

class ProductoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(
            User::ROLE_CLIENTE,
            User::ROLE_EMPLEADO,
            User::ROLE_GERENTE,
            User::ROLE_ADMINISTRADOR
        );
    }

    public function view(User $user, Producto $producto): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(
            User::ROLE_EMPLEADO,
            User::ROLE_GERENTE,
            User::ROLE_ADMINISTRADOR
        );
    }

    public function update(User $user, Producto $producto): bool
    {
        return $user->isAdministrador()
            || (
                ($user->hasRole(User::ROLE_EMPLEADO)
                    || $user->isGerente())
                && $producto->usuario_id === $user->id
            );
    }

    public function delete(User $user, Producto $producto): bool
    {
        return $user->isAdministrador()
            || (
                ($user->hasRole(User::ROLE_EMPLEADO)
                    || $user->isGerente())
                && $producto->usuario_id === $user->id
            );
    }
}
