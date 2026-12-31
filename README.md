# Tienda de ropa (ProyectoTBD)

Sistema web para manejar una tienda de ropa: clientes, artículos, inventario, servicios y órdenes de compra.

Empezó en 2019 como proyecto universitario de Teoría de Bases de Datos en Laravel 5.8 y quedó sin terminar. Esta versión lo completa: corrige los errores, agrega las órdenes de compra y lo pasa a Laravel 13.

![Nueva orden](docs/capturas/nueva-orden.png)

## Qué hace

- **Órdenes de compra:** varios artículos por orden, servicios por unidad (bordado, ajuste) y descuento según el cliente. Al guardar, descuenta del inventario; al anular, devuelve los artículos.
- **Inventario:** existencias por artículo y material. No deja vender más de lo que hay.
- **Clientes, empleados, artículos, materiales y servicios:** agregar, buscar, editar y borrar. No borra lo que otra parte del sistema está usando.
- **Usuarios:** entran con correo o nombre de usuario. Solo un administrador puede crear usuarios.
- **Inicio:** ventas del mes, últimas órdenes y artículos por agotarse.

## Capturas

| Inicio | Orden |
| --- | --- |
| ![Inicio](docs/capturas/inicio.png) | ![Orden](docs/capturas/orden.png) |

Los datos de las capturas son inventados.

## Con qué está hecho

- PHP 8.3 y Laravel 13
- SQLite o MySQL
- Blade y Bootstrap 5
- PHPUnit y GitHub Actions

## Requisitos

- PHP 8.3 o más nuevo, con las extensiones `fileinfo`, `mbstring`, `openssl` y `pdo_sqlite` o `pdo_mysql`
- [Composer](https://getcomposer.org/)

## Cómo instalarlo

```
git clone https://github.com/KristerCh65/ProyectoTBD.git
cd ProyectoTBD
composer install
php -r "copy('.env.example', '.env');"
php -r "touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Abrí http://127.0.0.1:8000 y entrá con el usuario `demo` y la contraseña `demo1234`. Es una cuenta de prueba: no la usés en un servidor público.

Para empezar sin datos de ejemplo, usá estos comandos en lugar de `php artisan migrate --seed`:

```
php artisan migrate
php artisan usuarios:admin
```

### Con MySQL

Creá una base de datos vacía y cambiá esto en `.env` antes de `php artisan migrate`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=proyectotbd
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

## Base de datos

El diseño está en `database/migrations`:

| Tabla | Qué guarda |
| --- | --- |
| `clientes`, `empleados`, `articulos`, `materiales`, `servicios` | Catálogos |
| `inventarios` | Cantidad de cada artículo en cada material |
| `ordenes` | Cliente, empleado, fecha, descuento y total |
| `detalles` | Artículos de cada orden, con el precio del día de la venta |
| `detalle_servicio` | Servicios aplicados a cada artículo |
| `users` | Cuentas para entrar al sistema |

## Pruebas

```
php artisan test
```

Son 26 pruebas y corren en GitHub con SQLite y MySQL.
