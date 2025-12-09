<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product\Pages;

use MoonShine\Laravel\Pages\Crud\FormPage;

use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;

use MoonShine\UI\Components\Layout\Box;

// CAMPOS CORRECTOS PARA TU VERSIÓN
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\Select;

use MoonShine\Support\ListOf;
use Throwable;

use App\Models\Category;
use App\MoonShine\Resources\Product\ProductResource;

/**
 * @extends FormPage<ProductResource>
 */
class ProductFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make('Información del producto', [

                // ID oculto
                ID::make()->canSee(fn () => false),

               
                Select::make('Categoría', 'category_id')
                    ->options(Category::pluck('name', 'id')->toArray())
                    ->required(),

                Text::make('Nombre', 'name')
                    ->required(),

                Textarea::make('Descripción', 'description'),

                Number::make('Precio', 'price')
                    ->required(),

                Number::make('Stock', 'stock')
                    ->required()
                    ->min(0),
            ]),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function formButtons(): ListOf
    {
        return parent::formButtons();
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [];
    }

    protected function modifyFormComponent(FormBuilderContract $component): FormBuilderContract
    {
        return $component;
    }

    protected function topLayer(): array
    {
        return [...parent::topLayer()];
    }

    protected function mainLayer(): array
    {
        return [...parent::mainLayer()];
    }

    protected function bottomLayer(): array
    {
        return [...parent::bottomLayer()];
    }
}
