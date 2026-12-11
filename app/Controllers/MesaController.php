<?php

namespace App\Controllers;

use App\Models\MesaModel;

class MesaController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (!in_array(session()->get('rol'), ['mozo', 'administrador', 'gerente'], true)) {
            return redirect()->to('/login')
                ->with('error', 'No tienes permiso para gestionar las mesas.');
        }

        $mesaModel = new MesaModel();
        $mesas = $mesaModel->orderBy('numero', 'ASC')->findAll();

        return view('mesas/index', [
            'titulo' => 'Gestión de mesas',
            'mesasPrimerNivel' => array_values(array_filter(
                $mesas,
                fn($mesa) => $mesa['nivel'] === 'primer_nivel'
            )),
            'mesasSegundoNivel' => array_values(array_filter(
                $mesas,
                fn($mesa) => $mesa['nivel'] === 'segundo_nivel'
            )),
        ]);
    }

    public function liberar($idMesa)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (!in_array(session()->get('rol'), ['mozo', 'administrador', 'gerente'], true)) {
            return redirect()->to('/mesas')
                ->with('error', 'No tienes permiso para liberar mesas.');
        }

        if ($this->request->getMethod(true) !== 'POST') {
            return redirect()->to('/mesas');
        }

        $idMesa = (int) $idMesa;

        if ($idMesa < 1) {
            return redirect()->to('/mesas')
                ->with('error', 'El número de mesa no es válido.');
        }

        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            $mesa = $db->table('mesa')
                ->where('id_mesa', $idMesa)
                ->get()
                ->getRowArray();

            if (!$mesa) {
                throw new \RuntimeException('La mesa no existe.');
            }

            $pedidosActivos = $db->table('pedido')
                ->select('id_pedido')
                ->where('id_mesa', $idMesa)
                ->whereNotIn('estado', ['cancelado', 'entregado'])
                ->get()
                ->getResultArray();

            foreach ($pedidosActivos as $pedido) {
                $tienePago = $db->table('pago')
                    ->where('id_pedido', $pedido['id_pedido'])
                    ->countAllResults();

                if ($tienePago < 1) {
                    $db->transRollback();

                    return redirect()->to('/mesas')
                        ->with(
                            'error',
                            'No se liberó la mesa: existe un pedido activo sin pago registrado.'
                        );
                }
            }

            if (!empty($pedidosActivos)) {
                $actualizado = $db->table('pedido')
                    ->where('id_mesa', $idMesa)
                    ->whereNotIn('estado', ['cancelado', 'entregado'])
                    ->update(['estado' => 'entregado']);

                if (!$actualizado || !$db->transStatus()) {
                    throw new \RuntimeException('No se pudieron cerrar los pedidos pagados.');
                }
            }

            $mesaActualizada = $db->table('mesa')
                ->where('id_mesa', $idMesa)
                ->update(['estado' => 'libre']);

            if (!$mesaActualizada || !$db->transStatus()) {
                throw new \RuntimeException('No se pudo actualizar el estado de la mesa.');
            }

            $db->transCommit();

            return redirect()->to('/mesas')
                ->with('success', 'Mesa liberada correctamente.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                '[MESAS] Error al liberar mesa #' . $idMesa . ': ' . $e->getMessage()
            );

            return redirect()->to('/mesas')
                ->with('error', 'No se pudo liberar la mesa. Revisa los registros del sistema.');
        }
    }
}
