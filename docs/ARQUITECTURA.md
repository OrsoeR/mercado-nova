\# Arquitectura del sistema - Mercado Nova



\## 1. Introducción



Mercado Nova es un proyecto de comercio electrónico desarrollado con Laravel. Su estructura organiza la lógica de negocio mediante modelos, controladores, políticas de autorización, rutas y migraciones de base de datos.



\## 2. Estructura general



El proyecto utiliza la siguiente organización:



\- `app/Models`: contiene los modelos de datos.

\- `app/Http/Controllers`: contiene los controladores de la aplicación.

\- `app/Http/Controllers/Auth`: concentra los controladores de autenticación.

\- `app/Policies`: contiene las políticas de autorización.

\- `routes`: define las rutas de la aplicación.

\- `database/migrations`: contiene las migraciones de la base de datos.

\- `resources`: contiene los recursos de presentación.

\- `public`: contiene los recursos públicos.



\## 3. Capa de modelos



Los modelos identificados en el proyecto son:



| Modelo | Responsabilidad identificada |

|---|---|

| User | Usuarios y autenticación |

| Usuario | Información de usuarios |

| Producto | Gestión de productos |

| Categoria | Gestión de categorías |

| CategoriaProducto | Relación entre categorías y productos |

| Venta | Registro de ventas |

| LoginOtp | Verificación mediante códigos OTP |

| ProductoImagen | Imágenes de productos |

| ComprobantePago | Comprobantes de pago |



\## 4. Capa de controladores



Los controladores identificados incluyen:



\- `CarritoController`: operaciones del carrito.

\- `CatalogoController`: acceso al catálogo.

\- `CategoriaController`: operaciones de categorías.

\- `ProductoController`: operaciones de productos.

\- `VentaController`: operaciones de ventas.

\- `UserController`: gestión de usuarios.

\- `DashboardController`: administración de paneles.

\- `ComprobantePagoController`: gestión de comprobantes.



\## 5. Autenticación



El directorio `app/Http/Controllers/Auth` contiene:



\- `LoginController`: inicio de sesión.

\- `RegisterController`: registro de usuarios.

\- `OtpVerificationController`: verificación mediante códigos OTP.



También se identifica el modelo `LoginOtp` y su correspondiente migración.



\## 6. Autorización



El proyecto cuenta con políticas para controlar el acceso a determinadas operaciones:



\- `CategoriaPolicy`.

\- `ProductoPolicy`.

\- `UserPolicy`.

\- `VentaPolicy`.



Estas políticas se encuentran organizadas en el directorio `app/Policies`.



\## 7. Base de datos



Las migraciones identificadas contemplan las siguientes entidades y estructuras:



\- Usuarios.

\- Productos.

\- Categorías.

\- Ventas.

\- Relación entre categorías y productos.

\- Códigos OTP.

\- Imágenes de productos.

\- Estado de validación de ventas.

\- Comprobantes de pago.



Las migraciones permiten mantener la estructura de la base de datos mediante el sistema de migraciones de Laravel.



\## 8. Rutas



El directorio `routes` contiene:



\- `web.php`: definición de rutas web.

\- `console.php`: definición de comandos de consola.



\## 9. Organización arquitectónica



La estructura identificada sigue una separación de responsabilidades:



1\. Las rutas reciben y organizan las solicitudes.

2\. Los controladores gestionan las operaciones de la aplicación.

3\. Los modelos representan las entidades de datos.

4\. Las políticas gestionan reglas de autorización.

5\. Las migraciones definen la estructura de almacenamiento.



\## 10. Consideraciones



Este documento describe la organización estructural identificada en el código fuente del proyecto. No representa una auditoría completa de las relaciones, dependencias o flujos internos de cada componente.

