<?php

namespace App\Services;

use App\Models\PedidoModel;
use App\Models\DetallePedidoModel;
use App\Models\MesaModel;
use App\Models\ProductoModel;
use App\Models\PreparacionModel;
use App\Models\PagoModel;

/**
 * PedidoService - Capa de lógica de negocio
 * Separa la persistencia (Model) de las reglas del negocio
 */
class PedidoService
{
    protected $pedidoModel;
    protected $detalleModel;
    protected $mesaModel;
    protected $productoModel;
    protected $preparacionModel;
    protected $pagoModel;

   public function __construct(
    ?PedidoModel $pedidoModel = null,
    ?DetallePedidoModel $detalleModel = null,
    ?MesaModel $mesaModel = null,
    ?ProductoModel $productoModel = null,
    ?PreparacionModel $preparacionModel = null,
    ?PagoModel $pagoModel = null
) {
    $this->pedidoModel      = $pedidoModel      ?? new PedidoModel();
    $this->detalleModel     = $detalleModel     ?? new DetallePedidoModel();
    $this->mesaModel        = $mesaModel        ?? new MesaModel();
    $this->productoModel    = $productoModel    ?? new ProductoModel();
    $this->preparacionModel = $preparacionModel ?? new PreparacionModel();
    $this->pagoModel        = $pagoModel        ?? new PagoModel();
}

    // ================================================================
    // REGLAS DE NEGOCIO PURAS (Sin acceso a BD)
    // ================================================================

    /**
     * RN-03 (versión pura): un pedido entregado o cancelado no puede cambiar de estado.
     */
    public function puedeCambiarEstado(string $estadoActual): bool
    {
        return !in_array($estadoActual, ['entregado', 'cancelado'], true);
    }

    // ================================================================
    // REGLAS DE NEGOCIO CON BD
    // ================================================================

    /**
     * RN-01: Una mesa ocupada no puede recibir un nuevo pedido.
     */
    private function validarMesaDisponible(int $idMesa, ?int $excluirPedido = null): void
    {
        $mesa = $this->mesaModel->find($idMesa);
        if (!$mesa) {
            throw new \InvalidArgumentException('La mesa seleccionada no existe.');
        }
        if ($mesa['estado'] === 'ocupada') {
            // Si es edición, permitir mantener la misma mesa
            if ($excluirPedido) {
                $pedidoActual = $this->pedidoModel->find($excluirPedido);
                if ($pedidoActual && $pedidoActual['id_mesa'] == $idMesa) {
                    return;
                }
            }
            throw new \RuntimeException('La mesa está ocupada. Seleccione otra mesa.');
        }
    }

    /**
     * RN-02: Solo productos disponibles pueden agregarse al pedido.
     */
    private function validarProductosDisponibles(array $productos): void
    {
        foreach ($productos as $idProducto) {
            $prod = $this->productoModel->find($idProducto);
            if (!$prod) {
                throw new \InvalidArgumentException("El producto ID {$idProducto} no existe.");
            }
            if (!$prod['disponible']) {
                throw new \RuntimeException("El producto '{$prod['nombre']}' no está disponible.");
            }
        }
    }

    /**
     * RN-03: No se puede modificar un pedido entregado o cancelado.
     */
    private function validarPedidoEditable(int $idPedido): void
    {
        $pedido = $this->pedidoModel->find($idPedido);
        if (!$pedido) {
            throw new \InvalidArgumentException('El pedido no existe.');
        }
        if (!$this->puedeCambiarEstado($pedido['estado'])) {
            throw new \RuntimeException('No se puede modificar un pedido que ya está ' . $pedido['estado'] . '.');
        }
    }

    /**
     * RN-04: No se puede cancelar un pedido que ya fue pagado.
     */
    private function validarPedidoCancelable(int $idPedido): void
    {
        $pago = $this->pagoModel->where('id_pedido', $idPedido)->first();
        if ($pago) {
            throw new \RuntimeException('No se puede cancelar un pedido que ya tiene un pago registrado.');
        }
    }

    /**
     * RN-05: No se puede eliminar físicamente; solo desactivar (cancelar).
     */
    private function validarEliminacionLogica(int $idPedido): void
    {
        $this->validarPedidoCancelable($idPedido);
    }

    // ================================================================
    // VALIDACIONES SINTÁCTICAS
    // ================================================================
    private function validarDatosEntrada(array $datos, bool $esEdicion = false): void
    {
        if (empty($datos['id_mesa']) || !is_numeric($datos['id_mesa'])) {
            throw new \InvalidArgumentException('El campo mesa es obligatorio y debe ser numérico.');
        }
        if (empty($datos['id_usuario']) || !is_numeric($datos['id_usuario'])) {
            throw new \InvalidArgumentException('El campo mozo es obligatorio y debe ser numérico.');
        }
        if (empty($datos['productos']) || !is_array($datos['productos'])) {
            throw new \InvalidArgumentException('Debe seleccionar al menos un producto.');
        }
        if (count($datos['productos']) > 20) {
            throw new \InvalidArgumentException('No puede seleccionar más de 20 productos por pedido.');
        }
    }

