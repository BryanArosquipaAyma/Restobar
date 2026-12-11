<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sagras POS | Ventas</title>
<style>
:root {
    --primary:#173B2F; --ink:#24352D; --muted:#756F62;
    --line:#E6DECF; --bg:#F5F0E6; --green:#315B45;
}
* { box-sizing:border-box; }
body { margin:0; background:var(--bg); color:var(--ink);
    font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
header { height:76px; background:white; border-bottom:1px solid var(--line);
    display:flex; align-items:center; justify-content:space-between;
    padding:0 26px; gap:16px; }
.brand { font-size:22px; font-weight:850; }
.brand span { color:var(--primary); }
.header-right { display:flex; align-items:center; gap:15px; }
.small { color:var(--muted); font-size:13px; }
.link { color:var(--ink); text-decoration:none; font-weight:650; }
.logout { background:var(--primary); color:white; text-decoration:none;
    padding:11px 15px; border-radius:9px; font-weight:700; }
main { max-width:1600px; margin:auto; padding:24px; }
.page-title { display:flex; justify-content:space-between; align-items:center;
    gap:12px; margin-bottom:20px; }
h1 { font-size:27px; margin:0 0 5px; }
h2 { font-size:19px; margin:0; }
.muted { color:var(--muted); }
.layout { display:grid; grid-template-columns:minmax(0,1fr) 360px;
    gap:22px; align-items:start; }
.catalog, .cart { background:white; border:1px solid var(--line);
    border-radius:16px; padding:20px; }
.search { width:100%; border:1px solid #E6DECF; border-radius:10px;
    padding:14px 15px; font-size:15px; outline:none; }
.search:focus, select:focus { border-color:var(--primary); }
.categories { display:flex; gap:8px; flex-wrap:wrap; margin:15px 0 20px; }
.chip { background:#F5F0E6; border:1px solid transparent; border-radius:9px;
    padding:10px 14px; cursor:pointer; font-weight:650; color:var(--ink); }
.chip.active { background:#F5F0E6; color:var(--primary);
    border-color:#D9C69B; }
.products { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:13px; }
.product { text-align:left; background:white; border:1px solid var(--line);
    border-radius:13px; padding:15px; min-height:150px; cursor:pointer;
    color:var(--ink); transition:border-color .15s,transform .15s; }
.product:hover { border-color:var(--primary); transform:translateY(-2px); }
.product-icon { font-size:26px; margin-bottom:14px; }
.product-name { font-size:15px; font-weight:750; line-height:1.35; }
.product-category { font-size:12px; color:var(--muted); margin-top:5px; }
.product-price { color:var(--green); font-size:18px; font-weight:800; margin-top:12px; }
.cart { position:sticky; top:16px; }
.cart-head { display:flex; justify-content:space-between; align-items:center;
    margin-bottom:17px; }
.count { background:#F5F0E6; border-radius:8px; padding:5px 9px;
    font-size:13px; font-weight:750; }
label { display:block; font-weight:700; font-size:13px; margin:15px 0 7px; }
select { width:100%; border:1px solid #E6DECF; background:white;
    border-radius:9px; padding:13px; font-size:14px; }
.cart-items { margin-top:16px; max-height:340px; overflow:auto; }
.empty { text-align:center; color:var(--muted); padding:34px 12px; }
.cart-row { padding:13px 0; border-bottom:1px solid var(--line); }
.cart-row-top { display:flex; justify-content:space-between; gap:10px; }
.cart-row-name { font-weight:700; font-size:14px; }
.cart-row-subtotal { font-weight:800; white-space:nowrap; }
.cart-row-bottom { display:flex; align-items:center; justify-content:space-between;
    margin-top:10px; }
.qty { display:flex; align-items:center; gap:12px; }
.qty button { width:32px; height:32px; border:1px solid var(--line);
    background:#F5F0E6; border-radius:8px; font-size:18px; cursor:pointer; }
.remove { border:0; background:transparent; color:#c34b40; cursor:pointer; }
.total { border-top:1px solid var(--line); margin-top:15px; padding-top:17px; }
.total-row { display:flex; justify-content:space-between; align-items:center; }
.total-value { font-size:29px; font-weight:850; }
.submit { width:100%; border:0; border-radius:10px; padding:15px;
    background:var(--primary); color:white; font-size:16px; font-weight:800;
    cursor:pointer; margin-top:17px; }
.submit:disabled { background:#d5d8d2; cursor:not-allowed; }
.alert { padding:13px 15px; border-radius:9px; margin-bottom:16px; }
.alert-error { background:#fff0ed; color:#a32d21; }
.alert-success { background:#e8f7ed; color:#176c43; }
.note { font-size:12px; color:var(--muted); line-height:1.5; margin-top:12px; }
@media(max-width:1000px) {
    .layout { grid-template-columns:minmax(0,1fr) 320px; gap:13px; }
    .products { grid-template-columns:repeat(2,minmax(0,1fr)); }
    main { padding:16px; }
}
@media(max-width:720px) {
    header { height:auto; padding:16px; flex-wrap:wrap; }
    .layout { grid-template-columns:1fr; }
    .cart { position:static; }
    .products { grid-template-columns:repeat(2,minmax(0,1fr)); }
    h1 { font-size:23px; }
}

/* SAGRAS_TOUCH_PRO_V1 */

/* Base optimizada para pantallas táctiles */
html {
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

body {
    -webkit-tap-highlight-color: transparent;
}

button, select, input, a {
    touch-action: manipulation;
}

button, select, input, a {
    outline-offset: 3px;
}

button:focus-visible, select:focus-visible,
input:focus-visible, a:focus-visible {
    outline: 3px solid #ed573f;
}

header {
    min-height: 82px;
    height: auto;
    padding: 16px 30px;
}

.brand {
    font-size: 25px;
    letter-spacing: -0.5px;
}

main {
    max-width: 1800px;
    padding: 28px;
}

.page-title {
    margin-bottom: 24px;
}

h1 {
    font-size: clamp(26px, 2vw, 34px);
    letter-spacing: -0.8px;
}

.layout {
    grid-template-columns: minmax(0, 1fr) 390px;
    gap: 22px;
}

.catalog, .cart {
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 5px 20px rgba(30, 45, 35, 0.045);
}

.search {
    min-height: 56px;
    padding: 16px;
    font-size: 17px;
    border-radius: 12px;
}

.categories {
    gap: 10px;
    margin: 18px 0 22px;
}

.chip {
    min-height: 48px;
    padding: 12px 18px;
    font-size: 15px;
    border-radius: 11px;
    transition: background .15s, border-color .15s;
}

.chip:active, .product:active {
    transform: scale(.98);
}

.products {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.product {
    min-height: 178px;
    padding: 18px;
    border-radius: 15px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    transition: border-color .15s, box-shadow .15s, transform .1s;
}

.product:hover {
    box-shadow: 0 5px 16px rgba(30, 45, 35, .08);
}

.product-icon {
    font-size: 31px;
    margin-bottom: 12px;
}

.product-name {
    font-size: 16px;
    line-height: 1.4;
}

.product-category {
    font-size: 13px;
    margin-top: 7px;
}

.product-price {
    font-size: 20px;
    margin-top: auto;
    padding-top: 15px;
}

.cart {
    position: sticky;
    top: 14px;
}

.cart-head {
    margin-bottom: 20px;
}

.cart-head h2 {
    font-size: 21px;
}

.count {
    padding: 8px 11px;
    border-radius: 10px;
}

label {
    font-size: 14px;
    margin: 18px 0 9px;
}

select {
    min-height: 54px;
    padding: 14px;
    font-size: 16px;
    border-radius: 11px;
}

.cart-items {
    max-height: min(42vh, 420px);
    min-height: 100px;
}

.empty {
    padding: 30px 12px;
    line-height: 1.6;
}

.cart-row {
    padding: 16px 0;
}

.cart-row-name {
    font-size: 15px;
    line-height: 1.4;
}

.cart-row-subtotal {
    font-size: 15px;
}

.qty {
    gap: 14px;
}

.qty button {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    font-size: 25px;
    font-weight: 700;
}

.qty button:disabled {
    opacity: .45;
}

.qty strong {
    min-width: 22px;
    text-align: center;
    font-size: 17px;
}

.remove {
    min-height: 44px;
    padding: 8px 10px;
    font-size: 14px;
}

.total {
    margin-top: 18px;
    padding-top: 20px;
}

.total-row {
    gap: 12px;
}

.total-value {
    font-size: 32px;
    white-space: nowrap;
}

.submit {
    min-height: 60px;
    padding: 17px;
    font-size: 17px;
    border-radius: 13px;
    transition: background .15s, transform .1s;
}

.submit:not(:disabled):active {
    transform: scale(.98);
}

.submit:disabled {
    opacity: .7;
}

.alert {
    font-size: 15px;
    line-height: 1.5;
}

.note {
    font-size: 12px;
    line-height: 1.7;
}

/* Portátiles y pantallas medianas */
@media (max-width: 1200px) {
    main {
        padding: 20px;
    }

    .layout {
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 16px;
    }

    .catalog, .cart {
        padding: 17px;
    }

    .products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* Tablets en vertical y móviles */
@media (max-width: 760px) {
    header {
        padding: 15px 18px;
        gap: 14px;
    }

    .brand {
        font-size: 21px;
    }

    .header-right {
        gap: 10px;
        flex-wrap: wrap;
    }

    main {
        padding: 15px;
    }

    .layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .cart {
        position: static;
        order: -1;
    }

    .products {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .product {
        min-height: 160px;
        padding: 14px;
    }

    .product-name {
        font-size: 15px;
    }

    .total-value {
        font-size: 27px;
    }

    .cart-items {
        max-height: none;
    }
}

/* Evita controles diminutos en dispositivos táctiles */
@media (pointer: coarse) {
    .chip, .qty button, .remove, .submit {
        min-height: 48px;
    }

    .product {
        min-height: 170px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        transition-duration: .01ms !important;
        animation-duration: .01ms !important;
    }
}

</style>
</head>
<body>
<header>
    <a class="link brand" href="<?= site_url('mozo') ?>"><span>♨</span> Sagras POS</a>
    <div class="header-right">
        <span class="small">Atiende: <strong><?= esc($nombre) ?></strong></span>
        <a class="logout" href="<?= site_url('logout') ?>">Salir</a>
    </div>
</header>

<main>
    <div class="page-title">
        <div>
            <h1>Terminal de ventas</h1>
            <div class="muted">Selecciona productos y registra el pedido.</div>
        </div>
        <a class="link" href="<?= site_url('mesas') ?>">← Plano de mesas</a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <div class="layout">
        <section class="catalog">
            <input class="search" id="search" type="search"
                placeholder="Buscar producto..." autocomplete="off"
                aria-label="Buscar producto">

            <div class="categories" id="categories">
                <button type="button" class="chip active" data-category="all">Todos</button>
                <?php foreach ($categorias as $categoria): ?>
                    <button type="button" class="chip"
                        data-category="<?= esc($categoria['id_categoria']) ?>">
                        <?= esc($categoria['nombre']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="products" id="products">
                <?php foreach ($productos as $producto): ?>
                    <button type="button" class="product"
                        data-id="<?= (int)$producto['id_producto'] ?>"
                        data-name="<?= esc($producto['nombre'], 'attr') ?>"
                        data-price="<?= esc($producto['precio'], 'attr') ?>"
                        data-category="<?= (int)$producto['id_categoria'] ?>">
                        <div class="product-icon">🍽️</div>
                        <div class="product-name"><?= esc($producto['nombre']) ?></div>
                        <div class="product-category"><?= esc($producto['categoria_nombre']) ?></div>
                        <div class="product-price">S/ <?= number_format((float)$producto['precio'], 2) ?></div>
                    </button>
                <?php endforeach; ?>
            </div>

            <?php if (empty($productos)): ?>
                <div class="empty">No hay productos disponibles. Registra productos en el catálogo.</div>
            <?php endif; ?>
        </section>

        <aside class="cart">
            <div class="cart-head">
                <h2>Pedido actual</h2>
                <span class="count" id="item-count">0 productos</span>
            </div>

            <form id="pos-form" method="post" action="<?= site_url('pos/registrar') ?>">
                <?= csrf_field() ?>

                <label for="mesa">Mesa de atención</label>
                <select id="mesa" name="id_mesa" required>
                    <option value="">Selecciona una mesa libre</option>
                    <?php foreach ($mesas as $mesa): ?>
                        <option value="<?= (int)$mesa['id_mesa'] ?>"
                            <?= isset($mesaSeleccionada)
                                && $mesaSeleccionada === (int)$mesa['id_mesa']
                                ? 'selected' : '' ?>>
                            Mesa <?= (int)$mesa['numero'] ?> ·
                            <?= $mesa['nivel'] === 'primer_nivel' ? 'Primer nivel' : 'Segundo nivel' ?>
                            · <?= (int)$mesa['capacidad'] ?> personas
                        </option>
                    <?php endforeach; ?>
                </select>

                <div id="cart-items" class="cart-items">
                    <div class="empty">Agrega productos tocando una tarjeta del catálogo.</div>
                </div>

                <div id="cart-inputs"></div>

                <div class="total">
                    <div style="padding:12px;margin-bottom:14px;border:1px solid #E6DECF;border-radius:12px;background:#F5F0E6;color:#173B2F;font-size:13px;font-weight:650">
                        Los precios incluyen IGV (18%)
                    </div>
                    <div style="display:grid;gap:10px;margin-bottom:14px">
                        <div style="display:flex;justify-content:space-between;gap:12px">
                            <span class="muted">Subtotal (Base):</span>
                            <strong id="base-total">S/ 0.00</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px">
                            <span class="muted">IGV incluido (18%):</span>
                            <strong id="igv-total">S/ 0.00</strong>
                        </div>
                    </div>
                    <div class="total-row">
                        <strong>TOTAL:</strong>
                        <span class="total-value" id="total">S/ 0.00</span>
                    </div>
                    <button type="submit" class="submit" id="submit" disabled>
                        ➤ ENVIAR A COCINA
                    </button>
                    <p class="note">
                        El total definitivo se calcula en el servidor con los precios de la base de datos.
                        El registro crea el pedido y su preparación; todavía no realiza un cobro.
                    </p>
                </div>
            </form>
        </aside>
    </div>
</main>

<script>
(() => {
    const cart = new Map();
    const productButtons = [...document.querySelectorAll('.product')];
    const search = document.getElementById('search');
    const categories = document.getElementById('categories');
    const cartItems = document.getElementById('cart-items');
    const cartInputs = document.getElementById('cart-inputs');
    const totalElement = document.getElementById('total');
    const baseElement = document.getElementById('base-total');
    const igvElement = document.getElementById('igv-total');
    const countElement = document.getElementById('item-count');
    const submitButton = document.getElementById('submit');
    const form = document.getElementById('pos-form');
    const mesaSelect = document.getElementById('mesa');
    let selectedCategory = 'all';
    let enviando = false;

    const money = value => 'S/ ' + value.toLocaleString('es-PE', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });

    function filterProducts() {
        const term = search.value.trim().toLocaleLowerCase('es');
        productButtons.forEach(button => {
            const matchesText = button.dataset.name.toLocaleLowerCase('es').includes(term);
            const matchesCategory = selectedCategory === 'all'
                || button.dataset.category === selectedCategory;
            button.hidden = !(matchesText && matchesCategory);
        });
    }

    categories.addEventListener('click', event => {
        const button = event.target.closest('[data-category]');
        if (!button) return;
        selectedCategory = button.dataset.category;
        categories.querySelectorAll('.chip').forEach(chip => chip.classList.remove('active'));
        button.classList.add('active');
        filterProducts();
    });

    mesaSelect.addEventListener('change', () => {
        submitButton.disabled = cart.size === 0
            || !mesaSelect.value || enviando;
    });

    search.addEventListener('input', filterProducts);

    productButtons.forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const existing = cart.get(id);
            if (existing) {
                if (existing.qty >= 20) return;
                existing.qty++;
            } else {
                cart.set(id, {
                    id,
                    name: button.dataset.name,
                    price: Number(button.dataset.price),
                    qty: 1
                });
            }
            renderCart();
        });
    });

    function renderCart() {
        cartItems.replaceChildren();
        cartInputs.replaceChildren();

        let total = 0;
        let units = 0;

        if (cart.size === 0) {
            const empty = document.createElement('div');
            empty.className = 'empty';
            empty.textContent = 'Agrega productos tocando una tarjeta del catálogo.';
            cartItems.appendChild(empty);
        }

        cart.forEach(item => {
            const subtotal = item.price * item.qty;
            total += subtotal;
            units += item.qty;

            const row = document.createElement('div');
            row.className = 'cart-row';

            const top = document.createElement('div');
            top.className = 'cart-row-top';
            const name = document.createElement('div');
            name.className = 'cart-row-name';
            name.textContent = item.name;
            const amount = document.createElement('div');
            amount.className = 'cart-row-subtotal';
            amount.textContent = money(subtotal);
            top.append(name, amount);

            const bottom = document.createElement('div');
            bottom.className = 'cart-row-bottom';
            const controls = document.createElement('div');
            controls.className = 'qty';

            const minus = document.createElement('button');
            minus.type = 'button';
            minus.textContent = '−';
            minus.setAttribute('aria-label', 'Reducir cantidad');
            minus.addEventListener('click', () => {
                if (item.qty <= 1) cart.delete(item.id);
                else item.qty--;
                renderCart();
            });

            const quantity = document.createElement('strong');
            quantity.textContent = item.qty;

            const plus = document.createElement('button');
            plus.type = 'button';
            plus.textContent = '+';
            plus.setAttribute('aria-label', 'Aumentar cantidad');
            plus.disabled = item.qty >= 20;
            plus.addEventListener('click', () => {
                if (item.qty < 20) item.qty++;
                renderCart();
            });

            controls.append(minus, quantity, plus);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove';
            remove.textContent = 'Quitar';
            remove.addEventListener('click', () => {
                cart.delete(item.id);
                renderCart();
            });

            bottom.append(controls, remove);
            row.append(top, bottom);
            cartItems.appendChild(row);

            const productInput = document.createElement('input');
            productInput.type = 'hidden';
            productInput.name = 'productos[]';
            productInput.value = item.id;

            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = 'cantidades[]';
            quantityInput.value = item.qty;

            cartInputs.append(productInput, quantityInput);
        });

        // Los precios del catálogo se consideran precios finales con IGV incluido.
        const base = Math.round((total / 1.18 + Number.EPSILON) * 100) / 100;
        const igv = Math.round((total - base + Number.EPSILON) * 100) / 100;

        totalElement.textContent = money(total);
        baseElement.textContent = money(base);
        igvElement.textContent = money(igv);
        countElement.textContent = units + (units === 1 ? ' producto' : ' productos');
        submitButton.disabled = cart.size === 0 || !mesaSelect.value || enviando;
    }

    form.addEventListener('submit', event => {
        if (enviando) {
            event.preventDefault();
            return;
        }
        if (cart.size === 0) {
            event.preventDefault();
            alert('Agrega al menos un producto.');
            return;
        }
        if (!mesaSelect.value) {
            event.preventDefault();
            alert('Selecciona una mesa.');
            return;
        }

        enviando = true;
        submitButton.disabled = true;
        submitButton.textContent = 'ENVIANDO PEDIDO...';
    });
})();
</script>
</body>
</html>
