<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
$grupos = [
    'pendiente' => [],
    'en_preparacion' => [],
    'listo' => [],
];

foreach ($comandas as $pedido) {
    $estado = $pedido['estado'] ?? '';
    if (isset($grupos[$estado])) {
        $grupos[$estado][] = $pedido;
    }
}

foreach ($grupos as &$grupo) {
    usort($grupo, static function ($a, $b) {
        return strtotime((string) ($a['fecha'] ?? ''))
            <=> strtotime((string) ($b['fecha'] ?? ''));
    });
}
unset($grupo);
?>

<style>
.cocina-page {
    --naranja: #ef4b2b;
    --naranja-claro: #fff0e6;
    --verde: #087f68;
    --texto: #292929;
    --muted: #82766d;
    --fondo: #fff5ed;
    width: calc(100vw - 36px);
    margin-left: calc((100% - (100vw - 36px)) / 2);
    color: var(--texto);
    font-family: Arial, sans-serif;
}
.cocina-page * { box-sizing: border-box; }
.cocina-header {
    background: #fff;
    border: 1px solid #f2e5dc;
    border-radius: 18px;
    padding: 20px;
    margin-bottom: 16px;
    box-shadow: 0 4px 14px #51301a12;
}
.cocina-brand {
    display: flex;
    align-items: center;
    gap: 15px;
}

.cocina-icon {
    width: 58px;
    height: 58px;
    display: grid;
    place-items: center;
    border-radius: 17px;
    background: #F5F0E6;
    font-size: 32px;
}
.cocina-header h1 {
    margin: 0 0 4px;
    font-size: clamp(22px, 2.5vw, 30px);
    font-weight: 800;
}
.cocina-subtitulo { color: var(--muted); font-size: 14px; }
.cocina-actualizacion {
    display: inline-block;
    margin-top: 13px;
    padding: 8px 12px;
    border-radius: 20px;
    background: #faf7f4;
    color: var(--muted);
    font-size: 12px;
}
.cocina-board {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    align-items: start;
    gap: 15px;
}
.cocina-columna { min-width: 0; }
.cocina-columna-titulo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 55px;
    padding: 12px;
    border-radius: 15px;
    font-size: 18px;
    font-weight: 800;
    text-align: center;
    box-shadow: 0 3px 7px #00000012;
}

