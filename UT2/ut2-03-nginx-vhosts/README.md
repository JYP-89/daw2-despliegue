# UT2-03 · Nginx con hosts virtuales

## 1. Editar el fichero hosts del sistema

Añadir estas líneas:

```
127.0.0.1 sitio1.local
127.0.0.1 sitio2.local
```

- Linux/Mac: `/etc/hosts`
- Windows: `C:\Windows\System32\drivers\etc\hosts`

## 2. Levantar el contenedor

```bash
docker compose up -d
```

## 3. Probar en el navegador

- http://sitio1.local:8203 debería mostrar Sitio 1.
- http://sitio2.local:8203 debería mostrar Sitio 2.

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut2-03-web` | nginx:1.27-alpine |

Configuración: `nginx/conf.d/sitio1.conf` y `sitio2.conf`, con raíz en `/var/www/html/sitioN`.

## Capturas (`docs/img/`)

Se quedan en local; no se suben al repositorio. Son de la versión original de la práctica (contenedores `ut2_N-…`, puertos 8004–8007 y 8443).

| Fichero | Qué se ve |
|---|---|
| `01-localhost.jpg` | `/etc/hosts` con `sitio1.local` y `sitio2.local` |
| `02-nano.jpg` | `sudo nano /etc/hosts` |
| `03-up-y-ps.jpg` | `docker compose up -d` y `docker ps` |
| `04-up.jpg` | Arranque del contenedor |
| `05-test.jpg` | `sitio1.local` y `sitio2.local` muestran cada uno su sitio |
| `06-jerarquia.jpg` | Estructura del proyecto |
