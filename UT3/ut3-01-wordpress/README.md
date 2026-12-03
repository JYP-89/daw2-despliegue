# UT3-01 · WordPress con Nginx + PHP-FPM + MariaDB

## 1. Variables de entorno

```bash
cp .env.example .env
```

Cambiar las contraseñas en `.env`.

## 2. Levantar y probar

```bash
docker compose up -d
```

Abrir http://localhost:8301 y completar el instalador de WordPress.

## 3. Parar

```bash
docker compose down      # conserva los datos
docker compose down -v   # borra también la base de datos
```

| Servicio | Contenedor | Imagen |
|---|---|---|
| `db` | `desp-ut3-01-db` | mariadb:10.11 |
| `php-fpm` | `desp-ut3-01-php` | wordpress:php8.2-fpm-alpine |
| `web` | `desp-ut3-01-web` | nginx:alpine |

Los archivos de WordPress los copia la imagen en `code/` al arrancar por primera vez. No se suben al repositorio.

## Capturas

Están en la documentación de la UT3 (Despliegues 1 y 2); no se suben al repositorio. Son de la versión original: proyecto `daw_ut3_p1`, puerto 8008 y repositorio propio `daw-ut3-wordpress-docker`.

| Captura | Qué se ve |
|---|---|
| Estructura del proyecto | `code/` vacía antes del primer arranque |
| `docker-compose.yml` | Servicios `nginx`, `php-fpm` y `db`, con el volumen `db_data` |
| `nginx.conf` | `try_files` hacia `index.php` y `fastcgi_pass php-fpm:9000` |
| `docker compose up` y `docker ps` | Los tres contenedores en marcha |
| Escritorio de WordPress | Panel de administración tras el instalador |
| ApacheBench (`ab`) | 1000 peticiones con concurrencia 50, sin fallos |
| `git version` y `git config` | Configuración de nombre y correo |
| `.gitignore` y `git status` | `wp-config.php` y `.env` fuera del seguimiento |
| `git init`, `git branch` y push | Primer commit y publicación en GitHub |
| `git add` y `git push` | Actualización del proyecto |
| `README.md` | README en GitHub |
| Codespaces | `git clone`, `docker compose up -d`, `docker ps` y el instalador de WordPress en otra máquina |
