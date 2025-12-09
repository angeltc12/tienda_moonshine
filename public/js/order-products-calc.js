(function () {
    console.log("order-products-calc loaded");

    const priceCache = new Map();

    function toNumber(val) {
        const n = parseFloat(String(val).replace(",", "."));
        return Number.isFinite(n) ? n : 0;
    }

    function getRow(el) {
        return el?.closest("tr") || null;
    }

    function getCheckbox(row) {
        return row ? row.querySelector("input[type='checkbox']") : null;
    }

    function rowIsSelected(row) {
        const cb = getCheckbox(row);
        return !!cb?.checked;
    }

    // Más tolerante: intenta varias fuentes de ID
    function getProductId(row) {
        if (!row) return null;

        const cb = getCheckbox(row);
        const cbVal = cb?.value;
        const idFromCb = parseInt(cbVal, 10);
        if (Number.isFinite(idFromCb) && idFromCb > 0) return idFromCb;

        // Si MoonShine usa inputs ocultos/fields internos con names
        const any = row.querySelector("input[name*='products['], select[name*='products[']");
        const name = any?.name || "";
        const m = name.match(/products\[(\d+)\]/);
        if (m) {
            const id = parseInt(m[1], 10);
            if (Number.isFinite(id) && id > 0) return id;
        }

        // Como último recurso intenta leer el texto de la columna Products si es numérico
        const cells = row.querySelectorAll("td");
        for (const td of cells) {
            const t = td.textContent?.trim();
            const maybe = parseInt(t, 10);
            if (Number.isFinite(maybe) && maybe > 0) {
                return maybe;
            }
        }

        return null;
    }

    function getQtyEl(row) {
        return row ? row.querySelector("input[name*='quantity']") : null;
    }

    function getUnitEl(row) {
        return row ? row.querySelector("input[name*='unit_price']") : null;
    }

    function getSubEl(row) {
        return row ? row.querySelector("input[name*='subtotal']") : null;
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
            const res = await fetch(`/api/products/${productId}/price`, {
                headers: { "Accept": "application/json" }
            });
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

        unitEl.value = price ? price.toFixed(2) : "0.00";
        return price;
    }

    async function computeRow(row) {
        if (!isPivotRow(row)) return;

        const qtyEl = getQtyEl(row);
        const subEl = getSubEl(row);

        let qty = Math.max(1, toNumber(qtyEl.value));
        qtyEl.value = String(qty);

        if (!rowIsSelected(row)) {
            subEl.value = "0.00";
            return;
        }

        const unit = await ensureUnitPrice(row);
        const subtotal = qty * unit;

        subEl.value = subtotal.toFixed(2);
    }

    function setTotalValue(total) {
        // Soporta id típico y fallback por name
        const totalInput =
            document.getElementById("order_total_amount")
            || document.querySelector("input[name='total_amount']");

        if (totalInput) {
            totalInput.value = total.toFixed(2);
        }
    }

    function computeTotal() {
        let total = 0;

        document.querySelectorAll("input[name*='subtotal']").forEach(subEl => {
            const row = getRow(subEl);
            if (row && isPivotRow(row) && rowIsSelected(row)) {
                total += toNumber(subEl.value);
            }
        });

        setTotalValue(total);
    }

    async function recomputeAll() {
        const rows = new Set();

        document.querySelectorAll("input[name*='quantity']").forEach(qtyEl => {
            const row = getRow(qtyEl);
            if (row && isPivotRow(row)) rows.add(row);
        });

        for (const row of rows) {
            await computeRow(row);
        }

        computeTotal();
    }

    // Eventos
    document.addEventListener("input", async (e) => {
        const t = e.target;
        if (!t) return;

        if (t.matches("input[name*='quantity']") || t.matches("input[name*='unit_price']")) {
            const row = getRow(t);
            if (!isPivotRow(row)) return;

            await computeRow(row);
            computeTotal();
        }
    });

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

    function boot() {
        recomputeAll();
    }

    // Arranque robusto
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot);
    } else {
        boot();
    }

    // Hooks extra por si MoonShine navega internamente
    document.addEventListener("moonshine:component-added", boot);
    document.addEventListener("turbo:load", boot);
})();
