-- ============================================================================
-- SYAR / SGTC - Sistema de Administración de Tienda Catherine's
-- Base de Datos MySQL 8.0 (16 Entidades SGT_)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS sgtc_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sgtc_db;

-- 1. SGT_Rol
CREATE TABLE IF NOT EXISTS SGT_Rol (
    IdRol INT AUTO_INCREMENT PRIMARY KEY,
    NombreRol VARCHAR(50) NOT NULL UNIQUE,
    Descripcion VARCHAR(200) NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UsuarioIngreso VARCHAR(50) NOT NULL DEFAULT 'SYSTEM',
    FechaIngreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 2. SGT_Usuario (RF-1.1 a RF-1.4)
CREATE TABLE IF NOT EXISTS SGT_Usuario (
    IdUsuario INT AUTO_INCREMENT PRIMARY KEY,
    IdRol INT NOT NULL,
    NombreUsuario VARCHAR(50) NOT NULL UNIQUE,
    ContrasenaHash VARCHAR(255) NOT NULL,
    Correo VARCHAR(120) NOT NULL UNIQUE,
    TokenRecuperacion VARCHAR(100) NULL,
    ExpiracionToken DATETIME NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UsuarioIngreso VARCHAR(50) NOT NULL DEFAULT 'SYSTEM',
    FechaIngreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UsuarioActualizo VARCHAR(50) NULL,
    FechaActualizo DATETIME NULL,
    CONSTRAINT fk_usuario_rol FOREIGN KEY (IdRol) REFERENCES SGT_Rol(IdRol)
);

-- 3. SGT_Sesion (RF-1.1, RF-1.3)
CREATE TABLE IF NOT EXISTS SGT_Sesion (
    IdSesion INT AUTO_INCREMENT PRIMARY KEY,
    IdUsuario INT NOT NULL,
    TokenJWT TEXT NOT NULL,
    Estado ENUM('ACTIVO', 'INACTIVO') NOT NULL DEFAULT 'ACTIVO',
    FechaInicio DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FechaExpiracion DATETIME NOT NULL,
    CONSTRAINT fk_sesion_usuario FOREIGN KEY (IdUsuario) REFERENCES SGT_Usuario(IdUsuario)
);

-- 4. SGT_Cliente (RF-1.5 a RF-1.9)
CREATE TABLE IF NOT EXISTS SGT_Cliente (
    IdCliente INT AUTO_INCREMENT PRIMARY KEY,
    TipoDocumento ENUM('DNI', 'RUC', 'CE') NOT NULL DEFAULT 'DNI',
    NumeroDocumento VARCHAR(15) NOT NULL UNIQUE,
    Nombres VARCHAR(100) NOT NULL,
    Apellidos VARCHAR(100) NOT NULL,
    Telefono VARCHAR(20) NOT NULL,
    Correo VARCHAR(120) NULL,
    Direccion VARCHAR(200) NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UsuarioIngreso VARCHAR(50) NOT NULL,
    FechaIngreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UsuarioActualizo VARCHAR(50) NULL,
    FechaActualizo DATETIME NULL
);

-- 5. SGT_Categoria (RF-1.15)
CREATE TABLE IF NOT EXISTS SGT_Categoria (
    IdCategoria INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(80) NOT NULL UNIQUE,
    Descripcion VARCHAR(255) NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UsuarioIngreso VARCHAR(50) NOT NULL,
    FechaIngreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 6. SGT_Marca (RF-1.16)
CREATE TABLE IF NOT EXISTS SGT_Marca (
    IdMarca INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(80) NOT NULL UNIQUE,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UsuarioIngreso VARCHAR(50) NOT NULL,
    FechaIngreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 7. SGT_Producto (RF-1.10 a RF-1.14, RF-1.18 a RF-1.20)
CREATE TABLE IF NOT EXISTS SGT_Producto (
    IdProducto INT AUTO_INCREMENT PRIMARY KEY,
    CodigoSKU VARCHAR(30) NOT NULL UNIQUE,
    IdCategoria INT NOT NULL,
    IdMarca INT NOT NULL,
    Nombre VARCHAR(120) NOT NULL,
    Descripcion TEXT NULL,
    Precio DECIMAL(10,2) NOT NULL,
    CostoUnitario DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    Stock INT NOT NULL DEFAULT 0,
    StockMinimo INT NOT NULL DEFAULT 5,
    RequiereLote TINYINT(1) NOT NULL DEFAULT 1,
    ImagenUrl VARCHAR(255) NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UsuarioIngreso VARCHAR(50) NOT NULL,
    FechaIngreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UsuarioActualizo VARCHAR(50) NULL,
    FechaActualizo DATETIME NULL,
    CONSTRAINT fk_prod_cat FOREIGN KEY (IdCategoria) REFERENCES SGT_Categoria(IdCategoria),
    CONSTRAINT fk_prod_marca FOREIGN KEY (IdMarca) REFERENCES SGT_Marca(IdMarca)
);

-- 8. SGT_LoteProducto (RF-1.22 - Política FEFO)
CREATE TABLE IF NOT EXISTS SGT_LoteProducto (
    IdLote INT AUTO_INCREMENT PRIMARY KEY,
    IdProducto INT NOT NULL,
    CodigoLote VARCHAR(50) NOT NULL,
    FechaVencimiento DATE NOT NULL,
    CantidadInicial INT NOT NULL,
    Cantidad INT NOT NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY uq_producto_lote (IdProducto, CodigoLote),
    CONSTRAINT fk_lote_prod FOREIGN KEY (IdProducto) REFERENCES SGT_Producto(IdProducto)
);

-- 9. SGT_KardexMovimiento (RF-1.21, RF-1.27, RF-1.32)
CREATE TABLE IF NOT EXISTS SGT_KardexMovimiento (
    IdMovimiento INT AUTO_INCREMENT PRIMARY KEY,
    IdProducto INT NOT NULL,
    TipoMovimiento ENUM('ENTRADA', 'SALIDA') NOT NULL,
    Cantidad INT NOT NULL,
    SaldoResultante INT NOT NULL,
    Motivo VARCHAR(200) NOT NULL,
    Fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UsuarioIngreso VARCHAR(50) NOT NULL,
    CONSTRAINT fk_kardex_prod FOREIGN KEY (IdProducto) REFERENCES SGT_Producto(IdProducto)
);

-- 10. SGT_Promocion (RF-1.17, RF-1.38, RF-1.39)
CREATE TABLE IF NOT EXISTS SGT_Promocion (
    IdPromocion INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    TipoAplicacion ENUM('PRODUCTO', 'MARCA', 'CATEGORIA') NOT NULL,
    IdReferencia INT NOT NULL,
    PorcentajeDescuento DECIMAL(5,2) NOT NULL,
    FechaInicio DATE NOT NULL,
    FechaFin DATE NOT NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1
);

-- 11. SGT_MetodoPago (RF-1.25)
CREATE TABLE IF NOT EXISTS SGT_MetodoPago (
    IdMetodoPago INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(40) NOT NULL UNIQUE,
    Activo TINYINT(1) NOT NULL DEFAULT 1
);

-- 12. SGT_Venta (RF-1.24, RF-1.26, RF-1.29)
CREATE TABLE IF NOT EXISTS SGT_Venta (
    IdVenta INT AUTO_INCREMENT PRIMARY KEY,
    IdCliente INT NULL,
    IdUsuario INT NOT NULL,
    TipoComprobante ENUM('BOLETA', 'FACTURA', 'TICKET') NOT NULL DEFAULT 'BOLETA',
    NumeroSerie VARCHAR(20) NOT NULL UNIQUE,
    Fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Subtotal DECIMAL(10,2) NOT NULL,
    DescuentoTotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    Igv DECIMAL(10,2) NOT NULL,
    Total DECIMAL(10,2) NOT NULL,
    Estado ENUM('COMPLETADO', 'ANULADO') NOT NULL DEFAULT 'COMPLETADO',
    CONSTRAINT fk_venta_cliente FOREIGN KEY (IdCliente) REFERENCES SGT_Cliente(IdCliente),
    CONSTRAINT fk_venta_usuario FOREIGN KEY (IdUsuario) REFERENCES SGT_Usuario(IdUsuario)
);

-- 13. SGT_VentaDetalle (RF-1.24, RF-1.26)
CREATE TABLE IF NOT EXISTS SGT_VentaDetalle (
    IdVentaDetalle INT AUTO_INCREMENT PRIMARY KEY,
    IdVenta INT NOT NULL,
    IdProducto INT NOT NULL,
    Cantidad INT NOT NULL,
    PrecioUnitario DECIMAL(10,2) NOT NULL,
    DescuentoAplicado DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    Subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_vdet_venta FOREIGN KEY (IdVenta) REFERENCES SGT_Venta(IdVenta),
    CONSTRAINT fk_vdet_prod FOREIGN KEY (IdProducto) REFERENCES SGT_Producto(IdProducto)
);

-- 14. SGT_VentaPago (RF-1.25)
CREATE TABLE IF NOT EXISTS SGT_VentaPago (
    IdVentaPago INT AUTO_INCREMENT PRIMARY KEY,
    IdVenta INT NOT NULL,
    IdMetodoPago INT NOT NULL,
    MontoPagado DECIMAL(10,2) NOT NULL,
    ReferenciaTransaccion VARCHAR(60) NULL,
    CONSTRAINT fk_vpago_venta FOREIGN KEY (IdVenta) REFERENCES SGT_Venta(IdVenta),
    CONSTRAINT fk_vpago_metodo FOREIGN KEY (IdMetodoPago) REFERENCES SGT_MetodoPago(IdMetodoPago)
);

-- 15. SGT_Proveedor (RF-1.30)
CREATE TABLE IF NOT EXISTS SGT_Proveedor (
    IdProveedor INT AUTO_INCREMENT PRIMARY KEY,
    Ruc CHAR(11) NOT NULL UNIQUE,
    RazonSocial VARCHAR(150) NOT NULL,
    Telefono VARCHAR(20) NOT NULL,
    Correo VARCHAR(120) NULL,
    Direccion VARCHAR(200) NULL,
    Activo TINYINT(1) NOT NULL DEFAULT 1,
    UsuarioIngreso VARCHAR(50) NOT NULL,
    FechaIngreso DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 16. SGT_OrdenCompra & SGT_OrdenCompraDetalle (RF-1.31, RF-1.32)
CREATE TABLE IF NOT EXISTS SGT_OrdenCompra (
    IdOrdenCompra INT AUTO_INCREMENT PRIMARY KEY,
    IdProveedor INT NOT NULL,
    IdUsuario INT NOT NULL,
    NumeroComprobante VARCHAR(30) NOT NULL,
    Fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Total DECIMAL(10,2) NOT NULL,
    Estado ENUM('RECIBIDA', 'PENDIENTE') NOT NULL DEFAULT 'RECIBIDA',
    CONSTRAINT fk_oc_prov FOREIGN KEY (IdProveedor) REFERENCES SGT_Proveedor(IdProveedor),
    CONSTRAINT fk_oc_user FOREIGN KEY (IdUsuario) REFERENCES SGT_Usuario(IdUsuario)
);

CREATE TABLE IF NOT EXISTS SGT_OrdenCompraDetalle (
    IdOrdenCompraDetalle INT AUTO_INCREMENT PRIMARY KEY,
    IdOrdenCompra INT NOT NULL,
    IdProducto INT NOT NULL,
    Cantidad INT NOT NULL,
    PrecioCosto DECIMAL(10,2) NOT NULL,
    Subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_ocd_oc FOREIGN KEY (IdOrdenCompra) REFERENCES SGT_OrdenCompra(IdOrdenCompra),
    CONSTRAINT fk_ocd_prod FOREIGN KEY (IdProducto) REFERENCES SGT_Producto(IdProducto)
);
