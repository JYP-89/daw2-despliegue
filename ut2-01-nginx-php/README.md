# UT2-01 · Nginx + PHP-FPM

```bash
docker compose up -d
```

Abrir en el navegador: http://localhost:8201. Debería aparecer la página de `phpinfo()`.

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut2-01-web` | nginx:1.27-alpine |
| `php` | `desp-ut2-01-php` | php:8.2-fpm |

Configuración: `nginx/conf.d/default.conf` (`fastcgi_pass php:9000`). Capturas en `docs/img/`.
