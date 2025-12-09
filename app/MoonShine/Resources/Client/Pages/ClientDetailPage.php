<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Client\Pages;

use MoonShine\Laravel\Pages\Crud\DetailPage;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Phone;

class ClientDetailPage extends DetailPage
{
    /**
     * Mantener estable en tu versión
     */
    protected function topLayer(): array
    {
        return [];
    }

    /**
     * En DetailPage, solo Fields
     */
    protected function fields(): iterable
    {
        return [
            ID::make('ID', 'id'),

            Text::make('Nombre', 'name'),

            Email::make('Correo', 'email'),

            Phone::make('Teléfono', 'phone'),
        ];
    }
}
