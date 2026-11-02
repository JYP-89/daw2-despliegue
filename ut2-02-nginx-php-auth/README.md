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

Capturas en `docs/img/`.
