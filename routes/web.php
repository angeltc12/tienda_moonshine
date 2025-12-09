<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

use App\Models\Order;
use App\Models\Bill;

/**
 * Opcional: evita el 404 en la raíz
 */
Route::get('/', function () {
    return redirect('/admin');
});

/**
 * Generar factura desde un pedido
 * Compatible con MoonShine 4.0.9
 */
Route::get('/admin/orders/{order}/generate-bill', function (Order $order) {

    // Cargar relaciones necesarias
    $order->loadMissing(['bill', 'products']);

    /**
     * Si ya existe factura, redirigir a la página real de detalle en MoonShine 4
     */
    if ($order->bill) {
        return redirect("/admin/resource/bill-resource/bill-detail-page/{$order->bill->id}");
    }

    /**
     * Total robusto:
     * - si el order total está vacío, lo recalculamos desde el modelo
     */
    $total = (float) ($order->total_amount ?? 0);

    if ($total <= 0 && method_exists($order, 'calculateTotal')) {
        $total = (float) $order->calculateTotal();
    }

    /**
     * Generación segura de bill_number si no tienes lógica automática en el modelo
     */
    $billNumber = 'BILL-' . now()->format('Ymd-His') . '-O' . $order->id;

    // Garantizar unicidad por si creas varias muy rápido
    if (Bill::where('bill_number', $billNumber)->exists()) {
        $billNumber = $billNumber . '-' . Str::upper(Str::random(4));
    }

    /**
     * Crear factura
     */
    $bill = Bill::create([
        'order_id'        => $order->id,
        'bill_number'     => $billNumber,
        'issue_date'      => now()->toDateString(),
        'total_amount'    => $total,
        'payment_method'  => 'cash',
        'status'          => 'pending',
    ]);

    /**
     * Si quieres dejar sincronizado el total del pedido cuando estaba en 0,
     * puedes descomentar esto:
     */
    // if ((float) ($order->total_amount ?? 0) <= 0) {
    //     $order->update(['total_amount' => $total]);
    // }

    /**
     * Redirigir a la página real de detalle en MoonShine 4
     */
    return redirect("/admin/resource/bill-resource/bill-detail-page/{$bill->id}");

})->name('orders.generateBill');
