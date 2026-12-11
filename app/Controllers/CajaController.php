<?php

namespace App\Controllers;

class CajaController extends BaseController
{
    private function autorizado(): bool
    {
        return session()->get('logged_in') === true
            && in_array(
                session()->get('rol'),
                ['caja', 'gerente', 'administrador'],
                true
            );
    }

    public function index()
    {
        if (!$this->autorizado()) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        $pedidos = $db->query("
            SELECT
                p.id_pedido,
                p.fecha,
                p.estado,
                p.total,
                m.numero AS mesa_numero,
                u.nombre AS mozo
            FROM pedido p
            INNER JOIN mesa m ON m.id_mesa = p.id_mesa
            INNER JOIN usuario u ON u.id_usuario = p.id_usuario
            WHERE p.estado <> 'cancelado'
              AND NOT EXISTS (
                  SELECT 1
                  FROM pago pg
                  WHERE pg.id_pedido = p.id_pedido
              )
            ORDER BY p.id_pedido DESC
        ")->getResultArray();

        $resumen = $db->query("
            SELECT
                COUNT(*) AS cantidad,
                COALESCE(SUM(p.total), 0) AS importe
            FROM pedido p
            WHERE p.estado <> 'cancelado'
              AND NOT EXISTS (
                  SELECT 1
                  FROM pago pg
                  WHERE pg.id_pedido = p.id_pedido
              )
        ")->getRowArray();

        $ventasCobradas = $db->query("
            SELECT
                pg.id_pago,
                pg.id_pedido,
                pg.metodo,
                pg.monto,
                pg.fecha_pago,
                m.numero AS mesa_numero,
                u.nombre AS mozo
            FROM pago pg
            INNER JOIN pedido p ON p.id_pedido = pg.id_pedido
            INNER JOIN mesa m ON m.id_mesa = p.id_mesa
            INNER JOIN usuario u ON u.id_usuario = p.id_usuario
            ORDER BY pg.fecha_pago DESC, pg.id_pago DESC
            LIMIT 10
        ")->getResultArray();

        return view('caja/index', [
            'pedidos' => $pedidos,
            'ventasCobradas' => $ventasCobradas,
            'resumen' => $resumen,
            'nombre' => session()->get('nombre'),
        ]);
    }


    public function boleta($idPedido)
    {
        if (!$this->autorizado()) {
            return redirect()->to('/login');
        }

        $idPedido = (int) $idPedido;
        if ($idPedido < 1) {
            return redirect()->to('/caja')->with('error', 'Pedido no válido.');
        }

        $db = \Config\Database::connect();

        $pedido = $db->query(
            "SELECT p.id_pedido, p.fecha, p.total,
                    m.numero AS mesa_numero,
                    u.nombre AS mozo,
                    pg.id_pago, pg.metodo, pg.monto, pg.fecha_pago
             FROM pedido p
             INNER JOIN mesa m ON m.id_mesa = p.id_mesa
             INNER JOIN usuario u ON u.id_usuario = p.id_usuario
             INNER JOIN pago pg ON pg.id_pedido = p.id_pedido
             WHERE p.id_pedido = ?",
            [$idPedido]
        )->getRowArray();

        if (!$pedido) {
            return redirect()->to('/caja')
                ->with('error', 'No existe un pago registrado para ese pedido.');
        }

        $detalles = $db->query(
            "SELECT dp.id_detalle, dp.cantidad, dp.precio_unitario,
                    dp.subtotal, pr.nombre AS producto_nombre
             FROM detalle_pedido dp
             INNER JOIN producto pr ON pr.id_producto = dp.id_producto
             WHERE dp.id_pedido = ?
             ORDER BY dp.id_detalle",
            [$idPedido]
        )->getResultArray();

        return view('caja/boleta', [
            'pedido' => $pedido,
            'detalles' => $detalles,
        ]);
    }

    public function cobrar($idPedido)
    {
        if (!$this->autorizado()) {
            return redirect()->to('/login');
        }

        if ($this->request->getMethod(true) !== 'POST') {
            return redirect()->to('/caja');
        }

        $idPedido = (int) $idPedido;
        $metodo = strtolower(
            trim((string) $this->request->getPost('metodo'))
        );

        $metodosPermitidos = [
            'efectivo',
            'tarjeta',
            'yape',
            'plin',
            'otro',
        ];

        if ($idPedido < 1 || !in_array($metodo, $metodosPermitidos, true)) {
            return redirect()->to('/caja')
                ->with('error', 'El pedido o el método de pago no es válido.');
        }

        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            // Bloquear el pedido mientras se verifica y registra el cobro.
            $pedido = $db->query(
                "SELECT id_pedido, id_mesa, estado, total
                 FROM pedido
                 WHERE id_pedido = ?
                 FOR UPDATE",
                [$idPedido]
            )->getRowArray();

            if (!$pedido) {
                throw new \RuntimeException('El pedido no existe.');
            }

            if ($pedido['estado'] === 'cancelado') {
                throw new \RuntimeException(
                    'No se puede cobrar un pedido cancelado.'
                );
            }

            $pagoExistente = $db->table('pago')
                ->where('id_pedido', $idPedido)
                ->get()
                ->getRowArray();

            if ($pagoExistente) {
                throw new \RuntimeException(
                    'Este pedido ya tiene un pago registrado.'
                );
            }

            $importe = round((float) $pedido['total'], 2);

            if ($importe <= 0) {
                throw new \RuntimeException(
                    'No se puede registrar un cobro de importe cero.'
                );
            }

            $insertado = $db->table('pago')->insert([
                'id_pedido' => $idPedido,
                'metodo' => $metodo,
                'monto' => number_format($importe, 2, '.', ''),
                'fecha_pago' => date('Y-m-d H:i:s'),
            ]);

            if (!$insertado || !$db->transStatus()) {
                throw new \RuntimeException(
                    'No se pudo guardar el pago.'
                );
            }

            // Cerrar el pedido en la misma transacción del cobro.
            $pedidoActualizado = $db->table('pedido')
                ->where('id_pedido', $idPedido)
                ->update(['estado' => 'entregado']);

            if (!$pedidoActualizado || !$db->transStatus()) {
                throw new \RuntimeException(
                    'No se pudo cerrar el pedido después del cobro.'
                );
            }

            // Liberar la mesa solo si no quedan pedidos activos.
            $pedidosActivos = $db->table('pedido')
                ->where('id_mesa', $pedido['id_mesa'])
                ->whereNotIn('estado', ['cancelado', 'entregado'])
                ->countAllResults();

            if ($pedidosActivos === 0) {
                $mesaActualizada = $db->table('mesa')
                    ->where('id_mesa', $pedido['id_mesa'])
                    ->update(['estado' => 'libre']);

                if (!$mesaActualizada || !$db->transStatus()) {
                    throw new \RuntimeException(
                        'No se pudo liberar la mesa después del cobro.'
                    );
                }
            }

            $db->transCommit();

            $parametros = $metodo === 'yape'
                ? '?imprimir=1&yape=1'
                : '?imprimir=1';

            return redirect()->to('/caja/boleta/' . $idPedido . $parametros);

        } catch (\Throwable $e) {
            $db->transRollback();

            if (
                $e instanceof \RuntimeException
                && in_array($e->getMessage(), [
                    'El pedido no existe.',
                    'No se puede cobrar un pedido cancelado.',
                    'Este pedido ya tiene un pago registrado.',
                    'No se puede registrar un cobro de importe cero.',
                    'No se pudo guardar el pago.',
                ], true)
            ) {
                return redirect()->to('/caja')
                    ->with('error', $e->getMessage());
            }

            log_message(
                'error',
                '[CAJA] Error al cobrar pedido #' . $idPedido
                . ': ' . $e->getMessage()
            );

            return redirect()->to('/caja')
                ->with(
                    'error',
                    'No se pudo registrar el cobro. Revisa los registros del sistema.'
                );
        }
    }
}
