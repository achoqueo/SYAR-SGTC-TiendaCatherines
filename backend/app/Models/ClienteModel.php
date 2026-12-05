<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table = 'SGT_Cliente';
    protected $primaryKey = 'IdCliente';
    protected $allowedFields = [
        'TipoDocumento', 'NumeroDocumento', 'Nombres', 'Apellidos',
        'Telefono', 'Correo', 'Direccion', 'Activo',
        'UsuarioIngreso', 'UsuarioActualizo', 'FechaActualizo'
    ];

    public function existeDocumento(string $numeroDocumento, ?int $ignorarId = null): bool
    {
        $builder = $this->where('NumeroDocumento', $numeroDocumento);
        if ($ignorarId !== null) {
            $builder->where('IdCliente !=', $ignorarId);
        }
        return $builder->countAllResults() > 0;
    }

    public function buscar(?string $termino = null): array
    {
        $builder = $this->where('Activo', 1)->orderBy('IdCliente', 'DESC');
        if ($termino !== null && trim($termino) !== '') {
            $q = trim($termino);
            $builder->groupStart()
                ->like('Nombres', $q)
                ->orLike('Apellidos', $q)
                ->orLike('NumeroDocumento', $q)
                ->orLike('Telefono', $q)
                ->orLike('Correo', $q)
                ->groupEnd();
        }
        return $builder->findAll();
    }
}