    // ================================================================
    // CRUD - CREATE
    // ================================================================
    public function registrar(array $datos): int
    {
        $this->validarDatosEntrada($datos);

        $idMesa = (int) $datos['id_mesa'];
        $idUsuario = (int) $datos['id_usuario'];
        $productos = array_values($datos['productos']);
        $cantidades = $datos['cantidades'] ?? [];

        if (!is_array($cantidades) || count($productos) !== count($cantidades)) {
            throw new \InvalidArgumentException(
                'La cantidad de productos y sus cantidades no coinciden.'
            );
        }

        if ($idMesa < 1 || $idUsuario < 1) {
            throw new \InvalidArgumentException(
                'La mesa y el usuario deben ser válidos.'
            );
        }

        $lineas = [];
        foreach ($productos as $indice => $idProducto) {
            if (!is_numeric($idProducto) || (int) $idProducto < 1) {
                throw new \InvalidArgumentException(
                    'Se recibió un producto no válido.'
                );
            }

            $cantidadOriginal = $cantidades[$indice] ?? null;
            if (
                !is_scalar($cantidadOriginal) ||
                !preg_match('/^[0-9]+$/', (string) $cantidadOriginal)
            ) {
                throw new \InvalidArgumentException(
                    'Todas las cantidades deben ser números enteros.'
                );
            }

            $cantidad = (int) $cantidadOriginal;
            if ($cantidad < 1 || $cantidad > 20) {
                $productoMensaje = $this->productoModel->find((int) $idProducto);
                $nombreProducto = $productoMensaje['nombre'] ?? ('ID ' . $idProducto);

                throw new \InvalidArgumentException(
                    "Cantidad inválida para '{$nombreProducto}'."
                );
            }

            $lineas[] = [
                'id_producto' => (int) $idProducto,
                'cantidad' => $cantidad,
            ];
        }

        $db = \Config\Database::connect();
        $transaccionIniciada = false;

        try {
            $db->transBegin();
            $transaccionIniciada = true;

            // Revalidar dentro de la transacción.
            $this->validarMesaDisponible($idMesa);
            $this->validarProductosDisponibles(
                array_column($lineas, 'id_producto')
            );

            $total = 0;
            $lineasValidadas = [];

            foreach ($lineas as $linea) {
                $producto = $this->productoModel->find($linea['id_producto']);

                if (!$producto || !is_numeric($producto['precio'])) {
                    throw new \RuntimeException(
                        'No se pudo verificar el precio de un producto.'
                    );
                }

                $precio = (float) $producto['precio'];
                if ($precio < 0) {
                    throw new \RuntimeException(
                        'Se encontró un precio de producto no válido.'
                    );
                }

                $subtotal = round($precio * $linea['cantidad'], 2);
                $total = round($total + $subtotal, 2);

                $lineasValidadas[] = [
                    'id_producto' => $linea['id_producto'],
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal,
                ];
            }

            $idPedido = $this->pedidoModel->insert([
                'id_mesa' => $idMesa,
                'id_usuario' => $idUsuario,
                'fecha' => date('Y-m-d H:i:s'),
                'estado' => 'pendiente',
                'total' => $total,
            ]);

            if (!$idPedido) {
                throw new \RuntimeException(
                    'No se pudo guardar el pedido.'
                );
            }

            $idPedido = (int) $this->pedidoModel->getInsertID();
            if ($idPedido < 1) {
                throw new \RuntimeException(
                    'No se pudo obtener el identificador del pedido.'
                );
            }

            foreach ($lineasValidadas as $linea) {
                $insertado = $this->detalleModel->insert([
                    'id_pedido' => $idPedido,
                    'id_producto' => $linea['id_producto'],
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                    'subtotal' => $linea['subtotal'],
                ]);

                if (!$insertado) {
                    throw new \RuntimeException(
                        'No se pudo guardar un detalle del pedido.'
                    );
                }
            }

            if (!$this->mesaModel->update($idMesa, ['estado' => 'ocupada'])) {
                throw new \RuntimeException(
                    'No se pudo actualizar el estado de la mesa.'
                );
            }

            if (!$this->preparacionModel->insert([
                'id_pedido' => $idPedido,
                'estado' => 'pendiente',
            ])) {
                throw new \RuntimeException(
                    'No se pudo crear la preparación del pedido.'
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'La base de datos indicó un error durante la transacción.'
                );
            }

            $db->transCommit();
            $transaccionIniciada = false;

            return $idPedido;
        } catch (\Throwable $e) {
            if ($transaccionIniciada) {
                $db->transRollback();
            }

            throw $e;
        }
    }

