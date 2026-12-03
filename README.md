# DAW2 · Despliegue de Aplicaciones Web

Prácticas de la asignatura Despliegue de Aplicaciones Web (2.º DAW), hechas con Docker Compose.
Cada carpeta es un proyecto independiente con su propio `docker-compose.yml` y su `README.md`.

## Proyectos

| UT | Carpeta | Contenido | Puerto |
|---|---|---|---|
| 1 | `UT1/ut1-01-php-apache-web` | Apache + PHP | 8101 |
| 1 | `UT1/ut1-02-php-apache-mysql` | Apache + PHP + MySQL (3 capas) | 8102 |
| 1 | `UT1/ut1-03-tomcat-jsp` | Tomcat + JSP | 8103 |
| 2 | `UT2/ut2-01-nginx-php` | Nginx + PHP-FPM | 8201 |
| 2 | `UT2/ut2-02-nginx-php-auth` | Autenticación básica en Nginx | 8202 |
| 2 | `UT2/ut2-03-nginx-vhosts` | Hosts virtuales | 8203 |
| 2 | `UT2/ut2-04-nginx-https` | HTTPS con certificado autofirmado | 8204 / 28204 |
| 3 | `UT3/ut3-01-wordpress` | WordPress + Nginx + PHP-FPM + MariaDB | 8301 |
| 3 | `UT3/ut3-02-alumnos` | PHP + MySQL con PDO, en local y en Render + Aiven | 8302 |
| 4 | `UT4/ut4-01-ftp` | Servidor FTP (vsftpd) en modo pasivo | 2121 / 40000-40009 |
| 4 | `UT4/ut4-02-sftp` | Servidor SFTP con contraseña | 2222 |
| 4 | `UT4/ut4-03-sftp-claves` | Servidor SFTP con autenticación por clave SSH | 2222 (`SFTP_PORT`) |

## Uso

```bash
git clone https://github.com/JYP-89/daw2-despliegue.git
cd daw2-despliegue/UTN/<carpeta>
```

Seguir el `README.md` de esa carpeta. Si tiene `.env.example`, copiarlo como `.env` antes de levantar.

## Convenciones

- **Carpetas:** `UTN/utN-NN-descripcion`, en minúsculas y sin espacios (la misma estructura que la carpeta local de la asignatura).
- **Proyecto Compose:** `desp-utN-NN`. **Contenedores:** `desp-utN-NN-<servicio>`.
- **Puertos web:** `8` + UT + NN (UT2-04 → 8204). HTTPS: +20000. Base de datos publicada: +10000. FTP y SFTP (UT4) usan los puertos del enunciado.
- **Secretos:** en `.env`, que nunca se sube. Si la práctica usa variables, lleva su plantilla `.env.example`; si no usa ninguna, no lleva.
- **README:** cómo levantarla, tabla de servicios y contenedores, y tabla de capturas.
- **Solo código:** la documentación, los PDF y las capturas se quedan en local (ver `.gitignore`).
- Los servicios usan los nombres del enunciado cuando la práctica los fija.
