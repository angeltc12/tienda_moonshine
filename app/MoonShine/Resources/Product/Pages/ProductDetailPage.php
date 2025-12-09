<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product\Pages;

use MoonShine\Laravel\Pages\Crud\DetailPage;

use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\UI\Components\Table\TableBuilder;

use MoonShine\Contracts\UI\FieldContract;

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
 * @extends DetailPage<ProductResource>
 */
class ProductDetailPage extends DetailPage
{
    /**
     * 
     *
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [

            ID::make(),

           
            Select::make('Categoría', 'category_id')
                ->options(Category::pluck('name', 'id')->toArray())
                ->disabled(),

            Text::make('Nombre', 'name'),

            Textarea::make('Descripción', 'description'),

            Number::make('Precio', 'price'),

            Number::make('Stock', 'stock'),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function modifyDetailComponent(ComponentContract $component): ComponentContract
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
