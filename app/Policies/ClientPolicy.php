<?php

namespace App\Policies;

use App\Models\Client;

class ClientPolicy
{
    public function viewAny($user): bool
    {
        return in_array($user->role, ['admin', 'coordinador', 'vendedor']);
    }

    public function view($user, Client $client): bool
    {
        return $this->viewAny($user);
    }

    public function create($user): bool
    {
        return in_array($user->role, ['admin', 'coordinador']);
    }

    public function update($user, Client $client): bool
    {
        return in_array($user->role, ['admin', 'coordinador']);
    }

    public function delete($user, Client $client): bool
    {
        return $user->role === 'admin';
    }

    public function restore($user, Client $client): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete($user, Client $client): bool
    {
        return $user->role === 'admin';
    }
}
