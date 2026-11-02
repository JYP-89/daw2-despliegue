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