# UT2-04 · Nginx + PHP con HTTPS

## 1. Crear certificados autofirmados

No se instala nada en la máquina; se usa OpenSSL dentro de un contenedor:

```bash
docker run --rm -v "$(pwd)/certs:/certs" alpine/openssl req -x509 -nodes -days 365 \
  -subj "/CN=localhost" \
  -newkey rsa:2048 -keyout /certs/server.key -out /certs/server.crt
```

Genera en `./certs/`:

- `server.crt`: certificado.
- `server.key`: clave privada.

## 2. Levantar el entorno

```bash
docker compose up -d
```

## 3. Probar en el navegador

- HTTP: http://localhost:8204 redirige a HTTPS.
- HTTPS: https://localhost:28204

El navegador avisará de «certificado no seguro» porque es autofirmado (normal en prácticas). Al aceptar el riesgo se carga el mensaje de `index.php`.

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut2-04-web` | nginx:1.27-alpine |
| `php` | `desp-ut2-04-php` | php:8.2-fpm |

Capturas en `docs/img/`.
