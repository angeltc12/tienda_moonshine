<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Category\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use App\MoonShine\Resources\Category\CategoryResource;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

class CategoryIndexPage extends IndexPage
{
    protected string $title = 'Categories';

    /**
     * Campos visibles en el listado
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Nombre', 'name')->sortable()->badge('green'),
        ];
    }
}
