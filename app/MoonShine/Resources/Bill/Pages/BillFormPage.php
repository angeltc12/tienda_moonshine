<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Bill\Pages;

use MoonShine\Laravel\Pages\Crud\FormPage;

use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Number;

use MoonShine\Laravel\Fields\Relationships\BelongsTo;

class BillFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [

            BelongsTo::make('Pedido', 'order')
                ->searchable()
                ->required(),

            Text::make('Número de Factura', 'bill_number')
                ->readonly()
                ->customAttributes([
                    'placeholder' => 'Se genera automáticamente al guardar',
                ]),

            Date::make('Fecha de emisión', 'issue_date')
                ->required()
                ->default(now()->toDateString()),

            Number::make('Total', 'total_amount')
                ->readonly()
                ->customAttributes([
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
}
