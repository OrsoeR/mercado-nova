# Mercado Nova — Plataforma E-commerce

Sistema de comercio electrónico desarrollado con **Laravel 13**, PHP y MySQL, enfocado en la gestión de productos, vendedores, clientes, compras y validación de ventas.

El proyecto permite administrar un catálogo de productos, gestionar carritos de compra, registrar ventas, cargar comprobantes de pago y controlar el acceso mediante roles y políticas de autorización.

**Repositorio:** https://github.com/OrsoeR/mercado-nova

**Rama principal de trabajo:** `mini-proyecto-2`

---

## 1. Tecnologías utilizadas

- PHP 8.5
- Laravel 13
- MySQL 8.4
- Composer
- Blade
- HTML y CSS
- JavaScript
- Eloquent ORM
- PHPUnit

## 2. Roles del sistema

El sistema contempla cuatro roles:

| Rol | Funciones principales |
|---|---|
| Administrador | Administración general, usuarios, productos, ventas y estadísticas. |
| Gerente | Supervisión de operaciones y validación de ventas pendientes. |
| Empleado (vendedor) | Administración de sus productos y seguimiento de ventas. |
| Cliente | Consulta del catálogo, carrito, compras y comprobantes de pago. |

El acceso a las funcionalidades se controla mediante middleware, Policies y autorización desde los controladores.

## 3. Funcionalidades implementadas

### 3.1 Autenticación y seguridad
- Registro de clientes.
- Inicio y cierre de sesión.
- Verificación de identidad mediante código OTP numérico.
- Código OTP con vigencia de cinco minutos.
- Almacenamiento seguro del código de verificación.
- Envío de códigos mediante correo electrónico.
- Protección de rutas según el rol del usuario.

### 3.2 Catálogo y productos
- Consulta del catálogo público.
- Registro, edición y eliminación de productos.
- Administración de categorías.
- Asociación de productos con categorías.
- Carga de múltiples imágenes por producto.
- Selección de imagen principal.
- Control de existencias y precios.

### 3.3 Carrito y compras
- Agregar productos al carrito.
- Actualizar cantidades.
- Eliminar productos del carrito.
- Registrar compras.
- Validar existencias antes de completar una compra.
- Descontar inventario al registrar una venta.
- Consultar pedidos.

### 3.4 Ventas y comprobantes
- Registro y consulta de ventas.
- Estado de validación de las ventas.
- Validación de ventas pendientes por el administrador o gerente autorizado.
- Carga de comprobantes de pago.
- Almacenamiento privado de comprobantes.
- Descarga protegida de comprobantes.
- Notificaciones por correo al comprador y vendedor.

### 3.5 Panel administrativo
- Dashboard por tipo de usuario.
- Estadísticas generales.
- Consulta de usuarios, vendedores y clientes.
- Productos y categorías.
- Información de ventas y productos más vendidos.

## 4. Requisitos de instalación

Para ejecutar el proyecto localmente se necesita:

- PHP 8.3 o superior.
- Composer.
- MySQL 8 o superior.
- Git.
- Extensiones de PHP requeridas por Laravel y sus dependencias.

## 5. Instalación del proyecto

Clonar el repositorio:

```bash
git clone https://github.com/OrsoeR/mercado-nova.git
```

Entrar al directorio:

```bash
cd mercado-nova
```

Instalar las dependencias:

```bash
composer install
```

Crear el archivo de configuración:

```bash
cp .env.example .env
```

Generar la llave de aplicación:

```bash
php artisan key:generate
```

## 6. Configuración de la base de datos

Crear una base de datos MySQL llamada:

```sql
CREATE DATABASE ecommerce;
```

