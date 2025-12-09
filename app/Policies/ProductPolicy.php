<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Roles con permisos base
     */
    private array $admins = ['admin'];
    private array $managers = ['admin', 'coordinador'];
    private array $viewers = ['admin', 'coordinador', 'vendedor'];

    /**
     * Verifica si el usuario tiene uno de estos roles
     */
    private function hasRole(User $user, array $roles): bool
    {
        return in_array($user->role, $roles);
    }

    /**
     * Puede ver listado
     */
    public function viewAny(User $user): bool
    {
        return $this->hasRole($user, $this->viewers);
    }

    /**
     * Puede ver detalle
     */
    public function view(User $user, Product $product): bool
    {
        return $this->hasRole($user, $this->viewers);
    }

    /**
     * Puede crear productos
     */
    public function create(User $user): bool
    {
        return $this->hasRole($user, $this->managers);
    }

    /**
     * Puede editar productos
     */
    public function update(User $user, Product $product): bool
    {
        return $this->hasRole($user, $this->managers);
    }

    /**
     * Puede eliminar productos
     */
    public function delete(User $user, Product $product): bool
    {
        return $this->hasRole($user, $this->admins);
    }

    /**
     * Puede restaurar productos eliminados
     */
    public function restore(User $user, Product $product): bool
    {
        return $this->hasRole($user, $this->admins);
    }

    /**
     * Puede eliminar permanentemente
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return $this->hasRole($user, $this->admins);
    }
}
