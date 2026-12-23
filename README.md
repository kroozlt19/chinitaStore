# Chinita Store 🌸

Tienda de cosméticos desarrollada con **Laravel 12**, **MySQL** y **Tailwind CSS**. Incluye catálogo, carrito, checkout con pago simulado, autenticación de clientes y un panel de administración con editor de apariencia.

## Características

### Tienda
- Página de inicio con hero configurable, banners, categorías, destacados y novedades.
- Catálogo con búsqueda, filtro por categoría, tipo de piel y ordenamiento por precio/nombre.
- Detalle de producto con galería de imágenes, stock y productos relacionados.
- Carrito para invitados y clientes autenticados (se fusiona al iniciar sesión).
- Checkout con direcciones guardadas, cálculo de envío y envío gratis configurable.
- **Pago simulado**: el pedido se crea como `pending` y el cliente puede confirmarlo como pagado (demo, sin cobros reales).
- Cuenta de cliente: resumen, pedidos con seguimiento, direcciones y perfil/contraseña.

### Administración (`/admin`)
- Dashboard con ventas, pedidos por estado, gráfico de los últimos 7 días, pedidos recientes y bajo stock.
- CRUD de productos (imagen principal, galería, precios, oferta, stock, destacado).
- CRUD de categorías.
- Pedidos: detalle, historial y cambio de estado (con ajuste de stock al cancelar/reactivar).
- Clientes: búsqueda, perfil, pedidos y activación/desactivación.
- **Apariencia**: colores del tema, tipografías, logo, favicon, textos del hero, anuncio, secciones de la home, envío y redes sociales.
- Banners promocionales y biblioteca de medios.

### Seguridad
- Roles `admin` y `cliente` con `spatie/laravel-permission`.
- Rutas de administración protegidas por `auth` + `role:admin`.
- Validación de pertenencia en pedidos y direcciones.

## Requisitos

- PHP 8.2+
- Composer
- Node.js 20+ y npm
- MySQL 8 / MariaDB

## Instalación

```bash
# 1. Dependencias
composer install
npm install

# 2. Variables de entorno
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 3. Base de datos (crear la base db_chinitaStore en MySQL)
#    Ajusta DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME y DB_PASSWORD en .env

# 4. Migraciones y datos demo
php artisan migrate --seed

# 5. Almacenamiento de imágenes y assets
php artisan storage:link
npm run build

# 6. Servidor local
php artisan serve
```

Abre `http://localhost:8000`.

## Cuentas demo

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administradora | `admin@chinitastore.com` | `password` |
| Cliente | `cliente@demo.com` | `password` |

> El seeder también crea 3 pedidos de ejemplo para que el dashboard y la cuenta del cliente tengan actividad.

## Estructura relevante

```
app/Http/Controllers/          Controladores de tienda, cuenta y Auth
app/Http/Controllers/Admin/    Panel de administración
app/Models/                    Category, Product, Cart, Order, Setting, Banner, Media...
app/Services/CartService.php   Lógica del carrito (invitado + cliente)
app/Support/ImageUpload.php    Subida/borrado de imágenes en storage/app/public
database/seeders/              Roles, usuarios, ajustes, catálogo y pedidos demo
resources/views/layouts/       Layouts store, admin y guest
resources/views/admin/         Vistas del panel
routes/web.php                 Rutas públicas, de cuenta y de administración
```

## Estados de pedido

`pending` → `paid` → `preparing` → `shipped` → `delivered`, más `cancelled`.

Los pagos son **simulados**: no se integra ninguna pasarela real.

## Notas de desarrollo

- Por defecto el proyecto apunta a MySQL en 127.0.0.1:3306 con la base db_chinitaStore (ajusta .env si usas otro puerto/servidor).
- Opcional (solo si no usas XAMPP 3306): scripts/start-dev-db.ps1 levanta una MySQL aislada en 3307.
- Las imágenes demo se generan como SVG durante el seeding y se guardan en `storage/app/public`.
- `storage/app/public` y `public/build` no se versionan; se regeneran con `php artisan migrate --seed`, `php artisan storage:link` y `npm run build`.
