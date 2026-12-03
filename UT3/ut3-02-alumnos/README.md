# UT3-02 · App PHP + MySQL con PDO (local y Render)

El mismo código funciona en dos entornos:

- **Local (P3):** Nginx + PHP-FPM + MySQL con `docker compose`.
- **Nube (P4):** imagen Apache + PHP (`Dockerfile` de la raíz) en Render, con la base de datos MySQL en Aiven y conexión cifrada.

## Variables de entorno

```bash
cp .env.example .env
```

Rellenar las contraseñas locales y, para la P4, los datos de Aiven.

## Local

```bash
docker compose up -d --build
```

Abrir http://localhost:8302: debe aparecer el listado de alumnos.

```bash
docker compose down -v   # parar y borrar la base de datos
```

| Servicio | Contenedor | Imagen |
|---|---|---|
| `nginx` | `desp-ut3-02-web` | nginx:alpine |
| `php` | `desp-ut3-02-php` | build `./php` (php:8.2-fpm + pdo_mysql) |
| `db` | `desp-ut3-02-db` | mysql:8.4 |

## Render + Aiven

- Render construye el `Dockerfile` de la raíz (Apache + PHP + certificado de Aiven).
- Variables en el panel de Render: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_SSL_CA`.
- `db/init.sql` no se copia a la imagen: así no queda accesible desde internet.

## Capturas

Están en la documentación de la UT3 (Despliegues 3 y 4); no se suben al repositorio. Son de la versión original: puerto 8009 y repositorio propio `daw-ut3-php-mysql-alumnos`.

| Captura | Qué se ve |
|---|---|
| `docker-compose.yml` | Servicios con `healthcheck` y `service_healthy` |
| `php/Dockerfile` | Imagen `php:8.2-fpm` con `pdo_mysql` |
| `nginx/default.conf` | `try_files … =404` y paso de PHP a PHP-FPM |
| `conexion.php`, `index.php` y `init.sql` | Código de la aplicación y datos iniciales |
| `docker compose up` (local) | Arranque de los tres contenedores |
| Listado de alumnos | La tabla de alumnos en el navegador |
| Acceso restringido a la BD | `init.sql` no accesible desde la web |
| Codespaces | Repositorio, `docker compose up`, `docker ps` y comprobación |
| Aiven | Registro, servicio MySQL configurado y carga de `init.sql` con un contenedor `mysql:8.4` temporal |
| Comprobación cifrada | `SELECT` de los alumnos y `Ssl_cipher` con TLS |
| `git diff` y `.env` | Cambios en `conexion.php` para usar `DB_SSL_CA` |
| Prueba local de la imagen de Render | La imagen de Render conectando con Aiven desde la MV |
| Render | Enlace con GitHub, configuración del servicio web y variables de entorno |
| Despliegue en Render | Desplegando, desplegado y la aplicación funcionando en `onrender.com` |
