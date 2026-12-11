<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titulo) ?> | Sagras Restaurant</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #F5F0E6;
            color: #173B2F;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        header {
            display: flex; justify-content: space-between; align-items: center;
            gap: 16px; padding: 20px 5%; background: #fff;
            border-bottom: 1px solid #E6DECF;
        }
        .brand { font-size: 22px; font-weight: 800; }
        .brand span { color: #C5A15B; }
        a { color: inherit; text-decoration: none; }
        .button {
            display: inline-block; padding: 11px 16px; border-radius: 9px;
            background: #C5A15B; color: white; font-weight: 700;
        }
        main { max-width: 1120px; margin: 35px auto; padding: 0 22px 45px; }
        .intro, .floor {
            background: #fff; border: 1px solid #E6DECF;
            border-radius: 17px; padding: 25px; margin-bottom: 22px;
        }
        h1 { margin: 0 0 8px; font-size: 30px; }
        h2 { font-size: 20px; margin: 0 0 20px; }
        .muted { color: #78827c; }
        .stats { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 18px; }
        .stat { padding: 9px 13px; background: #F5F0E6; border-radius: 9px; }
        .legend { display: flex; gap: 15px; flex-wrap: wrap; margin-top: 15px; }
        .legend span { display: inline-flex; align-items: center; gap: 7px; }
        .dot { width: 11px; height: 11px; display: inline-block; border-radius: 50%; }
        .free-dot { background: #315B45; }
        .busy-dot { background: #e65a4f; }
        .reserved-dot { background: #e8a52c; }
        .tables {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        .table-card {
            min-height: 145px; padding: 17px; border-radius: 14px;
            display: flex; flex-direction: column; justify-content: space-between;
            border: 1px solid transparent;
        }
        .libre { background: #EAF1E8; border-color: #C8D8C8; }
        .ocupada { background: #fff0ed; border-color: #f2c1b8; }
        .reservada { background: #fff6df; border-color: #f0d99a; }
        .table-top { display: flex; justify-content: space-between; align-items: center; }
        .table-number { font-size: 25px; font-weight: 800; }
        .chair { font-size: 23px; }
        .status { font-weight: 700; text-transform: capitalize; font-size: 14px; }
        .capacity { font-size: 13px; margin-top: 5px; }
        .table-action { font-size: 13px; font-weight: 700; margin-top: 12px; }
        .flash-message {
            padding: 15px 18px; margin-bottom: 20px; border-radius: 12px;
            font-weight: 700; line-height: 1.5; border: 1px solid transparent;
        }
        .flash-success { background: #EAF5EC; color: #205C35; border-color: #B9DCC1; }
        .flash-error { background: #FFF0ED; color: #8A2E24; border-color: #F2C1B8; }
        @media (max-width: 700px) {
            .tables { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            header { padding: 17px; }
            h1 { font-size: 25px; }
        }
        @media (max-width: 380px) {
            .tables { grid-template-columns: 1fr 1fr; gap: 8px; }
            .table-card { padding: 12px; }
        }
    </style>
</head>
<body>
<header>
    <a class="brand" href="<?= site_url('mozo') ?>"><span>♨</span> Sagras Restaurant</a>
    <a class="button" href="<?= site_url('logout') ?>">Cerrar sesión</a>
</header>

<main>
    <?php if ($mensaje = session()->getFlashdata('success')): ?>
        <div class="flash-message flash-success" role="status" aria-live="polite">
            ✓ <?= esc($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if ($mensaje = session()->getFlashdata('error')): ?>
        <div class="flash-message flash-error" role="alert" aria-live="assertive">
            ⚠ <?= esc($mensaje) ?>
        </div>
    <?php endif; ?>

    <section class="intro">
        <p class="muted">Operaciones del restaurante</p>
        <h1>Plano de mesas</h1>
        <p class="muted">Selecciona una mesa para continuar con la atención.</p>

        <?php
            $todas = array_merge($mesasPrimerNivel, $mesasSegundoNivel);
            $libres = count(array_filter($todas, fn($m) => $m['estado'] === 'libre'));
            $ocupadas = count(array_filter($todas, fn($m) => $m['estado'] === 'ocupada'));
            $reservadas = count(array_filter($todas, fn($m) => $m['estado'] === 'reservada'));
        ?>
        <div class="stats">
            <span class="stat">Total: <strong><?= count($todas) ?></strong></span>
            <span class="stat">Libres: <strong><?= $libres ?></strong></span>
            <span class="stat">Ocupadas: <strong><?= $ocupadas ?></strong></span>
            <span class="stat">Reservadas: <strong><?= $reservadas ?></strong></span>
        </div>
        <div class="legend">
            <span><i class="dot free-dot"></i> Libre</span>
            <span><i class="dot busy-dot"></i> Ocupada</span>
            <span><i class="dot reserved-dot"></i> Reservada</span>
        </div>
    </section>

    <?php foreach ([
        'Primer nivel' => $mesasPrimerNivel,
        'Segundo nivel' => $mesasSegundoNivel,
    ] as $nivel => $mesas): ?>
        <section class="floor">
            <h2><?= esc($nivel) ?></h2>
            <?php if (empty($mesas)): ?>
                <p class="muted">No hay mesas registradas en este nivel.</p>
            <?php else: ?>
                <div class="tables">
                    <?php foreach ($mesas as $mesa): ?>
                        <?php
                            $estado = $mesa['estado'];
                            $clase = $estado === 'libre' ? 'libre'
                                : ($estado === 'ocupada' ? 'ocupada' : 'reservada');
                        ?>
                        <article class="table-card <?= esc($clase) ?>">
                            <div>
                                <div class="table-top">
                                    <span class="table-number">Mesa <?= esc($mesa['numero']) ?></span>
                                    <span class="chair">🪑</span>
                                </div>
                                <div class="capacity">👥 Capacidad: <?= esc($mesa['capacidad']) ?> personas</div>
                            </div>
                            <div>
                                <div class="status"><?= esc(ucfirst($estado)) ?></div>
                                <?php if ($estado === 'libre'): ?>
                                    <a class="table-action" href="<?= site_url('pos') . '?id_mesa=' . (int)$mesa['id_mesa'] ?>">Crear pedido →</a>
                                <?php else: ?>
                                    <div class="table-action">Atención requerida</div>
                                    <form method="post"
                                          action="<?= site_url('mesas/liberar/' . (int) $mesa['id_mesa']) ?>"
                                          onsubmit="return confirm('¿Confirmas liberar la Mesa <?= (int) $mesa['numero'] ?>? Verificaremos que no tenga pedidos activos sin pagar.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="table-action">
                                            Liberar mesa
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>
</body>
</html>
