# SYAR / SGTC - Sistema de Administración de Tienda Catherine's

## Descripción del proyecto
El sistema gestiona de forma interna las ventas (POS con lógica FEFO), clientes, catálogo, promociones, compras e inventarios de la Tienda Catherine's.

## Estado de Funcionalidad (Cobertura Completa de 8 Módulos / 39 RF)
- **Sprint 1 (Base Clean Code + PHPUnit):** `HU-005 (RF-05)` - Registrador Cliente con validación estricta y pruebas unitarias.
- **Módulos Implementados (Paquetes UML):**
  1. **Módulo 01:** Gestión de Usuarios y Acceso (`RF-1.1` a `RF-1.4`)
  2. **Módulo 02:** Gestión de Clientes (`RF-1.5` a `RF-1.9`)
  3. **Módulo 03:** Productos, Categorías, Marcas y Promociones (`RF-1.10` a `RF-1.17`)
  4. **Módulo 04:** Gestión de Inventario, Lotes FEFO y Kardex (`RF-1.18` a `RF-1.23`)
  5. **Módulo 05:** Gestión de Ventas POS y Comprobantes (`RF-1.24` a `RF-1.29`)
  6. **Módulo 06:** Proveedores y Órdenes de Compra (`RF-1.30` a `RF-1.32`)
  7. **Módulo 07:** Reportes y Dashboard Administrativo (`RF-1.33` a `RF-1.37`)
  8. **Módulo 08:** Promociones y Control Comercial en Caja (`RF-1.38` a `RF-1.39`)

## Requisitos del Sistema
- **Backend:** PHP >= 8.1 / Framework CodeIgniter 4
- **Interfaz de usuario:** Vue.js 3 (Vite + Vue Router + Pinia + Axios)
- **Base de Datos:** MySQL 8.0

## Pasos de Instalación y Ejecución

### 1. Clonar el repositorio
```bash
git clone <https://github.com/achoqueo/SYAR-SGTC-TiendaCatherines.git>
cd Trabajo_tiendaC
```

### 2. Configurar Base de Datos (MySQL 8.0)
```bash
mysql -u root -p < database/01_schema_sgtc.sql
mysql -u root -p sgtc_db < database/02_seed_data.sql
```

### 3. Ejecutar Backend (CodeIgniter 4)
```bash
cd backend
composer install
cp env .env
# Configurar database.default.* en .env
php spark serve
```
*(API disponible en `http://localhost:8080/api/v1`)*

### 4. Ejecutar Frontend (Vue.js 3)
```bash
cd frontend
npm install
npm run dev
```
*(Interfaz web disponible en `http://localhost:5173`. Incluye modo híbrido con fallback local para pruebas inmediatas).*

### 5. Ejecutar Pruebas Unitarias (PHPUnit)
```bash
cd backend
vendor/bin/phpunit
```
