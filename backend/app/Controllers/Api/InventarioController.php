<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use Config\Database;

class InventarioController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $db = Database::connect();
        $productos = $db->table('SGT_Producto')->where('Activo', 1)->get()->getResultArray();
        $lotes     = $db->table('SGT_LoteProducto')->where('Cantidad >', 0)->orderBy('FechaVencimiento', 'ASC')->get()->getResultArray();
        return $this->respond(['status' => 'ok', 'productos' => $productos, 'lotes' => $lotes]);
    }

    public function kardex()
    {
        $db = Database::connect();
        $movs = $db->table('SGT_KardexMovimiento k')
            ->select('k.*, p.Nombre AS ProductoNombre, p.CodigoSKU')
            ->join('SGT_Producto p', 'p.IdProducto = k.IdProducto')
            ->orderBy('k.IdMovimiento', 'DESC')
            ->get()->getResultArray();
        return $this->respond(['status' => 'ok', 'data' => $movs]);
    }

    public function registrarAjuste()
    {
        $json = $this->request->getJSON(true) ?? [];
        $db = Database::connect();
        $idProd = (int) $json['IdProducto'];
        $tipo   = $json['TipoMovimiento'];
        $cant   = (int) $json['Cantidad'];

        $prod = $db->table('SGT_Producto')->where('IdProducto', $idProd)->get()->getRowArray();
        $nuevoStock = $tipo === 'ENTRADA' ? ((int) $prod['Stock'] + $cant) : max(0, (int) $prod['Stock'] - $cant);

        $db->table('SGT_Producto')->where('IdProducto', $idProd)->update(['Stock' => $nuevoStock]);
        $db->table('SGT_KardexMovimiento')->insert([
            'IdProducto'      => $idProd,
            'TipoMovimiento'  => $tipo,
            'Cantidad'        => $cant,
            'SaldoResultante' => $nuevoStock,
            'Motivo'          => $json['Motivo'] ?? 'Ajuste manual de inventario',
            'UsuarioIngreso'  => 'admin_catherine',
        ]);

        return $this->respondCreated(['status' => 'ok', 'SaldoResultante' => $nuevoStock]);
    }

    public function registrarLote()
    {
        $json = $this->request->getJSON(true) ?? [];
        $db = Database::connect();
        $db->table('SGT_LoteProducto')->insert([
            'IdProducto'       => (int) $json['IdProducto'],
            'CodigoLote'       => $json['CodigoLote'],
            'FechaVencimiento' => $json['FechaVencimiento'],
            'CantidadInicial'  => (int) $json['Cantidad'],
            'Cantidad'         => (int) $json['Cantidad'],
        ]);
        return $this->respondCreated(['status' => 'ok']);
    }
}
