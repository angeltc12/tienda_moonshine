<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Product;

use App\Models\Product;
use App\Models\Category;

use MoonShine\Laravel\Resources\ModelResource;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Textarea;
use MoonShine\UI\Fields\BelongsTo;

use MoonShine\UI\Metrics\ValueMetric;

// Pages
use App\MoonShine\Resources\Product\Pages\ProductIndexPage;
use App\MoonShine\Resources\Product\Pages\ProductFormPage;
use App\MoonShine\Resources\Product\Pages\ProductDetailPage;

class ProductResource extends ModelResource
{
    protected string $model = Product::class;

    protected string $title = 'Products';

    public function metrics(): array
    {
        return [
            ValueMetric::make('Total productos')
                ->value(Product::count())
                ->icon('heroicons.cube')
                ->success(),
        ];
    }

    public function filters(): array
    {
        return [
            Text::make('Buscar nombre', 'name'),
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),

            // Forma correcta y 100% compatible con tu versión
            BelongsTo::make('Categoría', 'category')
                ->relation('category', 'name')
                ->required(),

            Text::make('Nombre', 'name')->required(),

            Textarea::make('Descripción', 'description'),

            Number::make('Precio', 'price')->required(),

            Number::make('Stock', 'stock')
                ->min(0)
                ->required(),
        ];
    }

    public function pages(): array
    {
        return [
            ProductIndexPage::class,
            ProductFormPage::class,
            ProductDetailPage::class,
        ];
    }
}
