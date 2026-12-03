# UT1-02 · Arquitectura de 3 capas: Apache + PHP + MySQL

1. Copiar las variables (si no existe ya `.env`):

   ```bash
   cp .env.example .env
   ```

2. Levantar el entorno:

   ```bash
   docker compose up -d --build
   ```

3. Abrir en el navegador: http://localhost:8102. Debe aparecer «¡Conexión exitosa!». La primera vez MySQL tarda unos segundos en arrancar.

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `desp-ut1-02-web` | build `.` (php:8.2-apache + mysqli/pdo_mysql) |
| `db` | `desp-ut1-02-db` | mysql:8.4 |

Volumen de datos: `db-data`. El PHP se conecta al host `db`.

## Capturas

Están en la documentación de la UT1 (Práctica 1); no se suben al repositorio. Son de la versión original de la práctica: contenedores `web_alumno` y `db_alumno`.

| Captura | Qué se ve |
|---|---|
| `Dockerfile` | Instalación de las extensiones `mysqli` y `pdo_mysql` |
| `docker-compose.yml` | Servicios `db` y `web`, variables de la base de datos y volumen |
| `index.php` | Script que comprueba la conexión con el host `db` |
| `docker compose up -d --build` | Construcción de la imagen y arranque de los dos contenedores |
| `docker ps` | Contenedores web y base de datos activos |
| Navegador | Mensaje «¡Conexión exitosa!» |
| `docker compose logs` | Registros de la base de datos y del servidor web |
| `docker compose down` | Parada de la infraestructura |
