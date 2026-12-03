<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'SGT_Usuario';
    protected $primaryKey = 'IdUsuario';
    protected $allowedFields = [
        'IdRol', 'NombreUsuario', 'ContrasenaHash', 'Correo',
        'TokenRecuperacion', 'ExpiracionToken', 'Activo',
        'UsuarioIngreso', 'UsuarioActualizo', 'FechaActualizo'
    ];
}
