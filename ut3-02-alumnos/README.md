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