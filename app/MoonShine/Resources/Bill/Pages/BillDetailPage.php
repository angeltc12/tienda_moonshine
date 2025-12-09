<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Bill\Pages;

use MoonShine\Laravel\Pages\Crud\DetailPage;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Date;

class BillDetailPage extends DetailPage
{
    public function fields(): iterable
    {
        return [
            ID::make('ID', 'id'),

            // Formato correcto usando el 3er parámetro de make()
            Text::make(
                'Número de Factura',
                'bill_number',
                fn($bill) => $bill->bill_number ?? 'Sin número'
            ),

            Text::make(
                'Pedido',
                'order_id',
                fn($bill) => (string) ($bill->order_id ?? '-')
            ),

            Text::make(
                'Cliente',
                'client_name',
                fn($bill) => $bill->client?->name ?? 'Sin cliente'
            ),

            Date::make('Fecha de emisión', 'issue_date')
                ->format('Y-m-d'),

            Text::make(
                'Total',
                'total_amount',
                fn($bill) => $bill->total_amount_formatted ?? number_format((float) ($bill->total_amount ?? 0), 2)
            ),

            Text::make(
                'Método de pago',
                'payment_method',
                fn($bill) => match ($bill->payment_method) {
                    'cash' => 'Efectivo',
                    'credit_card' => 'Tarjeta crédito',
                    'debit_card' => 'Tarjeta débito',
                    'transfer' => 'Transferencia',
                    'online' => 'Online',
                    default => 'N/D',
                }
            ),

            Text::make(
                'Estado',
                'status',
                fn($bill) => match ($bill->status) {
                    'pending' => 'Pendiente',
                    'paid' => 'Pagada',
                    'cancelled' => 'Cancelada',
                    default => 'N/D',
                }
            ),
        ];
    }
}
