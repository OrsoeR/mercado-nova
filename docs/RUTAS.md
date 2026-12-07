# Rutas de la aplicación – Mercado Nova

Listado de las rutas definidas en `routes/web.php`. Para verlas desde la terminal:

```bash
php artisan route:list --except-vendor
```

## 1. Páginas públicas

| Método | URI | Nombre | Descripción |
|---|---|---|---|
| GET | `/` | `home` | Página principal |
| GET | `/quienes-somos` | `quienes-somos` | Quiénes somos |
| GET | `/mision-vision` | `mision-vision` | Misión y visión |
| GET | `/ubicacion` | `ubicacion` | Ubicación |
| GET | `/contacto` | `contacto` | Contacto |

## 2. Solo invitados (middleware `guest`)

| Método | URI | Nombre | Descripción |
|---|---|---|---|
| GET | `/login` | `login` | Formulario de inicio de sesión |
| POST | `/login` | `login.attempt` | Inicia sesión (máximo 5 intentos por minuto) |
| GET | `/registro` | `register` | Formulario de registro |
| POST | `/registro` | `register.store` | Registra un cliente nuevo |

## 3. Verificación OTP

| Método | URI | Nombre | Descripción |
|---|---|---|---|
| GET | `/verificar-otp` | `otp.show` | Formulario del código enviado por correo |
| POST | `/verificar-otp` | `otp.verify` | Valida el código (máximo 5 intentos por minuto) |

## 4. Usuarios autenticados (middleware `auth`)

| Método | URI | Nombre | Rol requerido |
|---|---|---|---|
| POST | `/logout` | `logout` | Cualquiera |
| GET | `/dashboard` | `dashboard` | Cualquiera (redirige al panel de su rol) |
| GET | `/administrador/dashboard` | `admin.dashboard` | administrador |
| GET | `/gerente/dashboard` | `gerente.dashboard` | gerente |
| GET | `/empleado/dashboard` | `empleado.dashboard` | empleado |
| GET | `/cliente/dashboard` | `cliente.dashboard` | cliente |
| GET | `/catalogo` | `catalogo.index` | cliente |

## 5. Recursos (CRUD)

Cada `Route::resource` genera las rutas `index`, `create`, `store`, `show`, `edit`, `update` y `destroy`.

| Recurso | URI base | Acceso |
|---|---|---|
| Usuarios | `/usuarios` | gerente y administrador (middleware `role`) |
| Productos | `/productos` | Autenticados; permisos por `ProductoPolicy` |
| Categorías | `/categorias` | Autenticados; permisos por `CategoriaPolicy` |
| Ventas | `/ventas` | Autenticados; permisos por `VentaPolicy` |

## 6. Rutas adicionales de productos y ventas

| Método | URI | Nombre | Descripción |
|---|---|---|---|
| DELETE | `/productos/{producto}/imagenes/{imagen}` | `productos.imagenes.destroy` | Elimina una imagen del producto |
| PUT | `/productos/{producto}/imagenes/{imagen}/principal` | `productos.imagenes.principal` | Marca una imagen como principal |
| POST | `/ventas/{venta}/validar` | `ventas.validar` | Gerente o administrador valida una venta |
| POST | `/ventas/{venta}/comprobante` | `ventas.comprobante.store` | El cliente sube su comprobante de pago |
| GET | `/ventas/{venta}/comprobante` | `ventas.comprobante.download` | Descarga privada del comprobante |

## 7. Carrito y pedidos (solo rol cliente)

| Método | URI | Nombre | Descripción |
|---|---|---|---|
| GET | `/carrito` | `carrito.index` | Ver el carrito |
| POST | `/carrito/agregar/{producto}` | `carrito.agregar` | Agregar un producto |
| PUT | `/carrito/actualizar/{producto}` | `carrito.actualizar` | Cambiar la cantidad |
| DELETE | `/carrito/eliminar/{producto}` | `carrito.eliminar` | Quitar un producto |
| POST | `/carrito/checkout` | `carrito.checkout` | Generar el pedido |
| GET | `/pedidos` | `pedidos.index` | Historial de pedidos del cliente |