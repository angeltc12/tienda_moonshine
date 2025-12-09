<?php

declare(strict_types=1);

namespace App\MoonShine\Pages;

use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Models\Bill;

use MoonShine\Laravel\Pages\Page;
use MoonShine\UI\Components\Metrics\Wrapped\ValueMetric;

class Dashboard extends Page
{
    protected string $title = 'Panel general';

    protected function components(): iterable
    {
        return [

            ValueMetric::make('Pedidos hoy')
                ->value(fn (): int =>
                    Order::whereDate('created_at', today())->count()
                )
                ->icon('shopping-cart')
                ->columnSpan(4),

            ValueMetric::make('Ventas hoy')
                ->value(fn (): float =>
                    (float) Bill::where('status', 'paid')
                        ->whereDate('issue_date', today())
                        ->sum('total_amount')
                )
                ->valueFormat(fn (float $value): string =>
                    '$ ' . number_format($value, 2)
                )
                ->icon('banknotes')
                ->columnSpan(4),

            ValueMetric::make('Clientes registrados')
                ->value(fn (): int => Client::count())
                ->icon('users')
                ->columnSpan(4),

            ValueMetric::make('Productos activos')
                ->value(fn (): int => Product::count())
                ->icon('archive-box')
                ->columnSpan(4),

            ValueMetric::make('Facturas emitidas')
                ->value(fn (): int => Bill::count())
                ->icon('document-text')
                ->columnSpan(4),
        ];
    }
}
