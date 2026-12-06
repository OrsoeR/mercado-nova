# Integración y entrega continua - Mercado Nova

## 1. Integración continua (CI)

El proyecto utiliza GitHub Actions para ejecutar automáticamente las pruebas de Laravel.

### Eventos que activan el workflow

- Push a la rama `ci-pruebas-automaticas`.
- Pull Request dirigido a `mini-proyecto-2`.

### Entorno de ejecución

- Sistema operativo: Ubuntu.
- PHP: 8.5.
- Gestor de dependencias: Composer.
- Framework: Laravel.
- Base de datos de pruebas: SQLite en memoria.
- Pruebas: PHPUnit mediante `php artisan test`.

### Proceso automático

1. Descargar el código del repositorio.
2. Configurar PHP y sus extensiones.
3. Preparar el entorno de pruebas.
4. Instalar las dependencias.
5. Ejecutar las pruebas automatizadas.
6. Reportar el resultado en GitHub Actions.

## 2. Entrega continua (CD)

La entrega continua no está habilitada en esta etapa del proyecto.

No existen procesos automáticos de publicación, despliegue ni ejecución de migraciones en producción.

Cualquier implementación futura de CD deberá contar con autorización, configuración independiente y medidas de protección para el entorno de producción.

## 3. Seguridad

- El archivo `.env` permanece excluido del repositorio.
- Las pruebas utilizan SQLite en memoria.
- No se utilizan credenciales de producción.
- El workflow tiene permisos de solo lectura sobre el contenido del repositorio.