    // ================================================================
    // CRUD - READ
    // ================================================================
    public function listarPedidos(): array
    {
        return $this->pedidoModel->getPedidosConDetalle();
    }

    public function obtenerPedido(int $id): ?array
    {
        return $this->pedidoModel->getPedidoPorId($id);
    }

    public function obtenerDetallePorPedido(int $id): array
    {
        return $this->detalleModel->getDetallePorPedido($id);
    }

    // ================================================================
    // CRUD - UPDATE
    // ================================================================
    public function actualizar(int $idPedido, array $datos): void
    {
        if ($idPedido <= 0) {
            throw new \InvalidArgumentException('El identificador del pedido no es válido.');
        }

        $this->validarDatosEntrada($datos, true);

        $idMesa = filter_var($datos['id_mesa'] ?? null, FILTER_VALIDATE_INT);
        if ($idMesa === false || $idMesa <= 0) {
            throw new \InvalidArgumentException('La mesa seleccionada no es válida.');
        }

        $productos = $datos['productos'] ?? [];
        $cantidades = $datos['cantidades'] ?? [];

        if (!is_array($productos) || !is_array($cantidades) ||
            count($productos) === 0 || count($productos) !== count($cantidades)) {
            throw new \InvalidArgumentException(
                'Los productos y sus cantidades deben estar completos.'
            );
        }

        $productos = array_values($productos);
        $cantidades = array_values($cantidades);
        $lineas = [];

        foreach ($productos as $i => $idProductoRaw) {
            $idProducto = filter_var($idProductoRaw, FILTER_VALIDATE_INT);
            $cantidad = filter_var($cantidades[$i], FILTER_VALIDATE_INT);

            if ($idProducto === false || $idProducto <= 0) {
                throw new \InvalidArgumentException('Se encontró un producto no válido.');
            }

            if ($cantidad === false || $cantidad < 1 || $cantidad > 20) {
                throw new \InvalidArgumentException(
                    'Cada cantidad debe ser un número entero entre 1 y 20.'
                );
            }

            $lineas[] = [
                'id_producto' => $idProducto,
                'cantidad' => $cantidad,
            ];
        }

        $pedidoInicial = $this->pedidoModel->find($idPedido);
        if (!$pedidoInicial) {
            throw new \InvalidArgumentException('El pedido no existe.');
        }

        $this->validarPedidoEditable($idPedido);
        $this->validarMesaDisponible((int) $idMesa, $idPedido);
        $this->validarProductosDisponibles(
            array_column($lineas, 'id_producto')
        );

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $pedidoActual = $this->pedidoModel->find($idPedido);

            if (!$pedidoActual) {
                throw new \InvalidArgumentException('El pedido ya no existe.');
            }

            $this->validarPedidoEditable($idPedido);
            $this->validarMesaDisponible((int) $idMesa, $idPedido);
            $this->validarProductosDisponibles(
                array_column($lineas, 'id_producto')
            );

            $mesaAnterior = (int) $pedidoActual['id_mesa'];
            $total = 0;
            $detalles = [];

            foreach ($lineas as $linea) {
                $producto = $this->productoModel->find($linea['id_producto']);

                if (!$producto || (int) ($producto['disponible'] ?? 0) !== 1) {
                    throw new \RuntimeException(
                        'Uno de los productos ya no está disponible.'
                    );
                }

                $precio = (float) $producto['precio'];
                $subtotal = round($precio * $linea['cantidad'], 2);
                $total += $subtotal;

                $detalles[] = [
                    'id_pedido' => $idPedido,
                    'id_producto' => $linea['id_producto'],
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal,
                ];
            }

            if (!$this->pedidoModel->update($idPedido, [
                'id_mesa' => (int) $idMesa,
                'total' => round($total, 2),
            ])) {
                throw new \RuntimeException('No se pudo actualizar el pedido.');
            }

            if (!$this->detalleModel->where('id_pedido', $idPedido)->delete()) {
                throw new \RuntimeException('No se pudieron reemplazar los detalles del pedido.');
            }

            foreach ($detalles as $detalle) {
                if ($this->detalleModel->insert($detalle) === false) {
                    throw new \RuntimeException('No se pudo guardar un detalle del pedido.');
                }
            }

            if ($mesaAnterior !== (int) $idMesa) {
                $pedidosActivos = $db->table('pedido')
                    ->where('id_mesa', $mesaAnterior)
                    ->whereNotIn('estado', ['cancelado', 'entregado'])
                    ->countAllResults();

                if ($pedidosActivos === 0 &&
                    !$this->mesaModel->update($mesaAnterior, ['estado' => 'libre'])) {
                    throw new \RuntimeException('No se pudo liberar la mesa anterior.');
                }

                if (!$this->mesaModel->update((int) $idMesa, ['estado' => 'ocupada'])) {
                    throw new \RuntimeException('No se pudo ocupar la nueva mesa.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('La transacción de actualización falló.');
            }

            if (!$db->transCommit()) {
                throw new \RuntimeException('No se pudo confirmar la actualización.');
            }
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    // ================================================================
    // UPDATE de ESTADO (flujo de cocina: pendiente -> en_preparacion -> listo -> entregado)
    // ================================================================
    public function cambiarEstado(int $idPedido, string $nuevoEstado): void
    {
        $estadosValidos = ['pendiente', 'en_preparacion', 'listo', 'entregado'];

        if (!in_array($nuevoEstado, $estadosValidos, true)) {
            throw new \InvalidArgumentException('Estado inválido.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $pedido = $this->pedidoModel->find($idPedido);

            if (!$pedido) {
                throw new \InvalidArgumentException('El pedido no existe.');
            }

            if (!$this->puedeCambiarEstado($pedido['estado'])) {
                throw new \RuntimeException(
                    'No se puede cambiar el estado de un pedido que ya está '
                    . $pedido['estado'] . '.'
                );
            }

            if (!$this->pedidoModel->update(
                $idPedido,
                ['estado' => $nuevoEstado]
            )) {
                throw new \RuntimeException(
                    'No se pudo actualizar el estado del pedido.'
                );
            }

            if ($nuevoEstado === 'entregado') {
                $pedidosActivos = $db->table('pedido')
                    ->where('id_mesa', $pedido['id_mesa'])
                    ->whereNotIn('estado', ['cancelado', 'entregado'])
                    ->countAllResults();

                if ($pedidosActivos === 0) {
                    if (!$this->mesaModel->update(
                        $pedido['id_mesa'],
                        ['estado' => 'libre']
                    )) {
                        throw new \RuntimeException(
                            'No se pudo liberar la mesa.'
                        );
                    }
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'La transacción de cambio de estado falló.'
                );
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    // CRUD - DELETE (Desactivación lógica = Cancelar)
    // ================================================================
    public function cancelar(int $idPedido): void
    {
        $db = \Config\Database::connect();

        if ($idPedido <= 0) {
            throw new \InvalidArgumentException('El identificador del pedido no es válido.');
        }

        $pedido = $this->pedidoModel->find($idPedido);

        if (!$pedido) {
            throw new \InvalidArgumentException('El pedido no existe.');
        }

        if (in_array($pedido['estado'], ['entregado', 'cancelado'], true)) {
            throw new \RuntimeException(
                'No se puede cancelar un pedido que ya está ' . $pedido['estado'] . '.'
            );
        }

        $this->validarPedidoCancelable($idPedido);

        $db->transBegin();

        try {
            // Volver a comprobar el pedido dentro de la transacción.
            $pedidoActual = $this->pedidoModel->find($idPedido);

            if (!$pedidoActual) {
                throw new \InvalidArgumentException('El pedido ya no existe.');
            }

            if (in_array($pedidoActual['estado'], ['entregado', 'cancelado'], true)) {
                throw new \RuntimeException(
                    'No se puede cancelar un pedido que ya está ' . $pedidoActual['estado'] . '.'
                );
            }

            $this->validarPedidoCancelable($idPedido);

            if (!$this->pedidoModel->update($idPedido, ['estado' => 'cancelado'])) {
                throw new \RuntimeException('No se pudo actualizar el estado del pedido.');
            }

            $prep = $this->preparacionModel
                ->where('id_pedido', $idPedido)
                ->first();

            if ($prep && !$this->preparacionModel->update(
                $prep['id_preparacion'],
                ['estado' => 'cancelado']
            )) {
                throw new \RuntimeException('No se pudo actualizar la preparación.');
            }

            // Liberar la mesa solamente si no quedan otros pedidos activos.
            $pedidosActivos = $db->table('pedido')
                ->where('id_mesa', $pedidoActual['id_mesa'])
                ->whereNotIn('estado', ['cancelado', 'entregado'])
                ->countAllResults();

            if ($pedidosActivos === 0) {
                if (!$this->mesaModel->update(
                    $pedidoActual['id_mesa'],
                    ['estado' => 'libre']
                )) {
                    throw new \RuntimeException('No se pudo liberar la mesa.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('La transacción de cancelación falló.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }
}