.titulo-pendiente {
    background: linear-gradient(110deg, #DCC58F, #C5A15B);
    color: #173B2F;
    border: 1px solid #C5A15B;
}

.titulo-progreso {
    background: linear-gradient(110deg, #173B2F, #315B45);
    color: #FFFFFF;
    border: 1px solid #173B2F;
}

.titulo-listo {
    background: linear-gradient(110deg, #315B45, #597762);
    color: #FFFFFF;
    border: 1px solid #315B45;
}
.cocina-lista {
    display: grid;
    gap: 14px;
    margin-top: 12px;
}
.cocina-card {
    background: #fff;
    border: 1px solid #f0dfd4;
    border-radius: 17px;
    padding: 18px;
    box-shadow: 0 5px 12px #51301a14;
    min-width: 0;
}

.cocina-card.estado-pendiente { border-color: #E6DECF; }

.cocina-card.estado-progreso { border-color: #C5A15B; }

.cocina-card.estado-listo { border: 2px solid #B9CBBE; }
.cocina-card-cabecera {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    padding-bottom: 12px;
    margin-bottom: 14px;
    border-bottom: 2px solid #ffe0d5;
}
.cocina-etiqueta {
    font-size: 11px;
    color: var(--muted);
    font-weight: 800;
    letter-spacing: .4px;
}

.cocina-mesa {
    margin: 3px 0 0;
    font-size: clamp(21px, 2vw, 29px);
    line-height: 1.15;
    font-weight: 900;
    color: #173B2F;
}

.cocina-mesa span { color: #C5A15B; }
.cocina-mozo {
    text-align: right;
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}
.cocina-mozo .cocina-etiqueta { margin-bottom: 3px; }
.cocina-productos {
    display: grid;
    gap: 8px;
}

.cocina-producto {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 53px;
    padding: 9px 11px;
    border: 1px solid #E6DECF;
    border-radius: 15px;
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.cocina-cantidad {
    display: inline-grid;
    place-items: center;
    flex: 0 0 27px;
    height: 27px;
    border-radius: 10px;
    color: #FFFFFF;
    background: #315B45;
    font-size: 12px;
}
.cocina-producto-nombre { flex: 1; min-width: 0; }

.cocina-espera {
    margin-top: 13px;
    padding: 10px;
    border-radius: 12px;
    background: #F5F0E6;
    font-size: 12px;
    font-weight: 700;
    color: #173B2F;
}
.cocina-espera span { overflow-wrap: anywhere; }
.cocina-accion {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    width: 100%;
    min-height: 47px;
    margin-top: 14px;
    border: 0;
    border-radius: 14px;
    padding: 12px;
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
}
.cocina-accion:disabled { opacity: .65; cursor: wait; }

.accion-pendiente {
    background: #173B2F;
    box-shadow: 0 4px 8px #173B2F25;
}

.accion-progreso { background: #315B45; }

.cocina-listo {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 57px;
    margin-top: 14px;
    border: 1px solid #315B45;
    border-radius: 15px;
    background: #F5F0E6;
    color: #173B2F;
    text-align: center;
    font-size: 12px;
    font-weight: 900;
}
.cocina-vacio {
    padding: 24px 12px;
    background: #fff;
    border: 1px dashed #e8d6ca;
    border-radius: 15px;
    margin-top: 12px;
    color: var(--muted);
    text-align: center;
    font-size: 13px;
}
@media (max-width: 900px) {
    .cocina-board { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .cocina-columna:last-child { grid-column: 1 / -1; }
    .cocina-columna:last-child .cocina-lista {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 600px) {
    .cocina-page {
        width: calc(100vw - 20px);
        margin-left: calc((100% - (100vw - 20px)) / 2);
    }
    .cocina-header { padding: 15px; }
    .cocina-board { grid-template-columns: minmax(0, 1fr); }
    .cocina-columna:last-child { grid-column: auto; }
    .cocina-columna:last-child .cocina-lista { grid-template-columns: 1fr; }
    .cocina-columna-titulo { min-height: 48px; font-size: 16px; }
    .cocina-card { padding: 14px; }
}
</style>

<div class="cocina-page">
    <header class="cocina-header">
        <div class="d-flex justify-content-between align-items-start gap-3">
            <div class="cocina-brand">
                <div class="cocina-icon" aria-hidden="true">👨‍🍳</div>
                <div>
                    <h1>Pantalla de Cocina</h1>
                    <div class="cocina-subtitulo">
                        Sistema de Gestión de Pedidos en Tiempo Real
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                <a href="<?= site_url('cocina') ?>"
                   class="btn btn-outline-secondary rounded-circle"
                   aria-label="Actualizar comandas"
                   title="Actualizar ahora">↻</a>

                <a href="<?= site_url('logout') ?>"
                   class="btn rounded-pill px-3"
                   style="background:#173B2F;color:#FFFFFF;border:1px solid #C5A15B;font-weight:700"
                   >
                    ↪ Cerrar sesión
                </a>
            </div>
        </div>
        <div class="cocina-actualizacion">
            ◷ Última actualización:
            <span id="ultima-actualizacion">Cargando...</span>
        </div>
    </header>

    <main class="cocina-board">
        <?php
        $columnas = [
            [
                'estado' => 'pendiente',
                'titulo' => '◷ PENDIENTE',
                'clase' => 'titulo-pendiente',
                'card' => 'estado-pendiente',
            ],
            [
                'estado' => 'en_preparacion',
                'titulo' => '♨ EN PROGRESO',
                'clase' => 'titulo-progreso',
                'card' => 'estado-progreso',
            ],
            [
                'estado' => 'listo',
                'titulo' => '✓ COMPLETADO',
                'clase' => 'titulo-listo',
                'card' => 'estado-listo',
            ],
        ];
        ?>

        <?php foreach ($columnas as $columna): ?>
            <?php $pedidosColumna = $grupos[$columna['estado']]; ?>

            <section class="cocina-columna">
                <div class="cocina-columna-titulo <?= esc($columna['clase']) ?>">
                    <?= esc($columna['titulo']) ?>
                    <span>(<?= count($pedidosColumna) ?>)</span>
                </div>

                <?php if (empty($pedidosColumna)): ?>
                    <div class="cocina-vacio">No hay pedidos en esta columna.</div>
                <?php else: ?>
                    <div class="cocina-lista">
                        <?php foreach ($pedidosColumna as $pedido): ?>
                            <article class="cocina-card <?= esc($columna['card']) ?>">
                                <header class="cocina-card-cabecera">
                                    <div>
                                        <div class="cocina-etiqueta">
                                            PEDIDO #<?= (int) $pedido['id_pedido'] ?>
                                        </div>
                                        <h2 class="cocina-mesa">
                                            MESA <span><?= esc($pedido['mesa_numero'] ?? '—') ?></span>
                                        </h2>
                                    </div>
                                    <div class="cocina-mozo">
                                        <div class="cocina-etiqueta">MOZO</div>
                                        <div><?= esc($pedido['mozo'] ?? 'No asignado') ?></div>
                                    </div>
                                </header>

                                <div class="cocina-productos">
                                    <?php foreach (($pedido['detalles'] ?? []) as $detalle): ?>
                                        <div class="cocina-producto">
                                            <span class="cocina-cantidad">
                                                <?= (int) ($detalle['cantidad'] ?? 0) ?>
                                            </span>
                                            <span class="cocina-producto-nombre">
                                                <?= esc($detalle['producto_nombre'] ?? 'Producto') ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="cocina-espera">
                                    ◷
                                    <span data-espera
                                          data-fecha-ms="<?= (int) ((strtotime((string) ($pedido['fecha'] ?? '')) ?: time()) * 1000) ?>">
                                        Calculando tiempo de espera...
                                    </span>
                                </div>

                                <?php if ($pedido['estado'] === 'pendiente'): ?>
                                    <form method="post"
                                          action="<?= site_url('cocina/estado/' . (int) $pedido['id_pedido']) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="estado" value="en_preparacion">
                                        <button class="cocina-accion accion-pendiente" type="submit">
                                            ♨ INICIAR PREPARACIÓN
                                        </button>
                                    </form>
                                <?php elseif ($pedido['estado'] === 'en_preparacion'): ?>
                                    <form method="post"
                                          action="<?= site_url('cocina/estado/' . (int) $pedido['id_pedido']) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="estado" value="listo">
                                        <button class="cocina-accion accion-progreso" type="submit">
                                            ✓ MARCAR COMO LISTO
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="cocina-listo">✓ LISTO PARA SERVIR</div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </main>
</div>

<script>
(() => {
    const actualizarPantalla = () => {
        const ahora = Date.now();

        document.querySelectorAll('[data-espera]').forEach((elemento) => {
            const fecha = Number(elemento.dataset.fechaMs);
            if (!Number.isFinite(fecha)) return;

            const minutos = Math.max(0, Math.floor((ahora - fecha) / 60000));
            let texto;

            if (minutos < 1) {
                texto = 'Hace menos de 1 min';
            } else if (minutos < 60) {
                texto = `Hace ${minutos} min`;
            } else if (minutos < 1440) {
                const horas = Math.floor(minutos / 60);
                const resto = minutos % 60;
                texto = `Hace ${horas} h${resto ? ` ${resto} min` : ''}`;
            } else {
                const dias = Math.floor(minutos / 1440);
                const horas = Math.floor((minutos % 1440) / 60);
                texto = `Hace ${dias} día${dias === 1 ? '' : 's'}${horas ? ` ${horas} h` : ''}`;
            }

            elemento.textContent = texto;
        });

        const hora = new Date().toLocaleTimeString('es-PE', {
            hour: 'numeric',
            minute: '2-digit',
            second: '2-digit'
        });
        const indicador = document.getElementById('ultima-actualizacion');
        if (indicador) indicador.textContent = hora;
    };

    actualizarPantalla();
    setInterval(actualizarPantalla, 30000);

    let enviandoFormulario = false;
    document.querySelectorAll('.cocina-page form').forEach((formulario) => {
        formulario.addEventListener('submit', () => {
            enviandoFormulario = true;
            const boton = formulario.querySelector('button[type="submit"]');
            if (boton) {
                boton.disabled = true;
                boton.textContent = 'PROCESANDO...';
            }
        });
    });

    setInterval(() => {
        if (!document.hidden && !enviandoFormulario) {
            window.location.reload();
        }
    }, 15000);
})();
</script>

<?= $this->endSection() ?>
