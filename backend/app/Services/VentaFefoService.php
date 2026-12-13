<?php

namespace App\Services;

use Config\Database;
use RuntimeException;

class VentaFefoService
{
    /**
     * Registra una venta transaccional aplicando promociones vigentes,
     * descontando lotes bajo política FEFO (First Expired, First Out)
     * y registrando salidas en SGT_KardexMovimiento.
     */
    public function procesarVenta(array $payload): array
    {
        $db = Database::connect();
        $db->transStart();

        $items = $payload['items'] ?? [];
        $pagos = $payload['pagos'] ?? [];
        if (empty($items)) {
            throw new RuntimeException('El carrito de venta no puede estar vacío.');
        }

        $totalBruto = 0;
        $descuentoTotal = 0;
        $detallesPreparados = [];

        foreach ($items as $item) {
            $idProd = (int) $item['IdProducto'];
            $cant   = (int) $item['Cantidad'];

            $producto = $db->table('SGT_Producto')->where('IdProducto', $idProd)->get()->getRowArray();
            if (!$producto || (int) $producto['Stock'] < $cant) {
                throw new RuntimeException("Stock insuficiente para el producto ID {$idProd}.");
            }

            // Buscar promoción vigente (RF-1.39)
            $hoy = date('Y-m-d');
            $promo = $db->table('SGT_Promocion')
                ->where('Activo', 1)
                ->where('FechaInicio <=', $hoy)
                ->where('FechaFin >=', $hoy)
                ->groupStart()
                    ->where(['TipoAplicacion' => 'PRODUCTO', 'IdReferencia' => $idProd])
                    ->orWhere(['TipoAplicacion' => 'MARCA', 'IdReferencia' => $producto['IdMarca']])
                    ->orWhere(['TipoAplicacion' => 'CATEGORIA', 'IdReferencia' => $producto['IdCategoria']])
                ->groupEnd()
                ->orderBy('PorcentajeDescuento', 'DESC')
                ->get()->getRowArray();

            $precioUnit = (float) $producto['Precio'];
            $porcDesc   = $promo ? (float) $promo['PorcentajeDescuento'] : 0.0;
            $descLinea  = round(($precioUnit * $cant) * ($porcDesc / 100), 2);
            $subLinea   = round(($precioUnit * $cant) - $descLinea, 2);

            $totalBruto += ($precioUnit * $cant);
            $descuentoTotal += $descLinea;

            $detallesPreparados[] = [
                'producto' => $producto,
                'Cantidad' => $cant,
                'PrecioUnitario' => $precioUnit,
                'DescuentoAplicado' => $descLinea,
                'Subtotal' => $subLinea,
            ];
        }

        $totalFinal = round($totalBruto - $descuentoTotal, 2);
        $subtotalSinIgv = round($totalFinal / 1.18, 2);
        $igv = round($totalFinal - $subtotalSinIgv, 2);

        $tipoComp = $payload['TipoComprobante'] ?? 'BOLETA';
        $prefijo  = $tipoComp === 'FACTURA' ? 'F001' : ($tipoComp === 'TICKET' ? 'T001' : 'B001');
        $serie    = $prefijo . '-' . str_pad((string) rand(100, 999999), 6, '0', STR_PAD_LEFT);

        $db->table('SGT_Venta')->insert([
            'IdCliente'       => $payload['IdCliente'] ?? null,
            'IdUsuario'       => $payload['IdUsuario'] ?? 1,
            'TipoComprobante' => $tipoComp,
            'NumeroSerie'     => $serie,
            'Subtotal'        => $subtotalSinIgv,
            'DescuentoTotal'  => $descuentoTotal,
            'Igv'             => $igv,
            'Total'           => $totalFinal,
            'Estado'          => 'COMPLETADO',
        ]);
        $idVenta = $db->insertID();

        foreach ($detallesPreparados as $det) {
            $prod = $det['producto'];
            $cant = $det['Cantidad'];

            $db->table('SGT_VentaDetalle')->insert([
                'IdVenta'           => $idVenta,
                'IdProducto'        => $prod['IdProducto'],
                'Cantidad'          => $cant,
                'PrecioUnitario'    => $det['PrecioUnitario'],
                'DescuentoAplicado' => $det['DescuentoAplicado'],
                'Subtotal'          => $det['Subtotal'],
            ]);

            // Descuento de lotes por política FEFO (RF-1.22 & RF-1.27)
            $pendiente = $cant;
            $lotes = $db->table('SGT_LoteProducto')
                ->where('IdProducto', $prod['IdProducto'])
                ->where('Cantidad >', 0)
                ->orderBy('FechaVencimiento', 'ASC')
                ->get()->getResultArray();

            foreach ($lotes as $lote) {
                if ($pendiente <= 0) break;
                $tomar = min((int) $lote['Cantidad'], $pendiente);
                $db->table('SGT_LoteProducto')
                    ->where('IdLote', $lote['IdLote'])
                    ->update(['Cantidad' => (int) $lote['Cantidad'] - $tomar]);
                $pendiente -= $tomar;
            }

            $nuevoStock = (int) $prod['Stock'] - $cant;
            $db->table('SGT_Producto')
                ->where('IdProducto', $prod['IdProducto'])
                ->update(['Stock' => $nuevoStock]);

            $db->table('SGT_KardexMovimiento')->insert([
                'IdProducto'      => $prod['IdProducto'],
                'TipoMovimiento'  => 'SALIDA',
                'Cantidad'        => $cant,
                'SaldoResultante' => $nuevoStock,
                'Motivo'          => "Venta POS {$serie}",
                'UsuarioIngreso'  => 'admin_catherine',
            ]);
        }

        foreach ($pagos as $pago) {
            $db->table('SGT_VentaPago')->insert([
                'IdVenta'               => $idVenta,
                'IdMetodoPago'          => $pago['IdMetodoPago'] ?? 1,
                'MontoPagado'           => $pago['MontoPagado'],
                'ReferenciaTransaccion' => $pago['ReferenciaTransaccion'] ?? null,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new RuntimeException('Error en la transacción de venta.');
        }

        return [
            'IdVenta'     => $idVenta,
            'NumeroSerie' => $serie,
            'Total'       => $totalFinal,
            'Igv'         => $igv,
        ];
    }
}
