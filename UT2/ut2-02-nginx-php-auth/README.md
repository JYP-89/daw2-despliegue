# UT2-02 · Nginx + PHP con autenticación básica

## 1. Crear el fichero de contraseñas

Se genera con un contenedor temporal, sin instalar nada en la máquina:

```bash
docker run --rm httpd:alpine htpasswd -nb admin claveSegura123 > .htpasswd
```

Crea el usuario `admin` en `.htpasswd`, con una línea como `admin:$apr1$...`.

- `docker run --rm`: arranca un contenedor temporal y lo borra al terminar.
- `httpd:alpine`: imagen ligera de Apache; se usa solo porque trae `htpasswd`.
- `htpasswd -n`: imprime el resultado por pantalla en vez de escribir un fichero dentro del contenedor.
- `-b`: pasa la contraseña en la línea de comandos en lugar de pedirla.
- `> .htpasswd`: guarda esa salida en el fichero `.htpasswd` de la máquina anfitriona.

## 2. Permisos

```bash
chmod -R 755 src
chmod 644 .htpasswd nginx/conf.d/default.conf
```

## 3. Levantar y probar

```bash
docker compose up -d
```

- http://localhost:8202: página pública.
- http://localhost:8202/admin/: pide usuario y contraseña.

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut2-02-web` | nginx:1.27-alpine |
| `php` | `desp-ut2-02-php` | php:8.2-fpm |

## Capturas (`docs/img/`)

Se quedan en local; no se suben al repositorio. Son de la versión original de la práctica (contenedores `ut2_N-…`, puertos 8004–8007 y 8443).

| Fichero | Qué se ve |
|---|---|
| `01-up.jpg` | `docker compose up -d` |
| `02-herramienta-y-clave.jpg` | Creación de `.htpasswd` con `htpasswd` desde `httpd:alpine` |
| `03-ps.jpg` | `docker ps`: los dos contenedores en `Up` |
| `04-publica.jpg` | Página pública sin autenticación |
| `05-login.jpg` | `/admin/` pide usuario y contraseña |
| `06-privada.jpg` | Zona privada tras el login |
| `07-config.jpg` | `docker compose config`: los tres montajes, incluido `.htpasswd` |
| `08-jerarquia.jpg` | Estructura del proyecto |
