<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use MoonShine\Laravel\Pages\Crud\DetailPage;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Date;

use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Fields\Relationships\BelongsToMany;

class OrderDetailPage extends DetailPage
{
    /**
     * Sin botones por ahora.
     */
    protected function topLayer(): array
    {
        return [];
    }

    /**
     * En tu versión, devolver solo Fields.
     */
    protected function fields(): iterable
    {
        return [
            ID::make('ID', 'id'),

            /**
             * Más estable que Text con "client.name"
             */
            BelongsTo::make('Cliente', 'client'),

            Date::make('Fecha', 'order_date')
                ->format('Y-m-d'),

            /**
             * Si tienes accessor status_label, úsalo:
             * si no, cambia a 'status'
             */
            Text::make('Estado', 'status_label'),

            /**
             * Total real guardado en DB
             */
            Number::make('Total', 'total_amount')
                ->step(0.01),

            /**
             * Productos con campos pivot
             */
            BelongsToMany::make('Productos', 'products')
                ->fields([
                    Number::make('Cantidad', 'quantity')
                        ->min(1)
                        ->step(1),

                    Number::make('Precio unitario', 'unit_price')
                        ->step(0.01),

                    Number::make('Subtotal', 'subtotal')
                        ->step(0.01),
                ]),
        ];
    }
}
