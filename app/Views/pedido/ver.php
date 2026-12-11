<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $estado = $pedido['estado'] ?? 'pendiente';

    $estados = [
        'pendiente'      => ['Pendiente', 'warning'],
        'en_preparacion' => ['En preparación', 'info'],
        'listo'           => ['Listo', 'primary'],
        'entregado'       => ['Entregado', 'success'],
        'cancelado'       => ['Cancelado', 'secondary'],
    ];

    [$estadoTexto, $estadoColor] = $estados[$estado]
        ?? [ucfirst(str_replace('_', ' ', $estado)), 'secondary'];

    $unidades = 0;
    foreach ($detalles as $detalle) {
        $unidades += (int) ($detalle['cantidad'] ?? 0);
    }
?>

<style>
.pedido-detalle {
    --sagras-green: #173B2F;
    --sagras-ink: #173B2F;
    --sagras-muted: #756F62;
    color: var(--sagras-ink);
    padding-bottom: 30px;
}
.pedido-detalle .pd-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}
.pedido-detalle .pd-eyebrow {
    color: var(--sagras-muted);
    font-size: .9rem;
    margin-bottom: 5px;
}
.pedido-detalle .pd-title {
    font-weight: 800;
    letter-spacing: -.8px;
    margin: 0;
}
.pedido-detalle .pd-card {
    height: 100%;
    background: #fff;
    border: 1px solid #E6DECF;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(25, 45, 32, .045);
}
.pedido-detalle .pd-card-header {
    padding: 20px 22px;
    border-bottom: 1px solid #E6DECF;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}
.pedido-detalle .pd-card-header h2 {
    font-size: 1.05rem;
    font-weight: 750;
    margin: 0;
}
.pedido-detalle .pd-card-body {
    padding: 22px;
}
.pedido-detalle .pd-label {
    font-size: .83rem;
    color: var(--sagras-muted);
    margin-bottom: 5px;
}
.pedido-detalle .pd-value {
    font-weight: 700;
    overflow-wrap: anywhere;
}
.pedido-detalle .pd-info {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 16px;
}
.pedido-detalle .pd-info-item {
    min-width: 0;
}
.pedido-detalle .pd-total {
    margin-top: 24px;
    padding: 20px;
    background: #F5F0E6;
    border: 1px solid #D9C69B;
    border-radius: 14px;
}
.pedido-detalle .pd-total-label {
    color: #315B45;
    font-size: .92rem;
}
.pedido-detalle .pd-total-value {
    color: var(--sagras-green);
    font-size: clamp(1.8rem, 3vw, 2.35rem);
    font-weight: 850;
    letter-spacing: -1px;
}
.pedido-detalle .pd-table-wrap {
    overflow-x: auto;
}
.pedido-detalle .pd-table {
    width: 100%;
    min-width: 540px;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
}
.pedido-detalle .pd-table th {
    background: #F5F0E6;
    color: #657168;
    font-size: .78rem;
    text-transform: uppercase;
    letter-spacing: .45px;
    white-space: nowrap;
    padding: 15px 18px;
    border-bottom: 1px solid #E6DECF;
}
.pedido-detalle .pd-table td {
    padding: 18px;
    vertical-align: middle;
    border-bottom: 1px solid #E6DECF;
}
.pedido-detalle .pd-table tbody tr:last-child td {
    border-bottom: 0;
}
.pedido-detalle .pd-product-name {
    font-weight: 700;
}
.pedido-detalle .pd-qty {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    min-height: 36px;
    padding: 5px 10px;
    background: #F5F0E6;
    border-radius: 9px;
    font-weight: 750;
}
.pedido-detalle .pd-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 24px;
}
.pedido-detalle .pd-actions .btn {
    min-height: 46px;
    padding: 11px 18px;
    border-radius: 11px;
    font-weight: 700;
}
.pedido-detalle .pd-btn-primary {
    background: var(--sagras-green);
    color: white;
    border: 1px solid var(--sagras-green);
}
.pedido-detalle .pd-btn-primary:hover {
    background: #102B22;
    color: white;
}
.pedido-detalle .pd-empty {
    padding: 35px 20px;
    text-align: center;
    color: var(--sagras-muted);
}
@media (max-width: 767px) {
    .pedido-detalle .pd-card-header,
    .pedido-detalle .pd-card-body {
        padding: 17px;
    }
    .pedido-detalle .pd-info {
        gap: 18px 12px;
    }
    .pedido-detalle .pd-actions {
        display: grid;
        grid-template-columns: 1fr;
    }
    .pedido-detalle .pd-actions .btn {
        width: 100%;
        min-height: 50px;
    }
}
@media print {
    @page {
        size: A4;
        margin: 14mm;
    }
    body * {
        visibility: hidden !important;
    }
    #pedido-imprimible,
    #pedido-imprimible * {
        visibility: visible !important;
    }
    #pedido-imprimible {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        color: #222 !important;
        padding: 0 !important;
    }
    #pedido-imprimible .pd-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        break-inside: avoid;
    }
    #pedido-imprimible .pd-card-header,
    #pedido-imprimible .pd-table th {
        background: #f3f3f3 !important;
        color: #222 !important;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
    #pedido-imprimible .pd-total {
        background: #f5f5f5 !important;
        border-color: #ddd !important;
    }
    .pd-no-print {
        display: none !important;
    }
}
</style>

