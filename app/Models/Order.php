<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'order_date',
        'status',
        'total_amount',
    ];

    protected $casts = [
        'order_date'   => 'date',
        'total_amount' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot(['quantity', 'unit_price', 'subtotal'])
            ->withTimestamps();
    }

    public function bill(): HasOne
    {
        return $this->hasOne(Bill::class);
    }

    /*
    |--------------------------------------------------------------------------
    | LÓGICA DE NEGOCIO
    |--------------------------------------------------------------------------
    | Estos métodos son el respaldo del sistema cuando el JS falle.
    | Úsalos desde OrderResource::beforeSaving o desde otros flujos.
    */

    /**
     * Calcula el total real basado en productos y pivote.
     * No modifica BD, solo calcula.
     */
    public function calculateTotal(): float
    {
        $this->loadMissing('products');

        return (float) $this->products->sum(function ($product) {

            $qty = (int) ($product->pivot->quantity ?? 0);

            $unit = (float) (
                $product->pivot->unit_price
                ?? $product->price
                ?? 0
            );

            $sub = (float) (
                $product->pivot->subtotal
                ?? ($qty * $unit)
            );

            return $sub;
        });
    }

    /**
     * Recalcula y devuelve un arreglo de subtotales
     * para uso interno (opcional si luego quieres servicios).
     */
    public function calculatePivotRows(): array
    {
        $this->loadMissing('products');

        $rows = [];
        $total = 0;

        foreach ($this->products as $product) {
            $qty = (int) ($product->pivot->quantity ?? 0);

            $unit = (float) (
                $product->pivot->unit_price
                ?? $product->price
                ?? 0
            );

            $subtotal = $qty * $unit;

            $rows[] = [
                'product_id' => $product->id,
                'quantity'   => $qty,
                'unit_price' => $unit,
                'subtotal'   => $subtotal,
            ];

            $total += $subtotal;
        }

        return [
            'rows'  => $rows,
            'total' => $total,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS ÚTILES PARA MOONSHINE
    |--------------------------------------------------------------------------
    */

    /**
     * Total formateado para tablas
     */
    public function getTotalAmountFormattedAttribute(): string
    {
        return number_format((float) ($this->total_amount ?? 0), 2);
    }

    /**
     * Cantidad de ítems (productos asociados)
     */
    public function getItemsCountAttribute(): int
    {
        $this->loadMissing('products');
        return $this->products->count();
    }

    /**
     * Estado legible
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'Pendiente',
            'processing' => 'En proceso',
            'completed'  => 'Completado',
            'cancelled'  => 'Cancelado',
            default      => 'Desconocido',
        };
    }

    /**
     * Color del badge en MoonShine (si lo usas)
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'warning',
            'processing' => 'info',
            'completed'  => 'success',
            'cancelled'  => 'error',
            default      => 'default',
        };
    }

    /**
     * Total calculado en vivo (no reemplaza total_amount guardado)
     * útil para debug o detail.
     */
    public function getCalculatedTotalAttribute(): float
    {
        return $this->calculateTotal();
    }
}
