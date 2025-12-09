<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use MoonShine\Laravel\Pages\Crud\FormPage;

use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Number;

use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Fields\Relationships\BelongsToMany;

class OrderFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [

            BelongsTo::make('Cliente', 'client')
                ->searchable()
                ->required(),

            Date::make('Fecha del Pedido', 'order_date')
                ->required(),

            Select::make('Estado', 'status')->options([
                'pending'     => 'Pendiente',
                'processing'  => 'Procesando',
                'completed'   => 'Completado',
                'cancelled'   => 'Cancelado',
            ])->required(),

            BelongsToMany::make('Productos', 'products')
                ->fields([

                    Number::make('Cantidad', 'quantity')
                        ->min(1)
                        ->step(1)
                        ->default(1)
                        ->required()
                        ->customAttributes([
                            'data-pivot' => 'quantity',
                        ]),

                    Number::make('Precio unitario', 'unit_price')
                        ->min(0)
                        ->step(0.01)
                        ->default(0)
                        ->customAttributes([
                            'data-pivot' => 'unit_price',
                            'readonly' => true,
                        ]),

                    Number::make('Subtotal', 'subtotal')
                        ->default(0)
                        ->customAttributes([
                            'data-pivot' => 'subtotal',
                            'readonly' => true,
                        ]),
                ]),

            Number::make('Total', 'total_amount')
                ->default(0)
                ->customAttributes([
                    'readonly' => true,
                    'id' => 'order_total_amount',
                ]),
        ];
    }

    protected function scripts(): array
    {
        return [
            <<<'JS'
(function () {
    console.log("order-products-calc loaded");

    const priceCache = new Map();

    function toNumber(val) {
        const n = parseFloat(String(val ?? '').replace(',', '.'));
        return Number.isFinite(n) ? n : 0;
    }

    function getRow(el) {
        return el?.closest("tr") || null;
    }

    function getCheckbox(row) {
        return row ? row.querySelector("input[type='checkbox']") : null;
    }

    // Si no existe checkbox (caso raro), asumimos true
    function rowIsSelected(row) {
        const cb = getCheckbox(row);
        return cb ? cb.checked : true;
    }

    function getProductIdFromCheckbox(row) {
        const cb = getCheckbox(row);
        if (!cb) return null;
        const id = parseInt(cb.value, 10);
        return Number.isFinite(id) && id > 0 ? id : null;
    }

    function getProductIdFromNames(row) {
        if (!row) return null;
        const any =
            row.querySelector("input[name*='products['][name$='[quantity]']") ||
            row.querySelector("input[name*='products['][name$='[unit_price]']") ||
            row.querySelector("input[name*='products['][name$='[subtotal]']");

        if (!any?.name) return null;

        const m = any.name.match(/products\[(\d+)\]/);
        if (!m) return null;

        const id = parseInt(m[1], 10);
        return Number.isFinite(id) && id > 0 ? id : null;
    }

    // Fallback por celda "Products" (en tu UI muestra 1 y 2)
    function getProductIdFromCell(row) {
        if (!row) return null;
        const tds = row.querySelectorAll("td");
        if (!tds || tds.length < 2) return null;

        // normalmente: td[0]=checkbox, td[1]=Products (ID)
        const txt = (tds[1]?.textContent || "").trim();
        const id = parseInt(txt, 10);

        return Number.isFinite(id) && id > 0 ? id : null;
    }

    function getProductId(row) {
        return (
            getProductIdFromCheckbox(row) ||
            getProductIdFromNames(row) ||
            getProductIdFromCell(row)
        );
    }

    function getQtyEl(row) {
        return row?.querySelector('[data-pivot="quantity"]')
            || row?.querySelector("input[name$='[quantity]']")
            || null;
    }

    function getUnitEl(row) {
        return row?.querySelector('[data-pivot="unit_price"]')
            || row?.querySelector("input[name$='[unit_price]']")
            || null;
    }

    function getSubEl(row) {
        return row?.querySelector('[data-pivot="subtotal"]')
            || row?.querySelector("input[name$='[subtotal]']")
            || null;
    }

    function isPivotRow(row) {
        return !!(row && getQtyEl(row) && getUnitEl(row) && getSubEl(row));
    }

    async function fetchPrice(productId) {
        if (!productId) return 0;

        if (priceCache.has(productId)) {
            return priceCache.get(productId);
        }

        try {
            const res = await fetch(`/api/products/${productId}/price`);
            if (!res.ok) throw new Error("price endpoint failed");
            const data = await res.json();

            const price = toNumber(data.price);
            priceCache.set(productId, price);
            return price;
        } catch (e) {
            priceCache.set(productId, 0);
            return 0;
        }
    }

    async function ensureUnitPrice(row) {
        const unitEl = getUnitEl(row);
        if (!unitEl) return 0;

        const current = toNumber(unitEl.value);
        if (current > 0) return current;

        const productId = getProductId(row);
        const price = await fetchPrice(productId);

        unitEl.value = (price || 0).toFixed(2);
        return price;
    }

    async function computeRow(row) {
        if (!isPivotRow(row)) return;

        const qtyEl = getQtyEl(row);
        const subEl = getSubEl(row);
        const unitEl = getUnitEl(row);

        let qty = Math.max(1, toNumber(qtyEl.value));
        qtyEl.value = qty;

        if (!rowIsSelected(row)) {
            // mantenemos unit si existe, pero subtotal cero
            if (unitEl && !unitEl.value) unitEl.value = "0.00";
            subEl.value = "0.00";
            return;
        }

        const unit = await ensureUnitPrice(row);
        const subtotal = qty * unit;

        subEl.value = subtotal.toFixed(2);
    }

    function computeTotal() {
        let total = 0;

        document.querySelectorAll('[data-pivot="subtotal"], input[name$="[subtotal]"]').forEach(subEl => {
            const row = getRow(subEl);
            if (row && isPivotRow(row) && rowIsSelected(row)) {
                total += toNumber(subEl.value);
            }
        });

        const totalInput = document.getElementById("order_total_amount");
        if (totalInput) totalInput.value = total.toFixed(2);
    }

    async function recomputeAll() {
        const rows = new Set();

        document.querySelectorAll('[data-pivot="quantity"], input[name$="[quantity]"]').forEach(qtyEl => {
            const row = getRow(qtyEl);
            if (row && isPivotRow(row)) rows.add(row);
        });

        for (const row of rows) {
            await computeRow(row);
        }

        computeTotal();
    }

    // 1) Cambiar cantidad -> auto-check
    document.addEventListener("input", async (e) => {
        const t = e.target;
        if (!t) return;

        if (t.matches('[data-pivot="quantity"], input[name$="[quantity]"]')) {
            const row = getRow(t);
            if (!isPivotRow(row)) return;

            const cb = getCheckbox(row);
            if (cb && !cb.checked) {
                cb.checked = true;
            }

            await computeRow(row);
            computeTotal();
        }
    });

    // 2) Click checkbox -> recalcula
    document.addEventListener("change", async (e) => {
        const t = e.target;
        if (!t) return;

        if (t.matches("input[type='checkbox']")) {
            const row = getRow(t);
            if (!isPivotRow(row)) return;

            await computeRow(row);
            computeTotal();
        }
    });

    document.addEventListener("DOMContentLoaded", () => {
        recomputeAll();
    });

    document.addEventListener("moonshine:component-added", () => {
        recomputeAll();
    });

    // Blindaje antes de guardar
    document.addEventListener("submit", async function (e) {
        const form = e.target;
        if (!form) return;

        if (form.querySelector('[data-pivot="quantity"], input[name$="[quantity]"]')) {
            e.preventDefault();
            await recomputeAll();
            form.submit();
        }
    }, true);

})();
JS
        ];
    }
}
