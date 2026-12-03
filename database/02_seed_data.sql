USE sgtc_db;

INSERT INTO SGT_Rol (NombreRol, Descripcion) VALUES
('Administrador', 'Acceso total a los 8 módulos de Tienda Catherine''s'),
('Vendedor', 'Acceso a Punto de Venta POS, Clientes y Consultas');

-- Contraseña por defecto: Catherine2026! (hash bcrypt)
INSERT INTO SGT_Usuario (IdRol, NombreUsuario, ContrasenaHash, Correo) VALUES
(1, 'admin_catherine', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@catherines.pe');

INSERT INTO SGT_MetodoPago (Nombre) VALUES
('Efectivo'), ('Yape'), ('Plin'), ('Tarjeta');

INSERT INTO SGT_Categoria (Nombre, Descripcion, UsuarioIngreso) VALUES
('Maquillaje', 'Labiales, tintas, bases, rubores y delineadores', 'admin_catherine'),
('Skincare', 'Limpiadores faciales, sérums hidratantes y bloqueadores', 'admin_catherine'),
('Capilar', 'Shampoos sin sal, mascarillas nutritivas y aceites', 'admin_catherine'),
('Fragancias', 'Body splashes, colonias y perfumes florales', 'admin_catherine');

INSERT INTO SGT_Marca (Nombre, UsuarioIngreso) VALUES
('Catherine''s Glow', 'admin_catherine'),
('Natura', 'admin_catherine'),
('Ésika', 'admin_catherine'),
('La Roche-Posay', 'admin_catherine');

INSERT INTO SGT_Cliente (TipoDocumento, NumeroDocumento, Nombres, Apellidos, Telefono, Correo, Direccion, UsuarioIngreso) VALUES
('DNI', '72458910', 'Alexandra', 'Choque', '952001122', 'alexandra@catherines.pe', 'Av. Bolognesi 450, Tacna', 'admin_catherine'),
('DNI', '45891234', 'Valeria', 'Mendoza', '987654321', 'valeria.m@gmail.com', 'Calle Zela 210, Tacna', 'admin_catherine'),
('RUC', '20601234567', 'Salón Belleza', 'Glamour E.I.R.L.', '952112233', 'compras@glamour.pe', 'Av. San Martín 780, Tacna', 'admin_catherine');

INSERT INTO SGT_Producto (CodigoSKU, IdCategoria, IdMarca, Nombre, Descripcion, Precio, CostoUnitario, Stock, StockMinimo, RequiereLote, UsuarioIngreso) VALUES
('CAT-MAQ-001', 1, 1, 'Tinta Ya! (Burgundy)', 'Tinta de labios y mejillas larga duración tono Burgundy 10ml', 25.00, 13.50, 24, 6, 1, 'admin_catherine'),
('CAT-SKN-002', 2, 4, 'Sérum Ácido Hialurónico 30ml', 'Hidratación profunda con vitamina B5 para todo tipo de piel', 89.00, 52.00, 8, 5, 1, 'admin_catherine'),
('CAT-MAQ-003', 1, 3, 'Máscara de Pestañas Mega Full', 'Efecto volumen extremo resistente al agua 8g', 38.00, 20.00, 4, 5, 1, 'admin_catherine'),
('CAT-CAP-004', 3, 2, 'Óleo Reparador Lumina 100ml', 'Aceite capilar antifrizz con brillo intenso', 54.00, 31.00, 15, 5, 1, 'admin_catherine'),
('CAT-FRG-005', 4, 1, 'Body Splash Vainilla & Orquídea', 'Bruma corporal refrescante 200ml', 42.00, 22.00, 18, 5, 1, 'admin_catherine');

INSERT INTO SGT_LoteProducto (IdProducto, CodigoLote, FechaVencimiento, CantidadInicial, Cantidad) VALUES
(1, 'LOT-TY-2026A', '2027-01-25', 10, 10),
(1, 'LOT-TY-2027B', '2027-08-15', 14, 14),
(2, 'LOT-SR-2026', '2027-03-10', 8, 8),
(3, 'LOT-MP-2026', '2027-01-18', 4, 4),
(4, 'LOT-OL-2027', '2027-11-30', 15, 15),
(5, 'LOT-BS-2027', '2027-09-20', 18, 18);

INSERT INTO SGT_Promocion (Nombre, TipoAplicacion, IdReferencia, PorcentajeDescuento, FechaInicio, FechaFin, Activo) VALUES
('Promo Tinta Ya! 10% OFF', 'PRODUCTO', 1, 10.00, '2026-01-01', '2027-12-31', 1),
('Festival Skincare 15% OFF', 'CATEGORIA', 2, 15.00, '2026-01-01', '2027-12-31', 1);

INSERT INTO SGT_Proveedor (Ruc, RazonSocial, Telefono, Correo, Direccion, UsuarioIngreso) VALUES
('20512345678', 'Distribuidora Cosmética del Sur S.A.C.', '052-412345', 'ventas@cosmeticasur.pe', 'Parque Industrial Mz C Lt 4, Tacna', 'admin_catherine'),
('20609876543', 'Importaciones Glow Perú S.R.L.', '987112233', 'pedidos@glowperu.pe', 'Av. Javier Prado 1420, Lima', 'admin_catherine');
