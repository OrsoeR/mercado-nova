<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Venta;

class VentaPolicy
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

    public function view(User $user, Venta $venta): bool
    {
        if ($user->hasRole(
            User::ROLE_ADMINISTRADOR,
            User::ROLE_GERENTE
        )) {
            return true;
        }

        return $venta->cliente_id === $user->id
            || $venta->vendedor_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(
            User::ROLE_CLIENTE,
            User::ROLE_GERENTE,
            User::ROLE_ADMINISTRADOR
        );
    }

    public function update(User $user, Venta $venta): bool
    {
        return $user->hasRole(User::ROLE_ADMINISTRADOR);
    }

    public function delete(User $user, Venta $venta): bool
    {
        return $user->hasRole(User::ROLE_ADMINISTRADOR);
    }

    public function validar(User $user, Venta $venta): bool
    {
        return $user->hasRole(
            User::ROLE_GERENTE,
            User::ROLE_ADMINISTRADOR
        ) && $venta->estado === 'pendiente';
    }

    public function subirComprobante(User $user, Venta $venta): bool
    {
        return $user->hasRole(User::ROLE_CLIENTE)
            && $venta->cliente_id === $user->id
            && $venta->estado === 'pendiente';
    }

    public function verComprobante(User $user, Venta $venta): bool
    {
        return $user->hasRole(
            User::ROLE_ADMINISTRADOR,
            User::ROLE_GERENTE
        ) || (
            $user->hasRole(User::ROLE_CLIENTE)
            && $venta->cliente_id === $user->id
        );
    }
}
