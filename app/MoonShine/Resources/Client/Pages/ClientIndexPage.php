<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Client\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Phone;
use MoonShine\UI\Fields\Date;

/**
 * Index de Clientes con filtros funcionales
 */
class ClientIndexPage extends IndexPage
{
    protected bool $isLazy = true;

    /**
     * Columnas del listado
     */
    protected function fields(): iterable
    {
        return [
            ID::make('ID', 'id')->sortable(),

            Text::make('Nombre', 'name')
                ->sortable(),

            Email::make('Correo', 'email')
                ->sortable(),

            Phone::make('Teléfono', 'phone'),
        ];
    }

    /**
     * Filtros del listado
     * Esto activa el botón "Filters" con lógica real.
     */
    protected function filters(): iterable
    {
        return [

            Text::make('Nombre', 'name')
                ->onApply(function ($query, $value) {
                    $value = trim((string) $value);

                    if ($value === '') {
                        return $query;
                    }

                    return $query->where('name', 'like', "%{$value}%");
                }),

            Text::make('Correo', 'email')
                ->onApply(function ($query, $value) {
                    $value = trim((string) $value);

                    if ($value === '') {
                        return $query;
                    }

                    return $query->where('email', 'like', "%{$value}%");
                }),

            Text::make('Teléfono', 'phone')
                ->onApply(function ($query, $value) {
                    $value = trim((string) $value);

                    if ($value === '') {
                        return $query;
                    }

                    return $query->where('phone', 'like', "%{$value}%");
                }),

            /**
             * Filtro por fecha de registro (si tienes created_at)
             */
            Date::make('Registrado (fecha)', 'created_at'),
        ];
    }
}
