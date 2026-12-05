<?php

namespace App\Services;

use App\Models\ClienteModel;
use InvalidArgumentException;
use RuntimeException;

class ClienteService
{
    protected ClienteModel $clienteModel;

    public function __construct(?ClienteModel $clienteModel = null)
    {
        $this->clienteModel = $clienteModel ?? new ClienteModel();
    }

    public function registrarCliente(array $data, string $usuarioActual = 'admin_catherine'): array
    {
        $tipoDoc   = strtoupper(trim($data['TipoDocumento'] ?? 'DNI'));
        $numDoc    = trim($data['NumeroDocumento'] ?? '');
        $nombres   = trim($data['Nombres'] ?? '');
        $apellidos = trim($data['Apellidos'] ?? '');
        $telefono  = trim($data['Telefono'] ?? '');
        $correo    = trim($data['Correo'] ?? '');

        if ($numDoc === '' || $nombres === '' || $apellidos === '' || $telefono === '') {
            throw new InvalidArgumentException('Todos los campos obligatorios deben completarse.');
        }

        if ($tipoDoc === 'DNI' && !preg_match('/^\d{8}$/', $numDoc)) {
            throw new InvalidArgumentException('El DNI debe tener exactamente 8 dígitos numéricos.');
        }

        if ($tipoDoc === 'RUC' && !preg_match('/^\d{11}$/', $numDoc)) {
            throw new InvalidArgumentException('El RUC debe tener exactamente 11 dígitos numéricos.');
        }

        if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('El correo electrónico no tiene un formato válido.');
        }

        if ($this->clienteModel->existeDocumento($numDoc)) {
            throw new RuntimeException('Error al registrar cliente: el documento ya se encuentra registrado.');
        }

        $payload = [
            'TipoDocumento'   => $tipoDoc,
            'NumeroDocumento' => $numDoc,
            'Nombres'         => $nombres,
            'Apellidos'       => $apellidos,
            'Telefono'        => $telefono,
            'Correo'          => $correo !== '' ? $correo : null,
            'Direccion'       => trim($data['Direccion'] ?? '') ?: null,
            'Activo'          => 1,
            'UsuarioIngreso'  => $usuarioActual,
        ];

        $id = $this->clienteModel->insert($payload);
        $payload['IdCliente'] = $id;

        return $payload;
    }

    public function actualizarCliente(int $idCliente, array $data, string $usuarioActual = 'admin_catherine'): array
    {
        $existente = $this->clienteModel->find($idCliente);
        if (!$existente) {
            throw new RuntimeException('Cliente no encontrado.');
        }

        $numDoc = trim($data['NumeroDocumento'] ?? $existente['NumeroDocumento']);
        if ($this->clienteModel->existeDocumento($numDoc, $idCliente)) {
            throw new RuntimeException('El número de documento ya pertenece a otro cliente.');
        }

        $updateData = [
            'TipoDocumento'    => strtoupper(trim($data['TipoDocumento'] ?? $existente['TipoDocumento'])),
            'NumeroDocumento'  => $numDoc,
            'Nombres'          => trim($data['Nombres'] ?? $existente['Nombres']),
            'Apellidos'        => trim($data['Apellidos'] ?? $existente['Apellidos']),
            'Telefono'         => trim($data['Telefono'] ?? $existente['Telefono']),
            'Correo'           => trim($data['Correo'] ?? '') ?: null,
            'Direccion'        => trim($data['Direccion'] ?? '') ?: null,
            'UsuarioActualizo' => $usuarioActual,
            'FechaActualizo'   => date('Y-m-d H:i:s'),
        ];

        $this->clienteModel->update($idCliente, $updateData);
        return array_merge($existente, $updateData);
    }
}
