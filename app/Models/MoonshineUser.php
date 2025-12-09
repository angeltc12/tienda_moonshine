<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use MoonShine\Laravel\Models\MoonshineUser as BaseMoonshineUser;
use Illuminate\Database\Eloquent\Casts\Attribute;

class MoonshineUser extends BaseMoonshineUser
{
    use Notifiable;

    /**
     * Campos rellenables del usuario de MoonShine.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Campo que añadimos con migración
    ];

    /**
     * Campos que deben ser ocultos.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts para atributos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Mutador para password: siempre se encripta si no lo está.
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn ($value) =>
                \Illuminate\Support\Facades\Hash::needsRehash($value)
                    ? bcrypt($value)
                    : $value
        );
    }

    /**
     * Helpers de roles (user->isAdmin(), etc.)
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCoordinador(): bool
    {
        return $this->role === 'coordinador';
    }

    public function isVendedor(): bool
    {
        return $this->role === 'vendedor';
    }
}
