<?php

namespace App\Controllers;

use App\Models\MesaModel;
use App\Models\ProductoModel;
use App\Services\PedidoService;

class PosController extends BaseController
{
    private function autorizado(): bool
    {
        return session()->get('logged_in') === true
            && in_array(session()->get('rol'), ['mozo'], true);
    }

    public function index()
    {
        if (!$this->autorizado()) {
            return redirect()->to('/login');
        }

        $productoModel = new ProductoModel();
        $mesaModel = new MesaModel();

        $productos = $productoModel
            ->select('producto.*, categoria.nombre AS categoria_nombre')
            ->join('categoria', 'categoria.id_categoria = producto.id_categoria')
            ->where('producto.disponible', 1)
            ->orderBy('categoria.nombre', 'ASC')
            ->orderBy('producto.nombre', 'ASC')
            ->findAll();

        $categorias = db_connect()->table('categoria')
            ->orderBy('nombre', 'ASC')
            ->get()->getResultArray();

        $mesas = $mesaModel
            ->where('estado', 'libre')
            ->orderBy('nivel', 'ASC')
            ->orderBy('numero', 'ASC')
            ->findAll();

        // Solo aceptar una mesa solicitada que siga estando libre.
        $idMesaSolicitada = (int) $this->request->getGet('id_mesa');
        $idsMesasLibres = array_map(
            static fn($mesa) => (int) $mesa['id_mesa'],
            $mesas
        );

        $mesaSeleccionada = $idMesaSolicitada > 0
            && in_array($idMesaSolicitada, $idsMesasLibres, true)
                ? $idMesaSolicitada
                : null;

        return view('pos/index', [
            'productos' => $productos,
            'categorias' => $categorias,
            'mesas' => $mesas,
            'mesaSeleccionada' => $mesaSeleccionada,
            'nombre' => session()->get('nombre'),
        ]);
    }

    public function registrar()
    {
        if (!$this->autorizado()) {
            return redirect()->to('/login');
        }

        $productos = $this->request->getPost('productos');
        $cantidades = $this->request->getPost('cantidades');

        if (!is_array($productos) || !is_array($cantidades)
            || count($productos) === 0
            || count($productos) !== count($cantidades)) {
            return redirect()->back()
                ->with('error', 'Agrega productos al carrito antes de continuar.');
        }

        try {
            $servicio = new PedidoService();

            $idPedido = $servicio->registrar([
                'id_mesa' => $this->request->getPost('id_mesa'),
                // El usuario proviene de la sesión, no del formulario.
                'id_usuario' => (int) session()->get('id_usuario'),
                'productos' => array_values($productos),
                'cantidades' => array_values($cantidades),
            ]);

            return redirect()->to('/mesas')
                ->with('success', '¡Pedido #' . $idPedido . ' registrado y enviado a cocina correctamente!');

        } catch (\InvalidArgumentException | \RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            log_message('error', '[POS] ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'No se pudo registrar el pedido. Revisa los registros del sistema.');
        }
    }
}
