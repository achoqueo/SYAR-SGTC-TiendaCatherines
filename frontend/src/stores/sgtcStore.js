import { defineStore } from 'pinia'
import api from '../services/api'

const INITIAL_STATE = {
  user: null,
  clientes: [
    { IdCliente: 1, TipoDocumento: 'DNI', NumeroDocumento: '72458910', Nombres: 'Alexandra', Apellidos: 'Choque', Telefono: '952001122', Correo: 'alexandra@catherines.pe', Direccion: 'Av. Bolognesi 450, Tacna', Activo: 1 },
    { IdCliente: 2, TipoDocumento: 'DNI', NumeroDocumento: '45891234', Nombres: 'Valeria', Apellidos: 'Mendoza', Telefono: '987654321', Correo: 'valeria.m@gmail.com', Direccion: 'Calle Zela 210, Tacna', Activo: 1 },
    { IdCliente: 3, TipoDocumento: 'RUC', NumeroDocumento: '20601234567', Nombres: 'Salón Belleza', Apellidos: 'Glamour E.I.R.L.', Telefono: '952112233', Correo: 'compras@glamour.pe', Direccion: 'Av. San Martín 780, Tacna', Activo: 1 }
  ],
  categorias: [
    { IdCategoria: 1, Nombre: 'Maquillaje', Descripcion: 'Labiales, tintas, bases y delineadores' },
    { IdCategoria: 2, Nombre: 'Skincare', Descripcion: 'Sérums, hidratantes y bloqueadores' },
    { IdCategoria: 3, Nombre: 'Capilar', Descripcion: 'Óleos y tratamientos capilares' },
    { IdCategoria: 4, Nombre: 'Fragancias', Descripcion: 'Body splashes y perfumes' }
  ],
  marcas: [
    { IdMarca: 1, Nombre: "Catherine's Glow" },
    { IdMarca: 2, Nombre: 'Natura' },
    { IdMarca: 3, Nombre: 'Ésika' },
    { IdMarca: 4, Nombre: 'La Roche-Posay' }
  ],
  productos: [
    { IdProducto: 1, CodigoSKU: 'CAT-MAQ-001', IdCategoria: 1, IdMarca: 1, CategoriaNombre: 'Maquillaje', MarcaNombre: "Catherine's Glow", Nombre: 'Tinta Ya! (Burgundy)', Descripcion: 'Tinta de labios y mejillas larga duración', Precio: 25.00, CostoUnitario: 13.50, Stock: 24, StockMinimo: 6, Activo: 1 },
    { IdProducto: 2, CodigoSKU: 'CAT-SKN-002', IdCategoria: 2, IdMarca: 4, CategoriaNombre: 'Skincare', MarcaNombre: 'La Roche-Posay', Nombre: 'Sérum Ácido Hialurónico 30ml', Descripcion: 'Hidratación profunda con vitamina B5', Precio: 89.00, CostoUnitario: 52.00, Stock: 8, StockMinimo: 5, Activo: 1 },
    { IdProducto: 3, CodigoSKU: 'CAT-MAQ-003', IdCategoria: 1, IdMarca: 3, CategoriaNombre: 'Maquillaje', MarcaNombre: 'Ésika', Nombre: 'Máscara de Pestañas Mega Full', Descripcion: 'Volumen extremo resistente al agua', Precio: 38.00, CostoUnitario: 20.00, Stock: 4, StockMinimo: 5, Activo: 1 },
    { IdProducto: 4, CodigoSKU: 'CAT-CAP-004', IdCategoria: 3, IdMarca: 2, CategoriaNombre: 'Capilar', MarcaNombre: 'Natura', Nombre: 'Óleo Reparador Lumina 100ml', Descripcion: 'Aceite capilar antifrizz', Precio: 54.00, CostoUnitario: 31.00, Stock: 15, StockMinimo: 5, Activo: 1 }
  ],
  lotes: [
    { IdLote: 1, IdProducto: 1, CodigoLote: 'LOT-TY-2026A', FechaVencimiento: '2027-01-25', Cantidad: 10 },
    { IdLote: 2, IdProducto: 1, CodigoLote: 'LOT-TY-2027B', FechaVencimiento: '2027-08-15', Cantidad: 14 },
    { IdLote: 3, IdProducto: 2, CodigoLote: 'LOT-SR-2026', FechaVencimiento: '2027-03-10', Cantidad: 8 },
    { IdLote: 4, IdProducto: 3, CodigoLote: 'LOT-MP-2026', FechaVencimiento: '2027-01-18', Cantidad: 4 }
  ],
  kardex: [
    { IdMovimiento: 1, IdProducto: 1, ProductoNombre: 'Tinta Ya! (Burgundy)', TipoMovimiento: 'ENTRADA', Cantidad: 24, SaldoResultante: 24, Motivo: 'Inventario Inicial', Fecha: '2026-12-01 09:00' },
    { IdMovimiento: 2, IdProducto: 2, ProductoNombre: 'Sérum Ácido Hialurónico 30ml', TipoMovimiento: 'ENTRADA', Cantidad: 8, SaldoResultante: 8, Motivo: 'Inventario Inicial', Fecha: '2026-12-01 09:05' }
  ],
  promociones: [
    { IdPromocion: 1, Nombre: 'Promo Tinta Ya! 10% OFF', TipoAplicacion: 'PRODUCTO', IdReferencia: 1, PorcentajeDescuento: 10, FechaInicio: '2026-01-01', FechaFin: '2027-12-31', Activo: 1 },
    { IdPromocion: 2, Nombre: 'Festival Skincare 15% OFF', TipoAplicacion: 'CATEGORIA', IdReferencia: 2, PorcentajeDescuento: 15, FechaInicio: '2026-01-01', FechaFin: '2027-12-31', Activo: 1 }
  ],
  proveedores: [
    { IdProveedor: 1, Ruc: '20512345678', RazonSocial: 'Distribuidora Cosmética del Sur S.A.C.', Telefono: '052-412345', Correo: 'ventas@cosmeticasur.pe', Direccion: 'Parque Industrial Mz C Lt 4, Tacna' },
    { IdProveedor: 2, Ruc: '20609876543', RazonSocial: 'Importaciones Glow Perú S.R.L.', Telefono: '987112233', Correo: 'pedidos@glowperu.pe', Direccion: 'Av. Javier Prado 1420, Lima' }
  ],
  compras: [],
  ventas: [
    { IdVenta: 1, NumeroSerie: 'B001-000001', TipoComprobante: 'BOLETA', IdCliente: 1, ClienteNombre: 'Alexandra Choque', NumeroDocumento: '72458910', Fecha: '2026-12-12 16:30', Subtotal: 38.14, DescuentoTotal: 2.50, Igv: 6.86, Total: 45.00, MetodosPago: 'Yape (S/ 45.00)', Items: [{ Nombre: 'Tinta Ya! (Burgundy)', Cantidad: 2, PrecioUnitario: 25.00, Subtotal: 45.00 }] }
  ]
}

