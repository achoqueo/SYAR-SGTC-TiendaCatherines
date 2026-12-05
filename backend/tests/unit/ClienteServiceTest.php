<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\ClienteModel;
use App\Services\ClienteService;
use InvalidArgumentException;
use RuntimeException;

class ClienteServiceTest extends TestCase
{
    public function testRegistrarClienteExitoso(): void
    {
        $mockModel = $this->createMock(ClienteModel::class);
        $mockModel->method('existeDocumento')->with('72458910')->willReturn(false);
        $mockModel->method('insert')->willReturn(1);

        $service = new ClienteService($mockModel);
        $resultado = $service->registrarCliente([
            'TipoDocumento'   => 'DNI',
            'NumeroDocumento' => '72458910',
            'Nombres'         => 'Alexandra',
            'Apellidos'       => 'Choque',
            'Telefono'        => '952001122',
            'Correo'          => 'alexandra@catherines.pe',
        ]);

        $this->assertEquals(1, $resultado['IdCliente']);
        $this->assertEquals('Alexandra', $resultado['Nombres']);
    }

    public function testRechazaDniInvalido(): void
    {
        $mockModel = $this->createMock(ClienteModel::class);
        $service = new ClienteService($mockModel);

        $this->expectException(InvalidArgumentException::class);
        $service->registrarCliente([
            'TipoDocumento'   => 'DNI',
            'NumeroDocumento' => '123',
            'Nombres'         => 'Ana',
            'Apellidos'       => 'Perez',
            'Telefono'        => '999888777',
        ]);
    }

    public function testRechazaDocumentoDuplicado(): void
    {
        $mockModel = $this->createMock(ClienteModel::class);
        $mockModel->method('existeDocumento')->with('72458910')->willReturn(true);

        $service = new ClienteService($mockModel);

        $this->expectException(RuntimeException::class);
        $service->registrarCliente([
            'TipoDocumento'   => 'DNI',
            'NumeroDocumento' => '72458910',
            'Nombres'         => 'Alexandra',
            'Apellidos'       => 'Choque',
            'Telefono'        => '952001122',
        ]);
    }
}
