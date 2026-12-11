<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caja | Sagras Restaurant</title>

    <style>
        :root {
            --verde: #173B2F;
            --verde-claro: #315B45;
            --crema: #F5F0E6;
            --dorado: #C5A15B;
            --borde: #E6DECF;
            --blanco: #FFFFFF;
            --texto: #26352D;
            --rojo: #A83232;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--crema);
            color: var(--texto);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI",
                         sans-serif;
        }

        header {
            background: var(--verde);
            color: white;
            padding: 24px 5%;
        }

        header h1 {
            margin: 0 0 6px;
            font-size: 25px;
        }

        header p {
            margin: 0;
            color: #E4EBDD;
        }

        main {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .acciones {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .boton {
            display: inline-block;
            padding: 11px 16px;
            border: 0;
            border-radius: 8px;
            background: var(--verde);
            color: white;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .resumen {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .tarjeta, .panel {
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 14px;
            padding: 22px;
        }

        .etiqueta {
            color: #69766D;
            font-size: 13px;
        }

        .valor {
            display: block;
            margin-top: 8px;
            color: var(--verde);
            font-size: 27px;
            font-weight: 750;
        }

        .panel h2 {
            margin-top: 0;
            color: var(--verde);
        }

        .mensaje {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .exito {
            background: #E3F2E5;
            color: #20552B;
        }

        .error {
            background: #FBE8E6;
            color: var(--rojo);
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid var(--borde);
        }

        th {
            color: var(--verde);
            background: #FAF8F2;
            font-size: 13px;
        }

        .importe {
            font-weight: 750;
            white-space: nowrap;
        }

        .form-cobro {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        select {
            padding: 10px;
            border: 1px solid var(--borde);
            border-radius: 7px;
            background: white;
        }

        .boton-cobrar {
            padding: 10px 13px;
            background: var(--verde-claro);
            color: white;
            border: 0;
            border-radius: 7px;
            font-weight: 650;
            cursor: pointer;
        }

        .vacio {
            padding: 28px 10px;
            text-align: center;
            color: #69766D;
        }

        @media (max-width: 650px) {
            .resumen {
                grid-template-columns: 1fr;
            }

            main {
                padding: 0 12px;
                margin-top: 18px;
            }

            .tarjeta, .panel {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Caja y cobros</h1>
        <p>Sagras Restaurant · Sesión de <?= esc($nombre ?? 'usuario') ?></p>
    </header>

    <main>
        <div class="acciones">
            <a class="boton" href="<?= site_url('admin') ?>">← Volver al dashboard</a>
            <a class="boton" href="<?= site_url('reportes/ventas.csv') ?>">
                Exportar ventas cobradas
            </a>
            <a class="boton" href="<?= site_url('logout') ?>">
                Cerrar sesión
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="mensaje exito">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mensaje error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="resumen">
            <div class="tarjeta">
                <span class="etiqueta">Pedidos pendientes de cobro</span>
                <span class="valor">
                    <?= number_format((int) ($resumen['cantidad'] ?? 0)) ?>
                </span>
            </div>

            <div class="tarjeta">
                <span class="etiqueta">Importe pendiente de cobro</span>
                <span class="valor">
                    S/ <?= number_format((float) ($resumen['importe'] ?? 0), 2) ?>
                </span>
            </div>
        </section>

        <section class="panel">
            <h2>Pedidos por cobrar</h2>
            <p class="etiqueta">
                Confirma el pedido y selecciona el método utilizado por el cliente.
                El importe se toma de la base de datos.
            </p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Fecha</th>
                            <th>Mesa</th>
                            <th>Mozo</th>
                            <th>Estado</th>
                            <th>Importe</th>
                            <th>Registrar cobro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pedidos)): ?>
                            <tr>
                                <td colspan="7" class="vacio">
                                    No hay pedidos pendientes de cobro.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td>#<?= (int) $pedido['id_pedido'] ?></td>
                                    <td>
                                        <?= esc(date(
                                            'd/m/Y H:i',
                                            strtotime($pedido['fecha'])
                                        )) ?>
                                    </td>
                                    <td><?= esc($pedido['mesa_numero']) ?></td>
                                    <td><?= esc($pedido['mozo']) ?></td>
                                    <td><?= esc(ucfirst(str_replace(
                                        '_',
                                        ' ',
                                        $pedido['estado']
                                    ))) ?></td>
                                    <td class="importe">
                                        S/ <?= number_format(
                                            (float) $pedido['total'],
                                            2
                                        ) ?>
                                    </td>
                                    <td>
                                        <form
                                            class="form-cobro"
                                            method="post"
                                            action="<?= site_url(
                                                'caja/cobrar/' .
                                                (int) $pedido['id_pedido']
                                            ) ?>"
                                            onsubmit="return confirm(
                                                '¿Confirmas que recibiste el pago de este pedido?'
                                            );"
                                        >
                                            <?= csrf_field() ?>

                                            <select name="metodo" required>
                                                <option value="efectivo">Efectivo</option>
                                                <option value="yape">Yape</option>
                                                <option value="plin">Plin</option>
                                                <option value="tarjeta">Tarjeta</option>
                                                <option value="otro">Otro</option>
                                            </select>

                                            <button
                                                class="boton-cobrar"
                                                type="submit"
                                            >
                                                Cobrar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel" style="margin-top: 22px;">
            <h2>Últimas ventas cobradas</h2>
            <p class="etiqueta">
                Consulta e imprime nuevamente las boletas de los últimos
                10 pagos registrados.
            </p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Fecha de pago</th>
                            <th>Mesa</th>
                            <th>Mozo</th>
                            <th>Método</th>
                            <th>Importe pagado</th>
                            <th>Boleta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ventasCobradas)): ?>
                            <tr>
                                <td colspan="7" class="vacio">
                                    Todavía no hay ventas cobradas.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($ventasCobradas as $venta): ?>
                                <tr>
                                    <td>#<?= (int) $venta['id_pedido'] ?></td>
                                    <td>
                                        <?= esc(date(
                                            'd/m/Y H:i',
                                            strtotime($venta['fecha_pago'])
                                        )) ?>
                                    </td>
                                    <td><?= esc($venta['mesa_numero']) ?></td>
                                    <td><?= esc($venta['mozo']) ?></td>
                                    <td><?= esc(ucfirst($venta['metodo'])) ?></td>
                                    <td class="importe">
                                        S/ <?= number_format(
                                            (float) $venta['monto'],
                                            2
                                        ) ?>
                                    </td>
                                    <td>
                                        <a
                                            class="boton"
                                            href="<?= site_url(
                                                'caja/boleta/' .
                                                (int) $venta['id_pedido']
                                            ) ?>"
                                            target="_blank"
                                            rel="noopener"
                                        >
                                            Ver boleta / Imprimir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>
