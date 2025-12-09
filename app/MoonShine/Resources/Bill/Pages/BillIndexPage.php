<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Bill\Pages;

use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Contracts\UI\ComponentContract;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;

use MoonShine\Support\ListOf;

use App\MoonShine\Resources\Bill\BillResource;

/**
 * @extends IndexPage<BillResource>
 */
class BillIndexPage extends IndexPage
{
    protected bool $isLazy = true;

    /**
     * LISTADO
     * Evitamos sortable en accessors.
     */
    protected function fields(): iterable
    {
        return [
            ID::make('ID', 'id')->sortable(),

            Text::make('Número', 'bill_number')->sortable(),

            Number::make('Pedido', 'order_id')->sortable(),

            // Accessor: NO sortable
            Text::make('Cliente', 'client_name'),

            Date::make('Emisión', 'issue_date')
                ->format('Y-m-d')
                ->sortable(),

            /**
             * Columna real: SÍ sortable
             */
            Number::make('Total', 'total_amount')
                ->step(0.01)
                ->sortable(),

            /**
             * Si quieres mostrar el formato bonito:
             * Accessor: NO sortable
             * (Opcional. Si no la quieres, elimínala.)
             */
            Text::make('Total (formato)', 'total_amount_formatted'),

            // Accessors: NO sortable
            Text::make('Método', 'payment_method_label'),
            Text::make('Estado', 'status_label'),
        ];
    }

    /**
     * FILTROS
     */
    protected function filters(): iterable
    {
        return [

            Text::make('Número de factura', 'bill_number'),

            Number::make('ID Pedido', 'order_id')
                ->min(1)
                ->step(1),

            Date::make('Fecha de emisión', 'issue_date'),

            Number::make('Total exacto', 'total_amount')
                ->min(0)
                ->step(0.01),

            Select::make('Método de pago', 'payment_method')
                ->options([
                    'cash'        => 'Efectivo',
                    'credit_card' => 'Tarjeta crédito',
                    'debit_card'  => 'Tarjeta débito',
                    'transfer'    => 'Transferencia',
                    'online'      => 'Online',
                ]),

            Select::make('Estado', 'status')
                ->options([
                    'pending'   => 'Pendiente',
                    'paid'      => 'Pagada',
                    'cancelled' => 'Cancelada',
                ]),

            /**
             * Filtro avanzado por cliente
             */
            Text::make('Cliente (buscar nombre)', 'client_search')
                ->onApply(function ($query, $value) {
                    $value = trim((string) $value);

                    if ($value === '') {
                        return $query;
                    }

                    return $query->whereHas('order.client', function ($q) use ($value) {
                        $q->where('name', 'like', "%{$value}%");
                    });
                }),
        ];
    }

    /**
     * Mantener estilo base
     */
    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function queryTags(): array
    {
        return [];
    }

    protected function metrics(): array
    {
        return [];
    }

    protected function modifyListComponent(ComponentContract $component): ComponentContract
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
