<?php
$esGerencia = in_array($rol ?? '', ['gerente', 'administrador'], true);
$ventas = $ventasDiarias ?? [];
$maxVenta = max(array_merge([0], array_map(
    static fn($v) => (float) $v['total'],
    $ventas
)));
$dinero = static fn($n) => 'S/ ' . number_format((float) $n, 2, '.', ',');
$estadoTexto = [
    'pendiente' => 'Pendiente',
    'en_preparacion' => 'En preparación',
    'listo' => 'Listo',
    'entregado' => 'Entregado',
    'cancelado' => 'Cancelado',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($titulo ?? 'Dashboard') ?> | Sagras Restaurant</title>
<style>
:root{--g:#173B2F;--g2:#315B45;--cream:#F5F0E6;--gold:#C5A15B;--border:#E6DECF;--ink:#26352D;--muted:#7C817B;--red:#EE5030}
*{box-sizing:border-box}body{margin:0;background:#FFF8F2;color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
header{background:var(--g);color:white;padding:17px 4%;display:flex;align-items:center;justify-content:space-between;gap:16px}
.brand{font-size:20px;font-weight:850;letter-spacing:.2px}.brand small{display:block;color:#E4C994;font-size:10px;letter-spacing:2px;margin-top:5px}
.header-right{display:flex;align-items:center;gap:14px;flex-wrap:wrap}.header-right a{color:white;text-decoration:none;font-size:13px}
main{max-width:1600px;margin:auto;padding:25px 3% 40px}.intro{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:22px}
h1{font-size:27px;color:var(--g);margin:3px 0 6px}.muted{font-size:12px;color:var(--muted)}.role{display:inline-block;border-radius:20px;background:#E2EEE6;color:var(--g);font-weight:700;font-size:11px;padding:7px 10px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin-bottom:20px}
.stat{background:white;border:1px solid var(--border);border-radius:15px;padding:19px;box-shadow:0 4px 12px #3C291008}.stat-label{font-size:12px;color:var(--muted);margin-bottom:11px}.stat-value{font-size:27px;font-weight:850;color:var(--g)}.stat-note{font-size:11px;color:var(--muted);margin-top:8px}
.panels{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:17px;margin-bottom:18px}
.panel{background:white;border:1px solid #F0E7DD;border-radius:17px;padding:22px;box-shadow:0 5px 15px #4C2D1010;min-width:0}
.panel-title{font-size:20px;font-weight:850;color:#202722;margin:0 0 5px}.panel-sub{font-size:12px;color:var(--muted);margin-bottom:18px}
.accent{border-left:4px solid var(--gold);padding-left:12px}
.filters{display:flex;gap:8px;flex-wrap:wrap;align-items:end;margin-bottom:12px}.filters label{font-size:11px;color:var(--muted);display:block;margin-bottom:5px}.filters input{padding:8px;border:1px solid var(--border);border-radius:8px;font:inherit;font-size:12px;max-width:155px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;background:var(--g);color:white;text-decoration:none;border:0;border-radius:9px;padding:10px 13px;font-size:12px;font-weight:750;cursor:pointer}.btn.light{background:#fff;color:var(--g);border:1px solid var(--border)}
.chart{height:280px;display:flex;align-items:stretch;gap:8px;padding-top:14px;border-bottom:1px solid var(--border);position:relative}
.chart:before,.chart:after{content:"";position:absolute;left:0;right:0;border-top:1px dashed #E9E1D8;pointer-events:none}.chart:before{top:25%}.chart:after{top:50%}
.bar-item{flex:1;min-width:0;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:8px;z-index:1}
.bar-value{font-size:10px;color:#77695E;white-space:nowrap;max-width:100%;overflow:hidden;text-overflow:ellipsis}
.bar{width:min(100%,62px);min-height:4px;border-radius:9px 9px 0 0;background:linear-gradient(180deg,#F04A2A 0%,#F8A46C 45%,#4E9B86 100%);transition:height .2s}
.bar-label{font-size:11px;color:#6D6258;padding:8px 0;white-space:nowrap}
.note{margin-top:15px;padding:13px;border-radius:12px;background:#FAF8F6;font-size:11px;color:#77695E}
.rank-list{display:flex;flex-direction:column;gap:12px}.rank-card{border:1.5px solid #FFD9CF;border-radius:14px;padding:14px 15px}
.rank-top{display:grid;grid-template-columns:52px minmax(0,1fr) auto;gap:12px;align-items:center}
.rank-number{width:52px;height:52px;border-radius:14px;background:#F7F0E7;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-weight:850;color:var(--g)}
.rank-number.first{background:#FFD400;color:#573C00}.rank-number.second{background:#D8D8D8;color:#383838}.rank-number.third{background:#C98539;color:white}
.rank-name{font-weight:800;font-size:14px;overflow-wrap:anywhere}.rank-meta{font-size:11px;color:var(--muted);margin-top:6px}
.rank-score{text-align:right;font-size:11px;color:var(--muted)}.rank-score strong{display:block;font-size:25px;color:var(--g)}
.progress{height:8px;border:1px solid #F8D8CE;background:#FBF7F4;border-radius:10px;margin-top:12px;overflow:hidden}.progress span{display:block;height:100%;background:linear-gradient(90deg,#F04A2A,#F9A56B,#177D68);border-radius:10px}
.quick{background:white;border:1px solid #F0E7DD;border-radius:17px;padding:21px;box-shadow:0 5px 15px #4C2D1010;margin-bottom:18px}
.quick-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:11px;margin-top:16px}
.quick-link{display:flex;align-items:center;justify-content:space-between;gap:9px;min-height:62px;padding:12px;border:1.5px solid #C5D9CC;background:#FFFCF8;border-radius:12px;text-decoration:none;color:var(--ink);font-size:12px;font-weight:750}
.quick-link:hover{border-color:var(--g2);background:#F2F7F2}.quick-link small{display:block;color:var(--muted);font-size:10px;font-weight:500;margin-top:5px}.arrow{font-size:22px;color:var(--g2)}
.table-wrap{overflow-x:auto}table{width:100%;border-collapse:collapse;font-size:12px;white-space:nowrap}th,td{text-align:left;padding:13px 12px;border-bottom:1px solid #F0ECE4}th{color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.5px}
.pill{display:inline-block;border-radius:20px;padding:5px 8px;background:#F4EFE5;font-size:10px;font-weight:750}.pill.entregado,.pill.listo{background:#DFF3E4;color:#22663C}.pill.cancelado{background:#FBE4E1;color:#9C3329}.pill.en_preparacion{background:#FFF0CF;color:#805A08}
.empty{text-align:center;color:var(--muted);padding:25px;font-size:12px}
@media(max-width:1050px){.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.panels{grid-template-columns:1fr}.quick-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:600px){main{padding:18px 4%}.panel{padding:15px}.stats{gap:9px}.stat{padding:13px}.stat-value{font-size:22px}.quick-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.rank-top{grid-template-columns:43px minmax(0,1fr) auto;gap:8px}.rank-number{width:43px;height:43px}.rank-score strong{font-size:21px}.chart{gap:3px}.bar-value{font-size:9px}}
</style>
</head>
<body>
<header>
  <div class="brand">SAGRAS RESTAURANT<small>GESTIÓN INTELIGENTE</small></div>
  <div class="header-right">
    <span>Hola, <?= esc($nombre ?? 'Usuario') ?></span>
    <span class="role"><?= esc(ucfirst($rol ?? '')) ?></span>
    <a href="<?= site_url('logout') ?>">Cerrar sesión ↗</a>
  </div>
</header>
<main>
  <div class="intro">
    <div><div class="muted">Panel de control / <?= $esGerencia ? 'Gerencia' : 'Operaciones' ?></div>
      <h1><?= esc($titulo ?? 'Dashboard') ?></h1>
      <div class="muted">Resumen operativo de Sagras Restaurant basado en registros del sistema.</div>
    </div>
  </div>

  <?php if ($esGerencia): ?>
  <section class="stats">
    <article class="stat"><div class="stat-label">Ingresos cobrados acumulados</div><div class="stat-value"><?= $dinero($ingresosCobrados ?? 0) ?></div><div class="stat-note">Suma real de pagos registrados</div></article>
    <article class="stat"><div class="stat-label">Ingresos cobrados hoy</div><div class="stat-value"><?= $dinero($ingresosHoy ?? 0) ?></div><div class="stat-note">Según fecha del pago</div></article>
    <article class="stat"><div class="stat-label">Pedidos de hoy</div><div class="stat-value"><?= (int) ($pedidosHoy ?? 0) ?></div><div class="stat-note"><?= (int) ($pedidosTotal ?? 0) ?> pedidos registrados en total</div></article>
    <article class="stat"><div class="stat-label">Mesas ocupadas</div><div class="stat-value"><?= (int) ($mesasOcupadas ?? 0) ?> / <?= (int) ($mesasTotal ?? 0) ?></div><div class="stat-note"><?= (int) ($mesasLibres ?? 0) ?> mesas libres</div></article>
  </section>

  <section class="panels">
    <article class="panel">
      <h2 class="panel-title accent">Ventas diarias</h2>
      <div class="panel-sub">Reporte de caja · Ingresos efectivamente cobrados</div>
      <form class="filters" method="get" action="<?= site_url('admin') ?>">
        <div><label for="desde">Desde</label><input type="date" id="desde" name="desde" required value="<?= esc($desde ?? '') ?>"></div>
        <div><label for="hasta">Hasta</label><input type="date" id="hasta" name="hasta" required value="<?= esc($hasta ?? '') ?>"></div>
        <button class="btn" type="submit">Filtrar</button>
        <a class="btn light" href="<?= site_url('reportes/ventas.csv') . '?desde=' . rawurlencode($desde ?? '') . '&hasta=' . rawurlencode($hasta ?? '') ?>">Exportar CSV ↓</a>
      </form>
      <?php if (empty($ventas)): ?>
        <div class="empty">No hay días para mostrar en este periodo.</div>
      <?php else: ?>
        <div class="chart">
        <?php foreach ($ventas as $v):
          $total = (float) $v['total'];
          $altura = $maxVenta > 0 ? max(5, ($total / $maxVenta) * 100) : 4;
        ?>
          <div class="bar-item" title="<?= esc($v['fecha']) ?>: <?= esc($dinero($total)) ?>">
            <div class="bar-value"><?= $total > 0 ? esc(number_format($total, 0)) : '0' ?></div>
            <div class="bar" style="height:<?= esc((string) $altura) ?>%"></div>
            <div class="bar-label"><?= esc($v['dia']) ?><br><?= esc($v['etiqueta']) ?></div>
          </div>
        <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="note">Periodo: <?= esc($desde ?? '') ?> a <?= esc($hasta ?? '') ?>. Las barras reflejan pagos registrados; los pedidos sin pago no se consideran ingresos cobrados.</div>
    </article>

    <article class="panel">
      <h2 class="panel-title accent">Ranking de eficiencia</h2>
      <div class="panel-sub">Mozo · Pedidos con tiempos de preparación registrados</div>
      <div class="rank-list">
      <?php if (empty($ranking)): ?>
        <div class="empty">Todavía no hay suficientes registros de preparación asociados a mozos para calcular el ranking.</div>
      <?php else: foreach ($ranking as $i => $r):
        $posicion = $i + 1;
        $eficiencia = $r['eficiencia'];
        $clase = $posicion <= 3 ? ['first','second','third'][$posicion - 1] : '';
      ?>
        <div class="rank-card">
          <div class="rank-top">
            <div class="rank-number <?= esc($clase) ?>">#<?= $posicion ?></div>
            <div><div class="rank-name"><?= esc($r['nombre']) ?></div>
              <div class="rank-meta"><?= (int) $r['pedidos_medidos'] ?> pedidos medidos · <?= number_format((float) $r['minutos_promedio'], 1) ?> min promedio</div>
            </div>
            <div class="rank-score">EFICIENCIA<strong><?= $eficiencia === null ? '—' : (int) $eficiencia . '%' ?></strong></div>
          </div>
          <div class="progress"><span style="width:<?= $eficiencia === null ? 0 : (int) $eficiencia ?>%"></span></div>
        </div>
      <?php endforeach; endif; ?>
      </div>
      <div class="note">La eficiencia es relativa al menor tiempo promedio válido registrado. Mide preparación asociada a pedidos, no entrega al cliente. Los registros incompletos se excluyen.</div>
    </article>
  </section>

  <section class="quick">
    <h2 class="panel-title">Acceso rápido</h2>
    <div class="quick-grid">
      <a class="quick-link" href="<?= site_url('mesas') ?>"><span>Ver mesas<small>Estado y ocupación</small></span><span class="arrow">›</span></a>
      <a class="quick-link" href="<?= site_url('cocina') ?>"><span>Ver cocina<small>Preparaciones</small></span><span class="arrow">›</span></a>
      <a class="quick-link" href="<?= site_url('productos') ?>"><span>Gestionar menú<small><?= (int) ($productosDisponibles ?? 0) ?> disponibles de <?= (int) ($productosTotal ?? 0) ?></small></span><span class="arrow">›</span></a>
      <a class="quick-link" href="<?= site_url('personal') ?>"><span>Gestionar personal<small>Usuarios, roles y estados</small></span><span class="arrow">›</span></a>
      <a class="quick-link" href="<?= site_url('pedidos') ?>"><span>Ver pedidos<small>Consultar operaciones</small></span><span class="arrow">›</span></a>
    </div>
  </section>

  <section class="panel">
    <h2 class="panel-title">Pedidos recientes</h2>
    <div class="panel-sub">Últimos ocho pedidos registrados en el sistema</div>
    <div class="table-wrap"><table>
      <thead><tr><th>Pedido</th><th>Fecha</th><th>Mesa</th><th>Mozo</th><th>Estado</th><th>Total del pedido</th><th>Detalle</th></tr></thead>
      <tbody>
      <?php if (empty($pedidosRecientes)): ?>
        <tr><td colspan="7" class="empty">No hay pedidos registrados.</td></tr>
      <?php else: foreach ($pedidosRecientes as $p): ?>
        <tr>
          <td>#<?= (int) $p['id_pedido'] ?></td>
          <td><?= esc(date('d/m/Y H:i', strtotime($p['fecha']))) ?></td>
          <td><?= esc((string) ($p['mesa_numero'] ?? '—')) ?></td>
          <td><?= esc($p['mozo'] ?? 'Sin asignar') ?></td>
          <td><span class="pill <?= esc($p['estado']) ?>"><?= esc($estadoTexto[$p['estado']] ?? $p['estado']) ?></span></td>
          <td><?= $dinero($p['total']) ?></td>
          <td><a href="<?= site_url('pedidos/ver/' . $p['id_pedido']) ?>">Ver pedido ↗</a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
    <div class="note">El total del pedido es el importe solicitado. Solo la sección de ingresos cobrados suma registros de la tabla de pagos.</div>
  </section>
  <?php else: ?>
  <section class="quick">
    <h2 class="panel-title">Acceso a operaciones</h2>
    <div class="quick-grid">
      <a class="quick-link" href="<?= site_url('mesas') ?>"><span>Ver mesas</span><span class="arrow">›</span></a>
      <a class="quick-link" href="<?= site_url('pos') ?>"><span>Registrar pedido</span><span class="arrow">›</span></a>
      <a class="quick-link" href="<?= site_url('pedidos') ?>"><span>Ver pedidos</span><span class="arrow">›</span></a>
      <a class="quick-link" href="<?= site_url('cocina') ?>"><span>Ver cocina</span><span class="arrow">›</span></a>
    </div>
  </section>
  <?php endif; ?>
</main>
</body>
</html>
