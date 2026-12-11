<?php

namespace App\Controllers;

use App\Models\PedidoModel;
use App\Models\DetallePedidoModel;
use App\Models\PreparacionModel;
use Config\Database;

class CocinaController extends BaseController
{
    private function autorizado(): bool
    {
        return session()->get('logged_in') === true
            && session()->get('rol') === 'cocina';
    }

    public function index()
    {
        if (!$this->autorizado()) {
            return redirect()->to('/login')
                ->with('error', 'Acceso exclusivo para el personal de cocina.');
        }

        $pedidoModel = new PedidoModel();
        $detalleModel = new DetallePedidoModel();

        $pedidos = $pedidoModel->getPedidosConDetalle();
        $comandas = [];

        foreach ($pedidos as $pedido) {
            if (!in_array($pedido['estado'], [
                'pendiente',
                'en_preparacion',
                'listo'
            ], true)) {
                continue;
            }

            $pedido['detalles'] = $detalleModel->getDetallePorPedido(
                (int) $pedido['id_pedido']
            );

            $comandas[] = $pedido;
        }

        // Prioridad visual: pendientes, en preparación y listos.
        // Dentro de cada estado, primero los pedidos más antiguos.
        $prioridadEstado = [
            'pendiente' => 0,
            'en_preparacion' => 1,
            'listo' => 2,
        ];

        usort($comandas, static function (array $a, array $b) use ($prioridadEstado): int {
            $prioridadA = $prioridadEstado[$a['estado']] ?? 99;
            $prioridadB = $prioridadEstado[$b['estado']] ?? 99;

            if ($prioridadA !== $prioridadB) {
                return $prioridadA <=> $prioridadB;
            }

            return strtotime((string) $a['fecha'])
                <=> strtotime((string) $b['fecha']);
        });

        return view('cocina/index', [
            'titulo' => 'Comandas de cocina | Sagras',
            'nombre' => session()->get('nombre'),
            'comandas' => $comandas,
        ]);
    }

    public function cambiarEstado($id = null)
    {
        if (!$this->autorizado()) {
            return redirect()->to('/login')
                ->with('error', 'No tienes permiso para actualizar comandas.');
        }

        if (!$this->request->is('post')) {
            return redirect()->to('/cocina');
        }

        $idPedido = (int) $id;
        $nuevoEstado = (string) $this->request->getPost('estado');

        if ($idPedido < 1 || !in_array(
            $nuevoEstado,
            ['en_preparacion', 'listo'],
            true
        )) {
            return redirect()->to('/cocina')
                ->with('error', 'La solicitud de actualización no es válida.');
        }

        $db = Database::connect();
        $pedidoModel = new PedidoModel();
        $preparacionModel = new PreparacionModel();

        $db->transBegin();

        try {
            $pedido = $pedidoModel->find($idPedido);

            if (!$pedido) {
                throw new \RuntimeException('El pedido no existe.');
            }

            $transicionValida =
                ($pedido['estado'] === 'pendiente' && $nuevoEstado === 'en_preparacion')
                || ($pedido['estado'] === 'en_preparacion' && $nuevoEstado === 'listo');

            if (!$transicionValida) {
                throw new \RuntimeException(
                    'El pedido ya cambió de estado. Actualiza la pantalla e inténtalo de nuevo.'
                );
            }

            $preparacion = $preparacionModel
                ->where('id_pedido', $idPedido)
                ->first();

            $datosPreparacion = ['estado' => $nuevoEstado];

            if ($nuevoEstado === 'en_preparacion') {
                $datosPreparacion['hora_inicio'] = date('Y-m-d H:i:s');
            } else {
                $datosPreparacion['hora_fin'] = date('Y-m-d H:i:s');
            }

            if (!$pedidoModel->update($idPedido, ['estado' => $nuevoEstado])) {
                throw new \RuntimeException('No se pudo actualizar el pedido.');
            }

            if ($preparacion) {
                $ok = $preparacionModel->update(
                    $preparacion['id_preparacion'],
                    $datosPreparacion
                );
            } else {
                $datosPreparacion['id_pedido'] = $idPedido;
                $ok = $preparacionModel->insert($datosPreparacion);
            }

            if (!$ok || $db->transStatus() === false) {
                throw new \RuntimeException(
                    'No se pudo actualizar el estado de preparación.'
                );
            }

            $db->transCommit();

            return redirect()->to('/cocina')
                ->with(
                    'success',
                    'Pedido #' . $idPedido . ' actualizado a '
                    . str_replace('_', ' ', $nuevoEstado) . '.'
                );
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                '[CocinaController::cambiarEstado] ' . $e->getMessage()
            );

            return redirect()->to('/cocina')
                ->with('error', $e->getMessage());
        }
    }
}
