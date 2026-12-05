<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table = 'SGT_Producto';
    protected $primaryKey = 'IdProducto';
    protected $allowedFields = [
        'CodigoSKU', 'IdCategoria', 'IdMarca', 'Nombre', 'Descripcion',
        'Precio', 'CostoUnitario', 'Stock', 'StockMinimo', 'RequiereLote',
        'ImagenUrl', 'Activo', 'UsuarioIngreso', 'UsuarioActualizo', 'FechaActualizo'
    ];

    public function listarConRelaciones(): array
    {
        return $this->select('SGT_Producto.*, SGT_Categoria.Nombre AS CategoriaNombre, SGT_Marca.Nombre AS MarcaNombre')
            ->join('SGT_Categoria', 'SGT_Categoria.IdCategoria = SGT_Producto.IdCategoria')
            ->join('SGT_Marca', 'SGT_Marca.IdMarca = SGT_Producto.IdMarca')
            ->where('SGT_Producto.Activo', 1)
            ->orderBy('SGT_Producto.IdProducto', 'DESC')
            ->findAll();
    }
}
