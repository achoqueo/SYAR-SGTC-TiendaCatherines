<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ClienteModel;
use App\Services\ClienteService;
use InvalidArgumentException;
use RuntimeException;

class ClienteController extends ResourceController
{
    protected $format = 'json';
    protected ClienteModel $clienteModel;
    protected ClienteService $clienteService;

    public function __construct()
    {
        $this->clienteModel   = new ClienteModel();
        $this->clienteService = new ClienteService($this->clienteModel);
    }

    public function index()
    {
        $q = $this->request->getGet('q');
        return $this->respond(['status' => 'ok', 'data' => $this->clienteModel->buscar($q)]);
    }

    public function show($id = null)
    {
        $cliente = $this->clienteModel->find((int) $id);
        if (!$cliente) {
            return $this->failNotFound('Cliente no encontrado.');
        }
        return $this->respond(['status' => 'ok', 'data' => $cliente]);
    }

    public function create()
    {
        try {
            $json = $this->request->getJSON(true) ?? $this->request->getPost();
            $cliente = $this->clienteService->registrarCliente($json);
            return $this->respondCreated([
                'status'  => 'ok',
                'message' => 'Cliente registrado exitosamente.',
                'data'    => $cliente,
            ]);
        } catch (InvalidArgumentException $e) {
            return $this->failValidationErrors($e->getMessage());
        } catch (RuntimeException $e) {
            return $this->failResourceExists($e->getMessage());
        }
    }

    public function update($id = null)
    {
        try {
            $json = $this->request->getJSON(true) ?? [];
            $cliente = $this->clienteService->actualizarCliente((int) $id, $json);
            return $this->respond(['status' => 'ok', 'message' => 'Cliente actualizado.', 'data' => $cliente]);
        } catch (RuntimeException $e) {
            return $this->failValidationErrors($e->getMessage());
        }
    }
}
