<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Boleta interna - Sagras Restaurant</title>
<style>
*{box-sizing:border-box}
body{font:12px/1.45 Arial,sans-serif;color:#111;background:#eee;margin:0;padding:16px}
.ticket{width:80mm;max-width:100%;margin:auto;background:#fff;padding:4mm}
.actions{width:80mm;max-width:100%;margin:0 auto 12px;display:flex;gap:8px}
button,a{background:#173B2F;color:white;border:0;border-radius:5px;padding:10px;text-decoration:none;cursor:pointer}
.center{text-align:center}
h1{font-size:19px;margin:0}
p{margin:4px 0}
hr{border:0;border-top:1px dashed #555;margin:10px 0}
.row{display:flex;justify-content:space-between;gap:8px;margin:4px 0}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;vertical-align:top;padding:4px 0}
th:last-child,td:last-child{text-align:right;white-space:nowrap}
.product{overflow-wrap:anywhere}
.total{display:flex;justify-content:space-between;font-size:15px;font-weight:bold}
.small{font-size:10px}
@page{size:80mm auto;margin:3mm}
@media print{body{margin:0;padding:0;background:white}.actions{display:none}.ticket{width:100%;max-width:none;padding:0}}
</style>
</head>
<body>
<div class="actions">
<button onclick="window.print()">Imprimir boleta</button>
<a href="<?= site_url('caja') ?>">Volver a caja</a>
</div>
<main class="ticket">
<header class="center">
<h1>SAGRAS RESTAURANT</h1>
<p>COMPROBANTE INTERNO DE VENTA</p>
<p>Pedido #<?= (int)$pedido['id_pedido'] ?></p>
</header>
<hr>
<div class="row"><span>Pedido:</span><span><?= esc($pedido['fecha']) ?></span></div>
<div class="row"><span>Pago:</span><span><?= esc($pedido['fecha_pago']) ?></span></div>
<div class="row"><span>Mesa:</span><span><?= esc($pedido['mesa_numero']) ?></span></div>
<div class="row"><span>Mozo:</span><span><?= esc($pedido['mozo']) ?></span></div>
<div class="row"><span>Método:</span><strong><?= esc(ucfirst($pedido['metodo'])) ?></strong></div>
<div class="row"><span>Operación:</span><span><?= (int)$pedido['id_pago'] ?></span></div>
<hr>
<table>
<thead><tr><th>Producto</th><th>Cant.</th><th>Importe</th></tr></thead>
<tbody>
<?php foreach ($detalles as $d): ?>
<tr>
<td class="product"><?= esc($d['producto_nombre']) ?><br>
<span class="small">S/ <?= number_format((float)$d['precio_unitario'],2) ?> c/u</span></td>
<td><?= (int)$d['cantidad'] ?></td>
<td>S/ <?= number_format((float)$d['subtotal'],2) ?></td>
</tr>
<?php endforeach ?>
</tbody>
</table>
<hr>
<div class="total"><span>TOTAL PAGADO</span><span>S/ <?= number_format((float)$pedido['monto'],2) ?></span></div>
<hr>
<footer class="center">
<p>¡Gracias por su visita!</p><p>Vuelva pronto</p>
<p class="small">Comprobante interno. No válido como boleta electrónica ante SUNAT.</p>
</footer>
</main>
<script>
window.addEventListener('load', function () {
  const parametros = new URLSearchParams(location.search);

  if (parametros.get('yape') === '1') {
    try {
      const AudioContextClass =
        window.AudioContext || window.webkitAudioContext;

      if (AudioContextClass) {
        const audio = new AudioContextClass();

        audio.resume().then(function () {
          const oscilador = audio.createOscillator();
          const volumen = audio.createGain();

          oscilador.type = 'sine';
          oscilador.frequency.value = 880;
          volumen.gain.value = 0.15;

          oscilador.connect(volumen);
          volumen.connect(audio.destination);

          oscilador.start();
          oscilador.stop(audio.currentTime + 0.25);
          oscilador.onended = function () {
            audio.close();
          };
        }).catch(function () {
          console.warn('El navegador no permitió reproducir el sonido.');
        });
      }
    } catch (error) {
      console.warn('No se pudo reproducir el sonido:', error);
    }
  }

  if (parametros.get('imprimir') === '1') {
    setTimeout(function () { window.print(); }, 700);
  }
});
</script>
</body>
</html>
