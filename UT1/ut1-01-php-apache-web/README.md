# UT1-01 · Servidor web Apache + PHP

```bash
docker compose up -d
```

Abrir en el navegador: http://localhost:8101

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut1-01-web` | php:8.2-apache |

## Capturas

Están en la documentación de la UT1 (Práctica 0); no se suben al repositorio. Son de la versión original de la práctica: contenedor `web_alumno` en el puerto 8080.

| Captura | Qué se ve |
|---|---|
| Estructura del proyecto | Carpeta del proyecto abierta en VS Code |
| `index.php` | Página PHP creada en la carpeta del código |
| `docker-compose.yml` | Servicio Apache + PHP, puerto y carpeta montada |
| `docker compose up -d` y `docker ps` | El contenedor arranca en segundo plano y aparece activo |
| `docker compose logs` | Registros de Apache: arranque y peticiones del navegador |
| Navegador | La página PHP cargando en `localhost` |
| `docker compose down` | El contenedor se elimina; la configuración sigue en los ficheros |
