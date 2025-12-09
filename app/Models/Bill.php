<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// IMPORTANTE
use App\Models\Order;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'bill_number',
        'issue_date',
        'total_amount',
        'payment_method',
        'status',
    ];

    protected $casts = [
        'issue_date'   => 'date',
        'total_amount' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESOS ÚTILES
    |--------------------------------------------------------------------------
    */

    /**
     * Acceso cómodo al cliente desde el pedido
     */
    public function getClientAttribute()
    {
        return $this->order?->client;
    }

    public function getClientNameAttribute(): string
    {
        return $this->client?->name ?? 'Sin cliente';
    }

    public function getTotalAmountFormattedAttribute(): string
    {
        return number_format((float) ($this->total_amount ?? 0), 2);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cash'        => 'Efectivo',
            'credit_card' => 'Tarjeta crédito',
            'debit_card'  => 'Tarjeta débito',
            'transfer'    => 'Transferencia',
            'online'      => 'Online',
            default       => 'N/D',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'Pendiente',
            'paid'      => 'Pagada',
            'cancelled' => 'Cancelada',
            default     => 'N/D',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | BOOT: AUTOGENERACIÓN ROBUSTA
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function (Bill $bill) {

            // 1) Número automático
            if (empty($bill->bill_number)) {
                $bill->bill_number = self::generateBillNumber();
            }

            // 2) Fecha automática
            if (empty($bill->issue_date)) {
                $bill->issue_date = now()->toDateString();
            }

            // 3) Total automático desde el pedido
            //    (blindado para evitar null)
            if ($bill->order_id && ($bill->total_amount === null || $bill->total_amount === '')) {
                $order = Order::with('products')->find($bill->order_id);

                // Si el pedido tiene total calculado úsalo;
                // si no, intenta recalcular con calculateTotal() si existe
                if ($order) {
                    $bill->total_amount = $order->total_amount
                        ?? (method_exists($order, 'calculateTotal') ? $order->calculateTotal() : 0);
                } else {
                    $bill->total_amount = 0;
                }
            }

            // 4) Blindaje final
            if ($bill->total_amount === null || $bill->total_amount === '') {
                $bill->total_amount = 0;
            }

            // 5) Valores por defecto de negocio si vienen vacíos
            if (empty($bill->payment_method)) {
                $bill->payment_method = 'cash';
            }

            if (empty($bill->status)) {
                $bill->status = 'pending';
            }
        });
    }

    private static function generateBillNumber(): string
    {
        $date = now()->format('Ymd');
        $countToday = self::whereDate('created_at', now()->toDateString())->count() + 1;
        $seq = str_pad((string) $countToday, 4, '0', STR_PAD_LEFT);

        return "BILL-{$date}-{$seq}";
    }
}
