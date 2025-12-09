<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Category\Pages;

use MoonShine\Laravel\Pages\Crud\FormPage;

use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends FormPage<CategoryResource>
 */
class CategoryFormPage extends FormPage
{
    public function fields(): array
    {
        return [
            Box::make('Editar categoría', [

                // ID oculto correctamente para MoonShine 4.x
                ID::make()->canSee(fn () => false),

                Text::make('Nombre de categoría', 'name')
                    ->required()
                    ->hint('Este nombre aparecerá en los productos.'),
            ]),
        ];
    }
}
