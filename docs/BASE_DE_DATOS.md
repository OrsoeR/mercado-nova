\# Base de datos – Mercado Nova



La estructura se crea con las migraciones de `database/migrations/` y se llena con los seeders de `database/seeders/`.



| Entorno | Motor |

|---|---|

| Desarrollo | MySQL de Laragon |

| Pruebas y CI | SQLite en memoria |

| Producción | MySQL de Railway |



\## 1. Tablas principales



\### users

| Columna | Tipo | Descripción |

|---|---|---|

| id | bigint | Llave primaria |

| name, apellidos | string | Nombre y apellidos |

| email | string | Correo único |

| password | string | Contraseña cifrada |

| role | enum | cliente, empleado, gerente o administrador |

| phone | string | Teléfono |



\### productos

| Columna | Tipo | Descripción |

|---|---|---|

| id | bigint | Llave primaria |

| nombre | string | Nombre del producto |

| descripcion | text | Descripción |

| precio | decimal | Precio unitario |

| existencia | unsigned int | Unidades en inventario |

| usuario\_id | FK → users | Usuario que lo registró |



\### categorias

| Columna | Tipo | Descripción |

|---|---|---|

| id | bigint | Llave primaria |

| nombre | string | Nombre de la categoría |

| descripcion | text | Descripción |



\### categoria\_producto (tabla pivote)

| Columna | Tipo | Descripción |

|---|---|---|

| producto\_id | FK → productos | Producto |

| categoria\_id | FK → categorias | Categoría |



Un producto puede tener varias categorías y una categoría varios productos (relación muchos a muchos).



\### producto\_imagenes

| Columna | Tipo | Descripción |

|---|---|---|

| producto\_id | FK → productos | Producto al que pertenece |

| ruta | string | Ubicación del archivo |

| principal | boolean | Indica la imagen principal |



\### ventas

| Columna | Tipo | Descripción |

|---|---|---|

| producto\_id | FK → productos | Producto vendido |

| vendedor\_id | FK → users | Usuario que vende |

| cliente\_id | FK → users | Usuario que compra |

| fecha | date | Fecha de la venta |

| total | decimal | Importe total |

| estado | string | Estado de la venta (por ejemplo, pendiente) |

| validada\_at | timestamp | Fecha de validación |

| validada\_por | FK → users | Gerente o administrador que validó |



\### comprobantes\_pago

| Columna | Tipo | Descripción |

|---|---|---|

| venta\_id | FK → ventas | Venta a la que corresponde |

| ruta | string | Ubicación privada del archivo |

| nombre\_original | string | Nombre con el que se subió |

| tipo\_mime | string | Tipo de archivo |

| tamano | unsigned bigint | Tamaño en bytes |



\### login\_otps

| Columna | Tipo | Descripción |

|---|---|---|

| user\_id | FK → users | Usuario que inicia sesión |

| code\_hash | string | Código OTP cifrado (nunca se guarda en texto plano) |

| expires\_at | timestamp | Vencimiento del código |

| verified\_at | timestamp | Momento en que se verificó |



\## 2. Relaciones



\- Un \*\*usuario\*\* registra muchos \*\*productos\*\*.

\- Un \*\*producto\*\* tiene muchas \*\*imágenes\*\* y muchas \*\*categorías\*\*.

\- Una \*\*venta\*\* relaciona un producto, un vendedor y un cliente.

\- Una \*\*venta\*\* puede tener un \*\*comprobante de pago\*\*.

\- Un \*\*usuario\*\* puede tener varios \*\*códigos OTP\*\* de inicio de sesión.



\## 3. Tablas internas de Laravel



`password\_reset\_tokens`, `sessions`, `cache`, `cache\_locks`, `jobs`, `job\_batches` y `failed\_jobs`.



\## 4. Comandos



```bash

php artisan migrate                # crea las tablas

php artisan db:seed                # carga datos de ejemplo

php artisan migrate:fresh --seed   # reinicia la base (solo en desarrollo)

```



En el pipeline de CI estos pasos se ejecutan sobre SQLite antes de correr las pruebas.

