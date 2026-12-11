<?php

namespace App\Controllers;

class ReportesController extends BaseController
{
    public function ventasCsv()
    {
        if (!session()->get('logged_in')
            || !in_array(session()->get('rol'), ['gerente', 'administrador'], true)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'No tienes permiso para exportar reportes.');
        }

        $desde = (string) $this->request->getGet('desde');
        $hasta = (string) $this->request->getGet('hasta');

        if (!$this->fechaValida($desde) || !$this->fechaValida($hasta)
            || $desde > $hasta) {
            $lunes = new \DateTimeImmutable('monday this week');
            $desde = $lunes->format('Y-m-d');
            $hasta = $lunes->modify('+6 days')->format('Y-m-d');
        }

        $dias = (int) ((strtotime($hasta) - strtotime($desde)) / 86400);

        if ($dias > 30) {
            $hasta = date('Y-m-d', strtotime($desde . ' +30 days'));
        }

        $db = \Config\Database::connect();

        $filas = $db->table('pago')
            ->select('DATE(fecha_pago) AS dia, SUM(monto) AS total, COUNT(*) AS cantidad_pagos')
            ->where('fecha_pago >=', $desde . ' 00:00:00')
            ->where('fecha_pago <=', $hasta . ' 23:59:59')
            ->groupBy('DATE(fecha_pago)')
            ->orderBy('dia', 'ASC')
            ->get()
            ->getResultArray();

        $porDia = [];
        foreach ($filas as $fila) {
            $porDia[$fila['dia']] = $fila;
        }

        $archivo = fopen('php://temp', 'r+');
        fwrite($archivo, "\xEF\xBB\xBF");
        fputcsv($archivo, [
            'Fecha',
            'Ingresos cobrados (S/)',
            'Cantidad de pagos',
            'Periodo desde',
            'Periodo hasta'
        ]);

        $suma = 0.0;
        $cantidadTotal = 0;
        $fecha = new \DateTimeImmutable($desde);
        $fin = new \DateTimeImmutable($hasta);

        while ($fecha <= $fin) {
            $dia = $fecha->format('Y-m-d');
            $total = (float) ($porDia[$dia]['total'] ?? 0);
            $cantidad = (int) ($porDia[$dia]['cantidad_pagos'] ?? 0);

            fputcsv($archivo, [
                $dia,
                number_format($total, 2, '.', ''),
                $cantidad,
                $desde,
                $hasta
            ]);

            $suma += $total;
            $cantidadTotal += $cantidad;
            $fecha = $fecha->modify('+1 day');
        }

        fputcsv($archivo, []);
        fputcsv($archivo, ['TOTAL DEL PERIODO', number_format($suma, 2, '.', ''), $cantidadTotal]);

        rewind($archivo);
        $csv = stream_get_contents($archivo);
        fclose($archivo);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader(
                'Content-Disposition',
                'attachment; filename="reporte_ventas_' . $desde . '_' . $hasta . '.csv"'
            )
            ->setBody($csv);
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