Configurar las siguientes variables en el archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=
```

Ajustar el usuario y contraseña de acuerdo con la instalación local de MySQL.

Ejecutar las migraciones:

```bash
php artisan migrate
```

Cargar los datos de demostración:

```bash
php artisan db:seed
```

El seeder principal prepara usuarios, categorías y productos de demostración. Utiliza operaciones de creación o actualización para las cuentas y evita eliminar los registros existentes.

**Importante:** para una instalación nueva, la base de datos debe estar creada y disponible antes de ejecutar estos comandos.

## 7. Configuración del correo electrónico

El sistema utiliza correo electrónico para enviar códigos OTP y notificaciones relacionadas con las ventas.

El archivo `.env.example` viene configurado con el controlador de correo `log`, adecuado para desarrollo sin envío real.

Para habilitar el envío mediante SMTP, configurar las variables de correo en `.env` de acuerdo con el proveedor utilizado:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=tu_usuario
MAIL_PASSWORD=tu_contraseña
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=correo@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Sustituir los valores de ejemplo por los datos reales del proveedor. No publicar credenciales ni contraseñas en GitHub.

## 8. Almacenamiento de archivos

Las imágenes de productos utilizan el almacenamiento público de Laravel.

Para habilitar el acceso público a los archivos:

```bash
php artisan storage:link
```

Los comprobantes de pago se almacenan en un espacio privado y su descarga se realiza mediante rutas protegidas y autorización.

## 9. Usuarios de demostración

Las siguientes cuentas se encuentran definidas en `database/seeders/DatabaseSeeder.php`.

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@mercadonova.mx | nimda |
| Gerente | gerente1@mercadonova.mx | Password123 |
| Gerente | gerente2@mercadonova.mx | Password123 |
| Vendedor | vendedor1@mercadonova.mx | Password123 |
| Vendedor | vendedor2@mercadonova.mx | Password123 |
| Cliente | cliente1@mercadonova.mx | Password123 |
| Cliente | cliente2@mercadonova.mx | Password123 |

El seeder también genera seis vendedores y diez clientes, además de las categorías y los productos de demostración.

Estas credenciales son exclusivamente para pruebas y demostraciones.

## 10. Ejecutar el proyecto

Iniciar el servidor de desarrollo:

```bash
php artisan serve
```

Abrir en el navegador:

http://127.0.0.1:8000

## 11. Ejecutar las pruebas automatizadas

Para ejecutar todas las pruebas de forma local:

```bash
php artisan test
```

Las pruebas usan SQLite en memoria (configurado en `phpunit.xml`), así que no modifican la base de datos de desarrollo.

**Archivos de prueba:**

| Archivo | Qué valida |
|---|---|
| `tests/Feature/CicdBasicoTest.php` | Páginas principales, login, dashboard protegido, registro y creación de productos (7 pruebas) |
| `tests/Feature/AuthAndRolesTest.php` | Autenticación y acceso según el rol (9 pruebas) |
| `tests/Feature/PermisosCatalogoTest.php` | Permisos sobre productos y categorías (10 pruebas) |
| `tests/Feature/VentasInventarioTest.php` | Ventas y control de inventario (6 pruebas) |
| `tests/Feature/RelacionCategoriasUsuarioTest.php` | Relación entre categorías y usuarios (1 prueba) |
| `tests/Feature/ExampleTest.php` y `tests/Unit/ExampleTest.php` | Pruebas base de Laravel (2 pruebas) |

**Total: 35 pruebas.**

**Relación con la integración continua:** estas mismas pruebas se ejecutan automáticamente en GitHub Actions (`.github/workflows/laravel.yml`) en cada push y en cada pull request hacia `main`. Si alguna falla, el pipeline queda en rojo y el cambio no se despliega.

## 12. Estructura principal del proyecto

| Directorio o archivo | Descripción |
|---|---|
| `app/Http/Controllers/` | Controladores de la aplicación. |
| `app/Http/Requests/` | Validaciones de formularios. |
| `app/Models/` | Modelos Eloquent. |
| `app/Policies/` | Políticas de autorización. |
| `app/Mail/` | Clases para envío de correos. |
| `database/migrations/` | Estructura de la base de datos. |
| `database/seeders/` | Datos iniciales y de demostración. |
| `resources/views/` | Vistas Blade. |
| `routes/web.php` | Definición de rutas web. |
| `storage/` | Archivos y registros de la aplicación. |
| `tests/` | Pruebas automatizadas. |

## 13. Rutas principales

| Módulo | Ruta |
|---|---|
| Inicio | `/` |
| Inicio de sesión | `/login` |
| Registro | `/registro` |
| Verificación OTP | `/verificar-otp` |
| Catálogo | `/catalogo` |
| Productos | `/productos` |
| Categorías | `/categorias` |
| Carrito | `/carrito` |
| Pedidos | `/pedidos` |
| Ventas | `/ventas` |
| Usuarios | `/usuarios` |
| Dashboard administrador | `/administrador/dashboard` |
| Dashboard gerente | `/gerente/dashboard` |
| Dashboard empleado | `/empleado/dashboard` |
| Dashboard cliente | `/cliente/dashboard` |

El acceso a las rutas depende de la autenticación y los permisos del usuario.

## 14. Autor

**Proyecto:** Mercado Nova  
**Repositorio:** [OrsoeR/mercado-nova](https://github.com/OrsoeR/mercado-nova)  
**Rama de desarrollo:** `mini-proyecto-2`

---

*Mercado Nova — Plataforma de comercio electrónico.*