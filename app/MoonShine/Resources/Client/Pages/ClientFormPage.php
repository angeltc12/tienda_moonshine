<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Client\Pages;

use MoonShine\Laravel\Pages\Crud\FormPage;

use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Phone;

use Illuminate\Validation\Rule;

class ClientFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [
            Box::make('Datos del Cliente', [

                ID::make()
                    ->canSee(fn () => false),

                Text::make('Nombre', 'name')
                    ->required()
                    ->placeholder('Nombre del cliente'),

                Email::make('Correo', 'email')
                    ->required()
                    ->placeholder('cliente@correo.com'),

                Phone::make('Teléfono', 'phone')
                    ->nullable()
                    ->placeholder('3221234567'),
            ]),
        ];
    }

    protected function rules($item): array
    {
        $emailUnique = Rule::unique('clients', 'email');

        // Si estás editando, ignora el registro actual
        if ($item?->id) {
            $emailUnique = $emailUnique->ignore((int) $item->id);
        }

        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailUnique],
            'phone' => ['nullable', 'string', 'max:25'],
        ];
    }
}
