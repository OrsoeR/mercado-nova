# Roles y permisos – Mercado Nova

El sistema maneja cuatro roles, guardados en la columna `role` de la tabla `users`
(constantes en `app/Models/User.php`). Los permisos se controlan en dos niveles:

- **Middleware `role`** (`app/Http/Middleware/RoleMiddleware.php`): bloquea rutas completas según el rol.
- **Policies** (`app/Policies/`): deciden qué puede hacer cada usuario con cada registro.

## 1. Roles

| Rol | Descripción |
|---|---|
| `cliente` | Se registra solo, navega el catálogo, usa el carrito y sube comprobantes de pago. |
| `empleado` | Da de alta productos y administra los que él creó. |
| `gerente` | Administra categorías, valida ventas y gestiona clientes y empleados. |
| `administrador` | Acceso total al sistema. |

Al entrar a `/dashboard`, cada usuario es redirigido al panel de su rol.

## 2. Matriz de permisos

### Productos (`ProductoPolicy`)

| Acción | Cliente | Empleado | Gerente | Administrador |
|---|:-:|:-:|:-:|:-:|
| Ver | Sí | Sí | Sí | Sí |
| Crear | No | Sí | Sí | Sí |
| Editar / eliminar | No | Solo los suyos | Solo los suyos | Sí |

### Categorías (`CategoriaPolicy`)


| Acción | Cliente | Empleado | Gerente | Administrador |
|---|:-:|:-:|:-:|:-:|
| Ver | Sí | Sí | Sí | Sí |
| Crear / editar | No | No | Sí | Sí |
| Eliminar | No | No | No | Sí |

### Ventas (`VentaPolicy`)

| Acción | Cliente | Empleado | Gerente | Administrador |
|---|:-:|:-:|:-:|:-:|
| Ver listado | Sí | Sí | Sí | Sí |
| Ver detalle | Solo las suyas | Solo donde es vendedor | Sí | Sí |
| Crear | Sí | No | Sí | Sí |
| Editar / eliminar | No | No | No | Sí |
| Validar (venta pendiente) | No | No | Sí | Sí |
| Subir comprobante | Solo de su venta pendiente | No | No | No |
| Ver comprobante | Solo el suyo | No | Sí | Sí |

### Usuarios (`UserPolicy`)

| Acción | Cliente | Empleado | Gerente | Administrador |
|---|:-:|:-:|:-:|:-:|
| Ver / crear | No | No | Sí | Sí |
| Editar | No | No | Solo clientes y empleados (no a sí mismo) | Sí |
| Eliminar | No | No | Solo clientes | Sí (excepto a sí mismo) |

Ningún usuario puede eliminar su propia cuenta.

## 3. Rutas exclusivas por rol

| Rol | Rutas |
|---|---|

| cliente | `/cliente/dashboard`, `/catalogo`, `/carrito`, `/pedidos` |
| empleado | `/empleado/dashboard` |
| gerente | `/gerente/dashboard`, `/usuarios` |
| administrador | `/administrador/dashboard`, `/usuarios` |

## 4. Pruebas que validan los permisos

Los permisos se comprueban automáticamente en el pipeline de CI con:

- `tests/Feature/AuthAndRolesTest.php`
- `tests/Feature/PermisosCatalogoTest.php`
- `tests/Feature/VentasInventarioTest.php`