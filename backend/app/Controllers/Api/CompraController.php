<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use Config\Database;

class CompraController extends ResourceController
{
    protected $format = 'json';

    public function proveedores()
    {
        $db = Database::connect();
        return $this->respond(['status' => 'ok', 'data' => $db->table('SGT_Proveedor')->where('Activo', 1)->get()->getResultArray()]);
    }

    public function crearProveedor()
    {
        $json = $this->request->getJSON(true) ?? [];
        $db = Database::connect();
        $json['UsuarioIngreso'] = 'admin_catherine';
        $db->table('SGT_Proveedor')->insert($json);
        return $this->respondCreated(['status' => 'ok']);
    }

    public function index()
    {
        $db = Database::connect();
        $compras = $db->table('SGT_OrdenCompra oc')
            ->select('oc.*, p.RazonSocial')
            ->join('SGT_Proveedor p', 'p.IdProveedor = oc.IdProveedor')
            ->orderBy('oc.IdOrdenCompra', 'DESC')
            ->get()->getResultArray();
        return $this->respond(['status' => 'ok', 'data' => $compras]);
    }

    public function create()
    {
        $json = $this->request->getJSON(true) ?? [];
        $db = Database::connect();
        $db->transStart();

        $items = $json['items'] ?? [];
        $total = 0;
        foreach ($items as $it) {
            $total += ((int) $it['Cantidad']) * ((float) $it['PrecioCosto']);
        }

        $db->table('SGT_OrdenCompra')->insert([
            'IdProveedor'       => (int) $json['IdProveedor'],
            'IdUsuario'         => 1,
            'NumeroComprobante' => $json['NumeroComprobante'],
            'Total'             => $total,
            'Estado'            => 'RECIBIDA',
        ]);
        $idOc = $db->insertID();

        foreach ($items as $it) {
            $idProd = (int) $it['IdProducto'];
            $cant   = (int) $it['Cantidad'];
            $costo  = (float) $it['PrecioCosto'];

            $db->table('SGT_OrdenCompraDetalle')->insert([
                'IdOrdenCompra' => $idOc,
                'IdProducto'    => $idProd,
                'Cantidad'      => $cant,
                'PrecioCosto'   => $costo,
                'Subtotal'      => $cant * $costo,
            ]);

            $prod = $db->table('SGT_Producto')->where('IdProducto', $idProd)->get()->getRowArray();
            $nuevoStock = ((int) $prod['Stock']) + $cant;

            $db->table('SGT_Producto')->where('IdProducto', $idProd)->update([
                'Stock'         => $nuevoStock,
                'CostoUnitario' => $costo,
            ]);

            $db->table('SGT_KardexMovimiento')->insert([
                'IdProducto'      => $idProd,
                'TipoMovimiento'  => 'ENTRADA',
                'Cantidad'        => $cant,
                'SaldoResultante' => $nuevoStock,
                'Motivo'          => "Compra Proveedor {$json['NumeroComprobante']}",
                'UsuarioIngreso'  => 'admin_catherine',
            ]);
        }

        $db->transComplete();
        return $this->respondCreated(['status' => 'ok', 'IdOrdenCompra' => $idOc]);
    }
}
