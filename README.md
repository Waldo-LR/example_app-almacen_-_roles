# Almacen - 2026-ii

Proyecto de ejemplo para el curso Desarrollo de Software I (UAC, Filial Quillabamba).

## Requisitos

Verifica que tengas todo instalado antes de empezar:

| Herramienta | Versión | Comando de verificación |
|---|---|---|
| PHP | 8.4 (obligatorio) | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL o MariaDB | 8.x / 10.x | `mysql --version` |
| Node.js y npm | 20 o superior | `node -v` y `npm -v` |
| Git | cualquiera | `git --version` |

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/RedyDelgado/almacen.git
cd example-ap
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Crear el archivo de entorno

Windows (CMD):

```cmd
copy .env.example .env
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Crear la base de datos

Entra a MySQL y crea la base de datos vacía:

```sql
CREATE DATABASE db_almacen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Configurar el archivo `.env`

Edita estas líneas con tus datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_almacen
DB_USERNAME=root
DB_PASSWORD=
```

El nombre de `DB_DATABASE` debe ser igual al de la base creada en el paso 5.

### 7. Ejecutar migraciones y datos iniciales

```bash
php artisan migrate --seed
```

Opcional, para trabajar con los datos de prueba de clase (5000 productos y 6000 movimientos): importa `almacen_datos_mysql.sql` en `db_almacen` y luego crea los usuarios con rol:

```bash
php artisan db:seed --class=UsuarioSeeder
```

### 8. Instalar Vite

```bash
npm install tailwindcss @tailwindcss/vite
```

```bash
npm run dev
```

### 9. Iniciar el servidor

```bash
php artisan serve
```

Abre http://127.0.0.1:8000 en el navegador.

## Errores frecuentes

| Error | Causa | Solución |
|---|---|---|
| `Your PHP version does not satisfy that requirement` | PHP distinto de 8.4 | Instalar PHP 8.4 y verificar con `php -v` |
| `could not find driver` | Falta `pdo_mysql` | Activar la extensión en `php.ini` o instalar `php8.4-mysql` |
| `No application encryption key has been specified` | No se generó la clave | Ejecutar `php artisan key:generate` |
| `SQLSTATE[HY000] [1049] Unknown database` | La base de datos no existe | Crearla (paso 5) y revisar `DB_DATABASE` |
| `SQLSTATE[HY000] [1045] Access denied` | Usuario o contraseña incorrectos | Corregir `DB_USERNAME` y `DB_PASSWORD` en `.env` |
| `Vite manifest not found` | Frontend sin compilar | Ejecutar `npm install` y `npm run build` |
| `Class not found` o cambios que no se reflejan | Caché desactualizada | `composer dump-autoload` y `php artisan optimize:clear` |
| Error de permisos en `storage` o `bootstrap/cache` (Linux) | Permisos de escritura | `chmod -R 775 storage bootstrap/cache` |

## Actualizar el proyecto

Si el docente publica cambios:

```bash
git pull
composer install
php artisan migrate
npm install
npm run build
php artisan optimize:clear
```

## Usuarios de prueba

| Correo | Clave | Rol |
|---|---|---|
| `admin@almacen.test` | `password` | admin |
| `almacenero@almacen.test` | `password` | almacenero |
| `admin@almacen.pe` | `Almacen2026` | admin (solo con `migrate --seed`) |

Son claves de prueba para tu máquina. No las uses en un servidor real.

## Lo que construimos en la Unidad III

| Sesión | Qué se agrega | Archivos principales |
|---|---|---|
| 3.1 | Listado Livewire con datos reales y `with()` | `pages/productos/⚡listados`, `components/⚡productos-index` |
| 3.2 | Paginación, búsqueda con debounce, filtros por categoría y almacén, estado en la URL | `components/⚡productos-index` |
| 3.3 | Formulario de producto con validación y mensajes en español; mismas reglas en el API | `components/⚡productos-form`, `StoreProductoRequest` |
| 3.5 | Registro de entradas y salidas con `MovimientoStockService` y kardex con saldo | `Services/MovimientoStockService`, `components/⚡movimiento-registrar`, `components/⚡producto-kardex`, `Api/MovimientoController` |
| 3.7 | Login con límite de intentos, logout y rutas protegidas con `auth` | `components/⚡login-form`, `pages/auth/⚡login`, `routes/web.php`, `bootstrap/app.php` |
| 3.8-3.9 | Rol en `users`, Gate `es-admin` y API protegida con token Sanctum | `AppServiceProvider`, `Api/AuthController`, `routes/api.php` |

## Matriz rol por acción

| Acción | admin | almacenero |
|---|---|---|
| Ver el listado de productos | Sí | Sí |
| Registrar entrada o salida de stock | Sí | Sí |
| Crear o editar productos | Sí | No: 403 |
| Eliminar productos | Sí | No: 403 |
| Ver kardex | Sí | Sí |

La regla vive en el Gate `es-admin` (`app/Providers/AppServiceProvider.php`) y se aplica en el componente Livewire (`Gate::authorize`) y en el API (`Gate::authorize` en `destroy`, `authorize()` en `StoreProductoRequest`). `@can` solo oculta los botones.

## Datos inválidos que el sistema rechaza

| Dato | Regla que lo impide | Dónde |
|---|---|---|
| Precio `-5` o `0` | `gt:0` | `productos-form` y `StoreProductoRequest` |
| Código repetido (`HER-0001`) | `unique:productos,codigo` (con `ignore` al editar) | `productos-form` y `StoreProductoRequest` |
| Nombre de 101 letras | `max:100` (tamaño de la columna) | `productos-form` y `StoreProductoRequest` |
| Salida mayor al stock | `StockInsuficienteException` | `MovimientoStockService` |
| Cantidad `0` o negativa | `min:1` | `movimiento-registrar` y `Api/MovimientoController` |

## Rutas protegidas

| Método | URL | Protección |
|---|---|---|
| GET | `/login` | `guest` |
| GET | `/` (redirige a `/productos`) | `auth` |
| GET | `/productos` | `auth` |
| GET | `/movimientos/registrar` | `auth` |
| POST | `/logout` | `auth` |
| POST | `/api/login` | pública |
| POST | `/api/logout` | `auth:sanctum` |
| GET, POST, PUT, DELETE | `/api/productos` | `auth:sanctum` |
| POST | `/api/movimientos` | `auth:sanctum` |

## Probar el API con Postman

En todas las peticiones usa la cabecera `Accept: application/json`.

1. `POST /api/login` con `{"email": "almacenero@almacen.test", "password": "password"}`. Copia el `token`.
2. En las demás peticiones agrega `Authorization: Bearer <token>`.
3. `DELETE /api/productos/1` con el token del almacenero: 403.
4. `POST /api/movimientos` con `{"producto_id": 1, "almacen_id": 1, "tipo": "salida", "cantidad": 3}`: 201, o 422 si no hay stock.
5. `POST /api/logout` y repite cualquier petición: 401.
