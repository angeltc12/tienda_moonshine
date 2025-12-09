<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Category\Pages;

use MoonShine\Laravel\Pages\Crud\DetailPage;
use App\MoonShine\Resources\Category\CategoryResource;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Components\Layout\Box;

/**
 * @extends DetailPage<CategoryResource>
 */
class CategoryDetailPage extends DetailPage
{
    
    public function fields(): array
    {
        return [
            ID::make(),
            Text::make('Nombre', 'name'),
        ];
    }

    
    public function mainLayer(): array
    {
        $category = $this->getResource()->getItem();
        $products = $category?->products ?? collect();

        return [
            ...parent::mainLayer(),

            Box::make('Productos en esta categoría', [
                TableBuilder::make()
                    ->items($products)
                    ->fields([
                        ID::make(),
                        Text::make('Producto', 'name'),
                    ]),
            ]),
        ];
    }
}
