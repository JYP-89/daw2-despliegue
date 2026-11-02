# UT1-02 · Arquitectura de 3 capas: Apache + PHP + MySQL

1. Copiar las variables (si no existe ya `.env`):

   ```bash
   cp .env.example .env
   ```

2. Levantar el entorno:

   ```bash
   docker compose up -d --build
   ```

3. Abrir en el navegador: http://localhost:8002. Debe aparecer «¡Conexión exitosa!». La primera vez MySQL tarda unos segundos en arrancar.

| Servicio | Contenedor | Imagen |
|---|---|---|
| `web` | `ut1-02-web` | build `.` (php:8.2-apache + mysqli/pdo_mysql) |
| `db` | `ut1-02-db` | mysql:8.1 |

Volumen de datos: `db-data`. El PHP se conecta al host `db`.
