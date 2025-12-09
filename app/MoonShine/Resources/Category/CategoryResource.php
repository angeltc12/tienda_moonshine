<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Category;

use App\Models\Category;
use App\Models\Product;

use MoonShine\Laravel\Resources\ModelResource;

use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Metrics\ValueMetric;

// IMPORTAMOS LAS PAGES
use App\MoonShine\Resources\Category\Pages\CategoryIndexPage;
use App\MoonShine\Resources\Category\Pages\CategoryFormPage;
use App\MoonShine\Resources\Category\Pages\CategoryDetailPage;

/**
 * @extends ModelResource<Category, CategoryIndexPage, CategoryFormPage, CategoryDetailPage>
 */
class CategoryResource extends ModelResource
{
    protected string $model = Category::class;

    protected string $title = 'Categories';

    // ---------------------------------------------------------
    // MÉTRICAS
    // ---------------------------------------------------------
    public function metrics(): array
    {
        return [
            ValueMetric::make('Total categorías')
                ->value(Category::count())
                ->icon('heroicons.chart-bar')
                ->success(),
        ];
    }

    // ---------------------------------------------------------
    // FILTROS
    // ---------------------------------------------------------
    public function filters(): array
    {
        return [
            Text::make('Buscar por nombre', 'name'),
        ];
    }

    // ---------------------------------------------------------
    // CAMPOS BASE PARA FORM Y DETALLE
    // ---------------------------------------------------------
    public function fields(): array
    {
        $category = $this->getItem();
        $products = $category?->products ?? collect();

        return [

            // BLOQUE PRINCIPAL DE DATOS DE LA CATEGORÍA
            Box::make('Información de la categoría', [
                ID::make()->sortable(),

                Text::make('Nombre de categoría', 'name')
                    ->required()
                    ->hint('Ejemplo: Bebidas, Panadería, Aseo'),
            ]),

            // TABLA DE PRODUCTOS (SOLO SE VE CUANDO HAY ITEM CARGADO)
            Box::make('Productos en esta categoría', [
                TableBuilder::make()
                    ->items($products)
                    ->fields([
                        ID::make(),
                        Text::make('Producto', 'name'),
                        Number::make('Precio', 'price'),
                    ])
                    ->whenEmpty('No hay productos en esta categoría'),
            ])->canSee(fn () => $category !== null),
        ];
    }

    // ---------------------------------------------------------
    // REGISTRO DE PAGES
    // ---------------------------------------------------------
    public function pages(): array
    {
        return [
            CategoryIndexPage::class,
            CategoryFormPage::class,
            CategoryDetailPage::class,
        ];
    }
}
