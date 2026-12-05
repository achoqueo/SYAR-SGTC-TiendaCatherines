<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ProductoModel;
use Config\Database;

class ProductoController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $model = new ProductoModel();
        return $this->respond(['status' => 'ok', 'data' => $model->listarConRelaciones()]);
    }

    public function create()
    {
        $json = $this->request->getJSON(true) ?? [];
        $model = new ProductoModel();
        $json['UsuarioIngreso'] = 'admin_catherine';
        $json['Activo'] = 1;
        $id = $model->insert($json);

        if (!empty($json['Stock']) && (int) $json['Stock'] > 0) {
            $db = Database::connect();
            $db->table('SGT_KardexMovimiento')->insert([
                'IdProducto'      => $id,
                'TipoMovimiento'  => 'ENTRADA',
                'Cantidad'        => (int) $json['Stock'],
                'SaldoResultante' => (int) $json['Stock'],
                'Motivo'          => 'Stock inicial de registro de producto',
                'UsuarioIngreso'  => 'admin_catherine',
            ]);
        }

        return $this->respondCreated(['status' => 'ok', 'IdProducto' => $id]);
    }

    public function update($id = null)
    {
        $json = $this->request->getJSON(true) ?? [];
        $model = new ProductoModel();
        $json['FechaActualizo'] = date('Y-m-d H:i:s');
        $model->update((int) $id, $json);
        return $this->respond(['status' => 'ok', 'message' => 'Producto actualizado.']);
    }

    public function deactivate($id = null)
    {
        $model = new ProductoModel();
        $model->update((int) $id, ['Activo' => 0, 'FechaActualizo' => date('Y-m-d H:i:s')]);
        return $this->respond(['status' => 'ok', 'message' => 'Producto desactivado lógicamente.']);
    }
}
