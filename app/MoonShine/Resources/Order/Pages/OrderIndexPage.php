<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;

use MoonShine\Laravel\Fields\Relationships\BelongsTo;

class OrderIndexPage extends IndexPage
{
    /**
     * Opcional: mejora rendimiento en listados grandes
     */
    protected bool $isLazy = true;

    /**
     * Columnas del listado
     * Compatibles con MoonShine 4.0.9 (sin ->value() / ->help()).
     */
    protected function fields(): iterable
    {
        return [

            ID::make('ID', 'id')
                ->sortable(),

            /**
             * Relación directa en formato dot
             */
            Text::make('Cliente', 'client.name')
                ->sortable(),

            Date::make('Fecha', 'order_date')
                ->format('Y-m-d')
                ->sortable(),

            /**
             * Accessor del modelo
             */
            Text::make('Estado', 'status_label'),

            /**
             * Accessor del modelo
             */
            Text::make('Total', 'total_amount_formatted')
                ->sortable(),

            /**
             * Accessor del modelo
             */
            Number::make('Items', 'items_count')
                ->sortable(),
        ];
    }

    /**
     * FILTROS del Index
     * Se muestran arriba del listado.
     */
    protected function filters(): iterable
    {
        return [

            /**
             * Filtrar por cliente (relación)
             */
            BelongsTo::make('Cliente', 'client')
                ->searchable(),

            /**
             * Filtrar por estado
             */
            Select::make('Estado', 'status')
                ->options([
                    'pending'     => 'Pendiente',
                    'processing'  => 'Procesando',
                    'completed'   => 'Completado',
                    'cancelled'   => 'Cancelado',
                ]),

            /**
             * Filtrar por fecha exacta
             * (si luego quieres rango, te lo dejo en otro script)
             */
            Date::make('Fecha del Pedido', 'order_date'),
        ];
    }
}
