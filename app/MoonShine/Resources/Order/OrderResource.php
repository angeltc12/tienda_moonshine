<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order;

use App\Models\Order;

use App\MoonShine\Resources\Order\Pages\OrderIndexPage;
use App\MoonShine\Resources\Order\Pages\OrderFormPage;
use App\MoonShine\Resources\Order\Pages\OrderDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;

use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Number;

use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Fields\Relationships\BelongsToMany;

// Si tu MoonShine 4.09 tiene este namespace, úsalo:
use MoonShine\AssetManager\Js;

class OrderResource extends ModelResource
{
    protected string $model = Order::class;
    protected string $title = 'Pedidos';

    /**
     * Precargar relaciones útiles
     */
    protected bool $isWith = true;

    /**
     * Guardar estado de filtros en el index
     */
    protected bool $saveQueryState = false;

    /**
     * Cargar JS global para el cálculo del pivot.
     * Esto es lo que te está faltando para que el cálculo
     * se ejecute en el formulario.
     */
    public function assets(): array
    {
        return [
            Js::make('/js/order-products-calc.js'),
            // Si tu instalación requiere nombre:
            // Js::make('order-products-calc', '/js/order-products-calc.js'),
        ];
    }

    /**
     * Campos base del recurso.
     * Tus páginas personalizadas pueden sobreescribirlos,
     * pero esto queda como respaldo coherente.
     */
    public function fields(): iterable
    {
        return [

            ID::make('ID', 'id'),

            BelongsTo::make('Cliente', 'client')
                ->searchable()
                ->required(),

            Date::make('Fecha del pedido', 'order_date')
                ->required(),

            Select::make('Estado', 'status')->options([
                'pending'    => 'Pendiente',
                'processing' => 'Procesando',
                'completed'  => 'Completado',
                'cancelled'  => 'Cancelado',
            ])->required(),

            BelongsToMany::make('Productos', 'products')
                ->fields([

                    Number::make('Cantidad', 'quantity')
                        ->min(1)
                        ->step(1)
                        ->default(1)
                        ->required(),

                    // readonly sin deshabilitar el input
                    Number::make('Precio unitario', 'unit_price')
                        ->min(0)
                        ->step(0.01)
                        ->default(0)
                        ->customAttributes(['readonly' => true]),

                    Number::make('Subtotal', 'subtotal')
                        ->default(0)
                        ->customAttributes(['readonly' => true]),
                ]),

            Number::make('Total', 'total_amount')
                ->default(0)
                ->customAttributes(['readonly' => true, 'id' => 'order_total_amount']),
        ];
    }

    /**
     * Blindaje de datos.
     * Nota: en MoonShine, el cálculo más confiable visualmente
     * vendrá del JS + submit. Esto queda como respaldo
     * si la relación ya viene cargada.
     */
    public function beforeSaving(DataWrapperContract $item): void
    {
        /** @var Order $order */
        $order = $item->getModel();

        $total = 0.0;

        if ($order->relationLoaded('products')) {
            foreach ($order->products as $product) {

                $qty = (int) ($product->pivot->quantity ?? 1);
                if ($qty < 1) {
                    $qty = 1;
                }

                $unit = (float) (
                    $product->pivot->unit_price
                    ?? $product->price
                    ?? 0
                );

                $subtotal = $qty * $unit;

                if ($product->pivot) {
                    $product->pivot->quantity   = $qty;
                    $product->pivot->unit_price = $unit;
                    $product->pivot->subtotal   = $subtotal;
                }

                $total += $subtotal;
            }
        }

        $order->total_amount = $total;
    }

    protected function pages(): array
    {
        return [
            OrderIndexPage::class,
            OrderFormPage::class,
            OrderDetailPage::class,
        ];
    }
}