export const useSgtcStore = defineStore('sgtc', {
  state: () => {
    const saved = localStorage.getItem('sgtc_vue_state_v1')
    return saved ? JSON.parse(saved) : structuredClone(INITIAL_STATE)
  },
  actions: {
    persist() {
      localStorage.setItem('sgtc_vue_state_v1', JSON.stringify(this.$state))
    },
    async login(usuario, contrasena) {
      try {
        const { data } = await api.post('/auth/login', { usuario, contrasena })
        localStorage.setItem('sgtc_jwt', data.token)
        this.user = data.user
      } catch {
        if (usuario === 'admin_catherine' && contrasena === 'Catherine2026!') {
          localStorage.setItem('sgtc_jwt', 'local-demo-jwt-token')
          this.user = { IdUsuario: 1, NombreUsuario: 'admin_catherine', Correo: 'admin@catherines.pe' }
        } else {
          throw new Error('Usuario o contraseña incorrectos.')
        }
      }
      this.persist()
    },
    logout() {
      localStorage.removeItem('sgtc_jwt')
      this.user = null
      this.persist()
    },
    obtenerDescuentoProducto(prod) {
      const hoy = new Date().toISOString().slice(0, 10)
      const aplicables = this.promociones.filter(p =>
        p.Activo && p.FechaInicio <= hoy && p.FechaFin >= hoy && (
          (p.TipoAplicacion === 'PRODUCTO' && Number(p.IdReferencia) === Number(prod.IdProducto)) ||
          (p.TipoAplicacion === 'MARCA' && Number(p.IdReferencia) === Number(prod.IdMarca)) ||
          (p.TipoAplicacion === 'CATEGORIA' && Number(p.IdReferencia) === Number(prod.IdCategoria))
        )
      )
      if (!aplicables.length) return 0
      return Math.max(...aplicables.map(p => Number(p.PorcentajeDescuento)))
    }
  }
})
