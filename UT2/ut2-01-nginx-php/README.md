# UT2-01 · Nginx + PHP-FPM

```bash
docker compose up -d
```

Abrir en el navegador: http://localhost:8201. Debería aparecer la página de `phpinfo()`.

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut2-01-web` | nginx:1.27-alpine |
| `php` | `desp-ut2-01-php` | php:8.2-fpm |

Configuración: `nginx/conf.d/default.conf` (`fastcgi_pass php:9000`).

## Capturas (`docs/img/`)

Se quedan en local; no se suben al repositorio. Son de la versión original de la práctica (contenedores `ut2_N-…`, puertos 8004–8007 y 8443).

| Fichero | Qué se ve |
|---|---|
| `01-docker-compose-config.jpg` | `docker compose config`: configuración final que interpreta Compose |
| `02-up.jpg` | `docker compose up -d` |
| `03-logs.jpg` | Logs: Nginx recibe la petición y pasa el PHP a PHP-FPM |
| `04-ps.jpg` | `docker ps`: los dos contenedores en `Up` |
| `05-estructura.jpg` | Estructura del proyecto |
| `06-comprobacion.jpg` | Navegador: título JAMM, versión de PHP y «Hola desde PHP» |
