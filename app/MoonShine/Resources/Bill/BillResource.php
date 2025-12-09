<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Bill;

use App\Models\Bill;
use App\Models\Order;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;

use MoonShine\Laravel\Fields\Relationships\BelongsTo;

class BillResource extends ModelResource
{
    protected string $model = Bill::class;
    protected string $title = 'Facturas';

    /**
     * Precarga de relaciones cuando aplique.
     */
    protected bool $isWith = true;

    /**
     * CRÍTICO:
     * Evita que MoonShine recuerde un ORDER BY
     * sobre accessors como total_amount_formatted.
     */
    protected bool $saveQueryState = false;

    /*
    |--------------------------------------------------------------------------
    | INDEX (LISTADO)
    |--------------------------------------------------------------------------
    */

    public function indexFields(): iterable
    {
        return [
            ID::make('ID', 'id')
                ->sortable(),

            Text::make('Número', 'bill_number')
                ->sortable(),

            Number::make('Pedido', 'order_id')
                ->sortable(),

            /**
             * Accessor: getClientNameAttribute()
             * NO sortable (no es columna real)
             */
            Text::make('Cliente', 'client_name'),

            Date::make('Emisión', 'issue_date')
                ->format('Y-m-d')
                ->sortable(),

            /**
             * Columna REAL: total_amount
             * Esto sí puede ordenar sin error
             */
            Number::make('Total', 'total_amount')
                ->step(0.01)
                ->sortable(),

            /**
             * Accessor opcional solo para mostrar bonito
             * NO sortable
             */
            Text::make('Total (formato)', 'total_amount_formatted'),

            /**
             * Accessors
             * NO sortable
             */
            Text::make('Método', 'payment_method_label'),
            Text::make('Estado', 'status_label'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | FILTROS
    |--------------------------------------------------------------------------
    */

    public function filters(): iterable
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

            Select::make('Método de pago', 'payment_method')->options([
                'cash'        => 'Efectivo',
                'credit_card' => 'Tarjeta crédito',
                'debit_card'  => 'Tarjeta débito',
                'transfer'    => 'Transferencia',
                'online'      => 'Online',
            ]),

            Select::make('Estado', 'status')->options([
                'pending'   => 'Pendiente',
                'paid'      => 'Pagada',
                'cancelled' => 'Cancelada',
            ]),

            /**
             * Filtro avanzado por nombre de cliente.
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

    /*
    |--------------------------------------------------------------------------
    | FORM (CREAR / EDITAR)
    |--------------------------------------------------------------------------
    */

    public function formFields(): iterable
    {
        return [

            BelongsTo::make('Pedido', 'order')
                ->searchable()
                ->required(),

            Text::make('Número de Factura', 'bill_number')
                ->customAttributes([
                    'readonly' => true,
                    'placeholder' => 'Se genera automáticamente al guardar',
                ]),

            Date::make('Fecha de emisión', 'issue_date')
                ->required()
                ->default(now()->toDateString()),

            Number::make('Total', 'total_amount')
                ->step(0.01)
                ->customAttributes([
                    'readonly' => true,
                    'placeholder' => 'Se toma automáticamente del pedido',
                ]),

            Select::make('Método de pago', 'payment_method')->options([
                'cash'        => 'Efectivo',
                'credit_card' => 'Tarjeta crédito',
                'debit_card'  => 'Tarjeta débito',
                'transfer'    => 'Transferencia',
                'online'      => 'Online',
            ])->required(),

            Select::make('Estado', 'status')->options([
                'pending'   => 'Pendiente',
                'paid'      => 'Pagada',
                'cancelled' => 'Cancelada',
            ])->required(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL (VER)
    |--------------------------------------------------------------------------
    */

    public function detailFields(): iterable
    {
        return [

            ID::make('ID', 'id'),

            Text::make('Número de Factura', 'bill_number'),

            Number::make('Pedido', 'order_id'),

            Text::make('Cliente', 'client_name'),

            Date::make('Fecha de emisión', 'issue_date')
                ->format('Y-m-d'),

            Text::make('Total', 'total_amount_formatted'),

            Text::make('Método de pago', 'payment_method_label'),

            Text::make('Estado', 'status_label'),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SEGURIDAD: TOTAL SIEMPRE DESDE EL PEDIDO
    |--------------------------------------------------------------------------
    */

    public function beforeSaving(DataWrapperContract $item): void
    {
        /** @var Bill $bill */
        $bill = $item->getModel();

        if ($bill->order_id) {
            $order = Order::with('products')->find($bill->order_id);

            if ($order) {
                $total = (float) ($order->total_amount ?? 0);

                if ($total <= 0 && method_exists($order, 'calculateTotal')) {
                    $total = (float) $order->calculateTotal();
                }

                $bill->total_amount = $total;
            } else {
                $bill->total_amount = 0;
            }
        } else {
            $bill->total_amount = (float) ($bill->total_amount ?? 0);
        }
    }
}
