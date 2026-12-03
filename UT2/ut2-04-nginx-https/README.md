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

## Capturas (`docs/img/`)

Se quedan en local; no se suben al repositorio. Son de la versión original de la práctica (contenedores `ut2_N-…`, puertos 8004–8007 y 8443).

| Fichero | Qué se ve |
|---|---|
| `01-up.jpg` | `docker compose up -d` |
| `02-ps.jpg` | `docker ps`: los dos contenedores en `Up` |
| `03-openssl.jpg` | Generación del certificado autofirmado con OpenSSL |
| `04-no-seguro.jpg` | «Conexión segura fallida» (`SSL_ERROR_RX_RECORD_TOO_LONG`) junto a la redirección HTTP → HTTPS del `nginx.conf` |
| `05-seguro-yo-certifico.jpg` | HTTPS cargado tras aceptar el certificado: «Estás en un sitio seguro con HTTPS» |
| `06-jerarquia.jpg` | Estructura del proyecto |