<div class="pedido-detalle">
    <div class="pd-header pd-no-print">
        <div>
            <div class="pd-eyebrow">Sagras Restaurant / Gestión de pedidos</div>
            <h1 class="pd-title">Pedido #<?= (int) $pedido['id_pedido'] ?></h1>
            <p class="text-secondary mb-0 mt-2">
                Consulta los productos, la atención y el importe del pedido.
            </p>
        </div>

        <span class="badge rounded-pill text-bg-<?= esc($estadoColor) ?> px-3 py-2 fs-6">
            <?= esc($estadoTexto) ?>
        </span>
    </div>

    <div id="pedido-imprimible">
        <div class="d-none d-print-block mb-4">
            <h1 class="h3 fw-bold">SAGRAS RESTAURANT</h1>
            <p class="mb-1">Detalle del pedido #<?= (int) $pedido['id_pedido'] ?></p>
            <hr>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-4">
                <section class="pd-card">
                    <div class="pd-card-header">
                        <h2>Información del pedido</h2>
                        <span class="badge rounded-pill text-bg-<?= esc($estadoColor) ?>">
                            <?= esc($estadoTexto) ?>
                        </span>
                    </div>

                    <div class="pd-card-body">
                        <div class="pd-info">
                            <div class="pd-info-item">
                                <div class="pd-label">Mesa</div>
                                <div class="pd-value">
                                    Mesa <?= esc($pedido['mesa_numero'] ?? '—') ?>
                                </div>
                            </div>

                            <div class="pd-info-item">
                                <div class="pd-label">Mozo responsable</div>
                                <div class="pd-value">
                                    <?= esc($pedido['mozo'] ?? '—') ?>
                                </div>
                            </div>

                            <div class="pd-info-item">
                                <div class="pd-label">Fecha y hora</div>
                                <div class="pd-value">
                                    <?= esc($pedido['fecha'] ?? '—') ?>
                                </div>
                            </div>

                            <div class="pd-info-item">
                                <div class="pd-label">Unidades solicitadas</div>
                                <div class="pd-value"><?= $unidades ?></div>
                            </div>
                        </div>

                        <div class="pd-total">
                            <div class="pd-total-label">Total del pedido</div>
                            <div class="pd-total-value">
                                S/ <?= number_format((float) $pedido['total'], 2) ?>
                            </div>
                            <div class="small text-secondary mt-1">
                                Importe registrado en el sistema
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-12 col-lg-8">
                <section class="pd-card">
                    <div class="pd-card-header">
                        <h2>Productos solicitados</h2>
                        <span class="badge rounded-pill text-bg-light border">
                            <?= count($detalles) ?> productos
                        </span>
                    </div>

                    <?php if (empty($detalles)): ?>
                        <div class="pd-empty">
                            <p class="mb-0">Este pedido no tiene productos registrados.</p>
                        </div>
                    <?php else: ?>
                        <div class="pd-table-wrap">
                            <table class="pd-table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th class="text-center">Cant.</th>
                                        <th class="text-end">Precio unit.</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($detalles as $d): ?>
                                        <tr>
                                            <td>
                                                <div class="pd-product-name">
                                                    <?= esc($d['producto_nombre'] ?? 'Producto') ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="pd-qty">
                                                    <?= (int) $d['cantidad'] ?>
                                                </span>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                S/ <?= number_format((float) $d['precio_unitario'], 2) ?>
                                            </td>
                                            <td class="text-end text-nowrap fw-bold">
                                                S/ <?= number_format((float) $d['subtotal'], 2) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">
                                            TOTAL
                                        </td>
                                        <td class="text-end fw-bold text-success text-nowrap">
                                            S/ <?= number_format((float) $pedido['total'], 2) ?>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </div>

    <div class="pd-actions pd-no-print">
        <a href="<?= site_url('pedidos') ?>" class="btn btn-outline-secondary">
            &larr; Volver a pedidos
        </a>

        <button type="button" class="btn pd-btn-primary" onclick="window.print()">
            Imprimir detalle
        </button>

        <?php if (!in_array($estado, ['entregado', 'cancelado'], true)): ?>
            <a href="<?= site_url('pedidos/editar/' . (int) $pedido['id_pedido']) ?>"
               class="btn btn-outline-warning">
                Editar pedido
            </a>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
