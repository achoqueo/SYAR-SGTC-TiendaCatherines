<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Services\VentaFefoService;
use Config\Database;
use RuntimeException;

class VentaController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $db = Database::connect();
        $ventas = $db->table('SGT_Venta v')
            ->select('v.*, CONCAT(c.Nombres, " ", c.Apellidos) AS ClienteNombre, c.NumeroDocumento')
            ->join('SGT_Cliente c', 'c.IdCliente = v.IdCliente', 'left')
            ->orderBy('v.IdVenta', 'DESC')
            ->get()->getResultArray();
        return $this->respond(['status' => 'ok', 'data' => $ventas]);
    }

    public function create()
    {
        try {
            $json = $this->request->getJSON(true) ?? [];
            $service = new VentaFefoService();
            $resultado = $service->procesarVenta($json);
            return $this->respondCreated(['status' => 'ok', 'data' => $resultado]);
        } catch (RuntimeException $e) {
            return $this->failValidationErrors($e->getMessage());
        }
    }
}
