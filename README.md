# DAW2 · Despliegue de Aplicaciones Web

Prácticas de la asignatura Despliegue de Aplicaciones Web (2.º DAW), hechas con Docker Compose.
Cada carpeta es un proyecto independiente con su propio `docker-compose.yml` y su `README.md`.

## Proyectos

| UT | Carpeta | Contenido | Puerto |
|---|---|---|---|
| 1 | `ut1-01-php-apache-web` | Apache + PHP | 8101 |
| 1 | `ut1-02-php-apache-mysql` | Apache + PHP + MySQL (3 capas) | 8102 |
| 1 | `ut1-03-tomcat-jsp` | Tomcat + JSP | 8103 |
| 2 | `ut2-01-nginx-php` | Nginx + PHP-FPM | 8201 |
| 2 | `ut2-02-nginx-php-auth` | Autenticación básica en Nginx | 8202 |
| 2 | `ut2-03-nginx-vhosts` | Hosts virtuales | 8203 |
| 2 | `ut2-04-nginx-https` | HTTPS con certificado autofirmado | 8204 / 28204 |
| 3 | `ut3-01-wordpress` | WordPress + Nginx + PHP-FPM + MariaDB | 8301 |
| 3 | `ut3-02-alumnos` | PHP + MySQL con PDO, en local y en Render + Aiven | 8302 |

## Uso

```bash
git clone https://github.com/JYP-89/daw2-despliegue.git
cd daw2-despliegue/<carpeta>
```

Seguir el `README.md` de esa carpeta. Si tiene `.env.example`, copiarlo como `.env` antes de levantar.

## Convenciones

- **Carpetas:** `utN-NN-descripcion`, en minúsculas y sin espacios.
- **Proyecto Compose:** `desp-utN-NN`. **Contenedores:** `desp-utN-NN-<servicio>`.
- **Puertos:** `8` + UT + NN (UT2-04 → 8204). HTTPS: +20000. Base de datos publicada: +10000.
- **Secretos:** en `.env`, que nunca se sube. La plantilla está en `.env.example`.
- Los servicios usan los nombres del enunciado cuando la práctica los fija.
