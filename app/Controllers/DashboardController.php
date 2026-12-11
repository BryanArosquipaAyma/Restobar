<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function mozo()
    {
        return $this->mostrarPanel('mozo', 'Panel del Mozo');
    }

    public function cocina()
    {
        return $this->mostrarPanel('cocina', 'Panel de Cocina');
    }

    public function admin()
    {
        return $this->mostrarPanel(
            ['administrador', 'gerente'],
            'Panel de Gerencia'
        );
    }

    private function mostrarPanel($roles, string $titulo)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $rol = (string) session()->get('rol');

        if (!in_array($rol, (array) $roles, true)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'No tienes permiso para acceder a este panel.');
        }

        $db = \Config\Database::connect();

        $lunes = new \DateTimeImmutable('monday this week');
        $domingo = $lunes->modify('+6 days');

        $desde = (string) $this->request->getGet('desde');
        $hasta = (string) $this->request->getGet('hasta');

        if (!$this->fechaValida($desde) || !$this->fechaValida($hasta)) {
            $desde = $lunes->format('Y-m-d');
            $hasta = $domingo->format('Y-m-d');
        }

        if ($desde > $hasta) {
            $desde = $lunes->format('Y-m-d');
            $hasta = $domingo->format('Y-m-d');
        }

        $diferencia = (int) ((strtotime($hasta) - strtotime($desde)) / 86400);

        if ($diferencia > 30) {
            $hasta = date('Y-m-d', strtotime($desde . ' +30 days'));
        }

        $datos = [
            'titulo' => $titulo,
            'nombre' => session()->get('nombre'),
            'rol' => $rol,
            'desde' => $desde,
            'hasta' => $hasta,
            'pedidosTotal' => 0,
            'pedidosHoy' => 0,
            'ingresosCobrados' => 0.0,
            'ingresosHoy' => 0.0,
            'productosTotal' => 0,
            'productosDisponibles' => 0,
            'mesasTotal' => 0,
            'mesasOcupadas' => 0,
            'mesasLibres' => 0,
            'ventasDiarias' => [],
            'ranking' => [],
            'pedidosRecientes' => [],
        ];

        if (!in_array($rol, ['gerente', 'administrador'], true)) {
            return view('dashboard/index', $datos);
        }

        $inicioHoy = date('Y-m-d 00:00:00');
        $inicioManana = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $datos['pedidosTotal'] = $db->table('pedido')->countAllResults();

        $datos['pedidosHoy'] = $db->table('pedido')
            ->where('fecha >=', $inicioHoy)
            ->where('fecha <', $inicioManana)
            ->where('estado !=', 'cancelado')
            ->countAllResults();

        $pagos = $db->table('pago')
            ->selectSum('monto', 'total')
            ->get()
            ->getRowArray();

        $datos['ingresosCobrados'] = (float) ($pagos['total'] ?? 0);

        $pagosHoy = $db->table('pago')
            ->selectSum('monto', 'total')
            ->where('fecha_pago >=', $inicioHoy)
            ->where('fecha_pago <', $inicioManana)
            ->get()
            ->getRowArray();

        $datos['ingresosHoy'] = (float) ($pagosHoy['total'] ?? 0);

        $datos['productosTotal'] = $db->table('producto')->countAllResults();
        $datos['productosDisponibles'] = $db->table('producto')
            ->where('disponible', 1)
            ->countAllResults();

        $datos['mesasTotal'] = $db->table('mesa')->countAllResults();
        $datos['mesasOcupadas'] = $db->table('mesa')
            ->where('estado', 'ocupada')->countAllResults();
        $datos['mesasLibres'] = $db->table('mesa')
            ->where('estado', 'libre')->countAllResults();

        // Ventas cobradas por día, no totales de pedidos sin cobrar.
        $filasVentas = $db->table('pago')
            ->select('DATE(fecha_pago) AS dia, SUM(monto) AS total')
            ->where('fecha_pago >=', $desde . ' 00:00:00')
            ->where('fecha_pago <=', $hasta . ' 23:59:59')
            ->groupBy('DATE(fecha_pago)')
            ->orderBy('dia', 'ASC')
            ->get()->getResultArray();

        $ventasPorDia = [];
        foreach ($filasVentas as $fila) {
            $ventasPorDia[$fila['dia']] = (float) $fila['total'];
        }

        $fecha = new \DateTimeImmutable($desde);
        $fechaFin = new \DateTimeImmutable($hasta);

        while ($fecha <= $fechaFin) {
            $dia = $fecha->format('Y-m-d');
            $datos['ventasDiarias'][] = [
                'fecha' => $dia,
                'etiqueta' => $fecha->format('d/m'),
                'dia' => ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'][(int) $fecha->format('w')],
                'total' => $ventasPorDia[$dia] ?? 0.0,
            ];
            $fecha = $fecha->modify('+1 day');
        }

        // Eficiencia relativa basada en tiempos de preparación registrados.
        // No se presenta como tiempo de entrega al cliente.
        $ranking = $db->query("
            SELECT
                u.id_usuario,
                u.nombre,
                COUNT(DISTINCT p.id_pedido) AS pedidos_medidos,
                AVG(TIMESTAMPDIFF(SECOND, pr.hora_inicio, pr.hora_fin) / 60)
                    AS minutos_promedio
            FROM usuario u
            INNER JOIN pedido p ON p.id_usuario = u.id_usuario
            INNER JOIN preparacion pr ON pr.id_pedido = p.id_pedido
            WHERE u.rol = 'mozo'
              AND u.estado = 'activo'
              AND pr.hora_inicio IS NOT NULL
              AND pr.hora_fin IS NOT NULL
              AND pr.hora_fin >= pr.hora_inicio
              AND p.estado != 'cancelado'
            GROUP BY u.id_usuario, u.nombre
            HAVING COUNT(DISTINCT p.id_pedido) > 0
            ORDER BY minutos_promedio ASC, pedidos_medidos DESC
        ")->getResultArray();

        $mejorTiempo = null;
        foreach ($ranking as $fila) {
            $minutos = (float) $fila['minutos_promedio'];
            if ($minutos > 0) {
                $mejorTiempo = $minutos;
                break;
            }
        }

        foreach ($ranking as &$fila) {
            $minutos = (float) $fila['minutos_promedio'];
            $fila['minutos_promedio'] = round($minutos, 1);
            $fila['eficiencia'] = ($mejorTiempo && $minutos > 0)
                ? (int) round(min(100, ($mejorTiempo / $minutos) * 100))
                : null;
        }
        unset($fila);

        $datos['ranking'] = $ranking;

        $datos['pedidosRecientes'] = $db->table('pedido')
            ->select(
                'pedido.id_pedido, pedido.fecha, pedido.estado, pedido.total,
                 mesa.numero AS mesa_numero, usuario.nombre AS mozo'
            )
            ->join('mesa', 'mesa.id_mesa = pedido.id_mesa', 'left')
            ->join('usuario', 'usuario.id_usuario = pedido.id_usuario', 'left')
            ->orderBy('pedido.fecha', 'DESC')
            ->orderBy('pedido.id_pedido', 'DESC')
            ->limit(8)
            ->get()->getResultArray();

        return view('dashboard/index', $datos);
    }

    private function fechaValida(string $fecha): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return false;
        }

        [$anio, $mes, $dia] = array_map('intval', explode('-', $fecha));

        return checkdate($mes, $dia, $anio);
    }
}
