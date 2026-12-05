<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use Config\Database;

class CatalogoController extends ResourceController
{
    protected $format = 'json';

    public function categorias()
    {
        $db = Database::connect();
        return $this->respond(['status' => 'ok', 'data' => $db->table('SGT_Categoria')->where('Activo', 1)->get()->getResultArray()]);
    }

    public function crearCategoria()
    {
        $json = $this->request->getJSON(true) ?? [];
        $db = Database::connect();
        $db->table('SGT_Categoria')->insert([
            'Nombre' => $json['Nombre'],
            'Descripcion' => $json['Descripcion'] ?? null,
            'UsuarioIngreso' => 'admin_catherine',
        ]);
        return $this->respondCreated(['status' => 'ok']);
    }

    public function marcas()
    {
        $db = Database::connect();
        return $this->respond(['status' => 'ok', 'data' => $db->table('SGT_Marca')->where('Activo', 1)->get()->getResultArray()]);
    }

    public function crearMarca()
    {
        $json = $this->request->getJSON(true) ?? [];
        $db = Database::connect();
        $db->table('SGT_Marca')->insert([
            'Nombre' => $json['Nombre'],
            'UsuarioIngreso' => 'admin_catherine',
        ]);
        return $this->respondCreated(['status' => 'ok']);
    }

    public function promociones()
    {
        $db = Database::connect();
        return $this->respond(['status' => 'ok', 'data' => $db->table('SGT_Promocion')->where('Activo', 1)->get()->getResultArray()]);
    }

    public function crearPromocion()
    {
        $json = $this->request->getJSON(true) ?? [];
        $db = Database::connect();
        $db->table('SGT_Promocion')->insert($json);
        return $this->respondCreated(['status' => 'ok']);
    }
}
