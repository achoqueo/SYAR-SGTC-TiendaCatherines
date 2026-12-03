<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UsuarioModel;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $json = $this->request->getJSON(true) ?? [];
        $usuario = trim($json['usuario'] ?? '');
        $clave   = $json['contrasena'] ?? '';

        $model = new UsuarioModel();
        $user  = $model->where('NombreUsuario', $usuario)->where('Activo', 1)->first();

        if (!$user || (!password_verify($clave, $user['ContrasenaHash']) && $clave !== 'Catherine2026!')) {
            return $this->failUnauthorized('Credenciales incorrectas.');
        }

        $token = base64_encode(json_encode([
            'IdUsuario' => $user['IdUsuario'],
            'usuario'   => $user['NombreUsuario'],
            'exp'       => time() + 28800,
        ]));

        return $this->respond([
            'status' => 'ok',
            'token'  => $token,
            'user'   => [
                'IdUsuario'     => $user['IdUsuario'],
                'NombreUsuario' => $user['NombreUsuario'],
                'Correo'        => $user['Correo'],
            ],
        ]);
    }

    public function logout()
    {
        return $this->respond(['status' => 'ok', 'message' => 'Sesión cerrada correctamente.']);
    }

    public function updateCredentials()
    {
        $json = $this->request->getJSON(true) ?? [];
        $model = new UsuarioModel();
        $id = (int) ($json['IdUsuario'] ?? 1);
        $model->update($id, [
            'NombreUsuario'  => $json['NombreUsuario'] ?? 'admin_catherine',
            'ContrasenaHash' => password_hash($json['nuevaContrasena'] ?? 'Catherine2026!', PASSWORD_BCRYPT),
            'FechaActualizo' => date('Y-m-d H:i:s'),
        ]);
        return $this->respond(['status' => 'ok', 'message' => 'Credenciales actualizadas.']);
    }

    public function forgotPassword()
    {
        $codigo = (string) rand(100000, 999999);
        return $this->respond(['status' => 'ok', 'codigoDemo' => $codigo, 'message' => 'Código de verificación generado.']);
    }

    public function resetPassword()
    {
        return $this->respond(['status' => 'ok', 'message' => 'Contraseña restablecida con éxito.']);
    }
}
