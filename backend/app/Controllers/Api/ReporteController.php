<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use Config\Database;

class ReporteController extends ResourceController
{
    protected $format = 'json';

    public function dashboard()
    {
        $db = Database::connect();
        $ventasTotal = $db->table('SGT_Venta')->selectSum('Total')->get()->getRowArray()['Total'] ?? 0;
        $clientesCnt = $db->table('SGT_Cliente')->where('Activo', 1)->countAllResults();
        $criticos    = $db->table('SGT_Producto')->where('Activo', 1)->where('Stock <= StockMinimo')->countAllResults();
        return $this->respond([
            'status' => 'ok',
            'data'   => [
                'ingresosTotales' => (float) $ventasTotal,
                'clientesActivos' => $clientesCnt,
                'stockCritico'    => $criticos,
            ],
        ]);
    }

    public function ventas()
    {
        $db = Database::connect();
        $desde = $this->request->getGet('desde');
        $hasta = $this->request->getGet('hasta');
        $builder = $db->table('SGT_Venta');
        if ($desde) $builder->where('DATE(Fecha) >=', $desde);
        if ($hasta) $builder->where('DATE(Fecha) <=', $hasta);
        return $this->respond(['status' => 'ok', 'data' => $builder->get()->getResultArray()]);
    }

    public function rotacion()
    {
        $db = Database::connect();
        $rows = $db->table('SGT_VentaDetalle vd')
            ->select('p.Nombre, p.CodigoSKU, SUM(vd.Cantidad) AS UnidadesVendidas, SUM(vd.Subtotal) AS TotalGenerado')
            ->join('SGT_Producto p', 'p.IdProducto = vd.IdProducto')
            ->groupBy('vd.IdProducto')
            ->orderBy('UnidadesVendidas', 'DESC')
            ->get()->getResultArray();
        return $this->respond(['status' => 'ok', 'data' => $rows]);
    }

    public function frecuenciaClientes()
    {
        $db = Database::connect();
        $rows = $db->table('SGT_Venta v')
            ->select('c.Nombres, c.Apellidos, c.NumeroDocumento, COUNT(v.IdVenta) AS Compras, SUM(v.Total) AS MontoTotal')
            ->join('SGT_Cliente c', 'c.IdCliente = v.IdCliente')
            ->groupBy('v.IdCliente')
            ->orderBy('MontoTotal', 'DESC')
            ->get()->getResultArray();
        return $this->respond(['status' => 'ok', 'data' => $rows]);
    }
}
