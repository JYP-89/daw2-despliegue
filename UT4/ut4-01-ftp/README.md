# UT4-01 · Servidor FTP con vsftpd

Servidor FTP en un contenedor (imagen `garethflowers/ftp-server`: Alpine + vsftpd), con modo pasivo, para intercambiar ficheros con otro equipo de la red.

## 0. Antes de empezar

### Limpiar restos de intentos anteriores

Un contenedor o volumen antiguo de FTP puede ocupar el puerto o guardar usuarios viejos (el típico `530 Login incorrect`). Es el «Procedimiento seguro» de la UT4:

```bash
docker ps -a | grep -i ftp                          # contenedores de FTP
docker rm -f NOMBRE_DEL_CONTENEDOR                  # borrar solo esos
docker volume ls | grep -i ftp                      # volúmenes de FTP (p. ej. desp-ut4-01_ftp_passwd de Pure-FTPd)
docker volume rm NOMBRE_DEL_VOLUMEN
docker ps --format "table {{.Names}}\t{{.Ports}}"   # nadie debe ocupar 2121 ni 40000-40009
```

### Red de la máquina virtual

El «otro equipo» es el anfitrión (Windows) conectándose a la MV Ubuntu. Para que llegue a ella, el adaptador de red de la MV tiene que estar en **adaptador puente**: así la MV tiene una IP de la red de casa (192.168.x.x), igual que un PC del aula.

Con **NAT** la MV tiene una IP interna (10.0.2.15) a la que no llega nadie de fuera: el modo pasivo no funcionaría desde Windows.

## 1. Variables de entorno

```bash
cp .env.example .env
hostname -I    # IP de la red local (la primera suele serlo; no la de docker0, 172.17.x.x)
id -u          # UID
id -g          # GID
```

Rellenar `.env`:

- `PUBLICHOST`: IP de **la MV**. Es la que el servidor da al cliente en modo pasivo para abrir la conexión de datos. Si está vacía o es la del contenedor, el cliente conecta pero `ls` se queda colgado.
- `FTP_PASS`: contraseña de `vespertino`.
- `FTP_UID` / `FTP_GID`: tu usuario del host. Al arrancar, la imagen crea `vespertino` con ese UID y le da la carpeta. Como `datos_ftp` es un bind mount, los ficheros aparecen en el host con ese propietario. Si no coincide con el tuyo, no puedes borrar ni editar lo que te suben.

> No se usa `UID: ${UID}`: bash tiene la variable `UID`, pero no la exporta, así que Compose la vería vacía.

## 2. Levantar

```bash
docker compose config | grep -E "PUBLIC_IP|UID|GID"   # comprobar que no hay valores vacíos
docker compose up -d
docker ps
```

`docker ps` debe mostrar `desp-ut4-01-ftp` en estado `Up` con `0.0.0.0:2121->21/tcp` y `0.0.0.0:40000-40009->40000-40009/tcp`.

Si la IP de la MV cambia (DHCP), hay que repetir `docker compose up -d` con la IP nueva en `.env`: el contenedor guarda la que tenía al crearse.

## 3. Conectar

Desde la propia MV:

```bash
ftp localhost 2121
```

Desde otro equipo (el anfitrión Windows o un compañero):

```bash
ftp IP_DE_LA_MV 2121
```

Usuario `vespertino` y la contraseña del `.env`.

FileZilla: servidor `IP_DE_LA_MV`, puerto `2121`, cifrado «Usar solo FTP plano (inseguro)». Por defecto usa el modo pasivo.

## 4. Dónde quedan los ficheros

| En el contenedor | En el host |
|---|---|
| `/home/vespertino` | `./datos_ftp` |

```bash
ls -ln datos_ftp     # -n muestra los UID numéricos: deben ser los tuyos
```

Desde el cliente FTP, `ls` muestra `ftp ftp` como propietario porque vsftpd oculta los nombres reales (`hide_ids=YES`).

## 5. Segundo usuario (pepe)

```bash
docker exec -it desp-ut4-01-ftp sh
adduser -D pepe
echo "pepe:1234" | chpasswd
exit
```

- `adduser -D`: crea el usuario sin contraseña (se le pone después con `chpasswd`). Es un usuario real de Linux **del contenedor**, con su propio UID (distinto del de `vespertino`).
- vsftpd admite usuarios locales (`local_enable=YES`), así que ya puede entrar por FTP.

`pepe` y `/home/pepe` existen solo dentro del contenedor: sus ficheros no se ven en el host y desaparecen con `docker compose down`. Si solo se para y arranca (`docker compose stop` / `start`, o reiniciar la MV), se mantienen.

## 6. Configuración de vsftpd que trae la imagen

### El fichero de configuración engaña

```bash
docker exec desp-ut4-01-ftp cat /etc/vsftpd/vsftpd.conf
```

Ese fichero es el **ejemplo de Alpine sin tocar**: pone `anonymous_enable=YES` y tiene comentados `local_enable` y `write_enable`. Si fuera la configuración real, `vespertino` no podría entrar ni crear carpetas, y sí puede.

La configuración real está en el **script de arranque** de la imagen (en `docker ps`, la columna COMMAND pone `/docker-entrypoint…`). Ese script lanza vsftpd con opciones `-oOPCIÓN=valor`, que **tienen prioridad** sobre el fichero:

```bash
docker exec desp-ut4-01-ftp cat /docker-entrypoint.sh   # el script
docker exec desp-ut4-01-ftp ps                          # vsftpd en marcha, con sus -o...
```

Para comprobar que el anónimo está desactivado aunque el fichero diga `YES`:

```bash
ftp localhost 2121     # usuario: anonymous, contraseña: vacía -> 530 Login incorrect
```

Opciones que hay que buscar en la salida de esos comandos:

| Opción | Qué hace |
|---|---|
| `anonymous_enable=NO` | Sin acceso anónimo |
| `local_enable=YES` | Entran los usuarios de Linux del contenedor |
| `chroot_local_user=YES` | Cada usuario queda encerrado en su carpeta personal |
| `write_enable=YES` | Permite subir, borrar y crear carpetas |
| `local_umask=022` | Lo que se sube queda `644` y las carpetas `755` (solo el dueño escribe) |
| `pasv_address` | IP anunciada en pasivo (la imagen pone aquí `PUBLIC_IP` al arrancar) |
| `pasv_min_port` / `pasv_max_port` | Rango pasivo 40000-40009. Tiene que coincidir con los `ports` publicados |
| `hide_ids=YES` | Los listados muestran `ftp` como dueño |

## 7. Ejercicios

**1. Subida y descarga.** Desde la MV, `put fichero.txt`; desde Windows, conectar y `get fichero.txt`. El fichero aparece en `datos_ftp`.

> Lo que empieza por `!` se ejecuta en **tu** máquina, no en el servidor: `!touch fichero.txt` crea el fichero en local (en Windows sería `!echo hola> fichero.txt`, porque los comandos locales son los de Windows). Para que llegue al servidor hay que hacer `put`. `mkdir` sí actúa en el servidor.

**2. Permisos.** Entrar como `pepe`: `pwd` muestra `/` y `cd ..` no sale de ahí. No puede borrar los ficheros de `vespertino` por dos motivos:

- **chroot:** está encerrado en `/home/pepe`, así que ni siquiera los ve.
- **permisos de Linux:** aunque los viera, borrar un fichero es modificar **la carpeta** que lo contiene, no el fichero. `/home/vespertino` es `755` y de otro UID: `pepe` no tiene permiso de escritura en ella.

**3. Modo pasivo.** El cliente `ftp` de Linux usa pasivo (`229 Entering Extended Passive Mode`). El `ftp.exe` de Windows solo usa activo (`200 PORT command successful. Consider using PASV.`): en activo es el servidor quien abre la conexión de datos hacia el cliente. Funciona si el firewall de Windows lo deja pasar, pero en redes con NAT suele fallar. Transferir desde FileZilla en Windows, que usa pasivo. Si conecta pero falla el listado («Failed to retrieve directory listing»), casi siempre es `PUBLICHOST` vacío o mal puesto, la MV en NAT, o los puertos 40000-40009 sin publicar.

**4. Segundo usuario.** Crear `pepe` (paso 5) y entrar con él.

**5. Comandos básicos** (cliente `ftp`):

| Comando | Para qué |
|---|---|
| `open IP 2121` / `user` / `quit` | Conectar, identificarse, salir |
| `pwd` / `ls` / `cd` / `cd ..` | Navegar por el servidor |
| `mkdir` / `rmdir` | Crear y borrar carpetas (vacías) |
| `put` / `get` | Subir y bajar un fichero |
| `mput *` / `mget *` | Varios ficheros (`prompt` quita la confirmación de cada uno) |
| `delete` | Borrar un fichero remoto |
| `binary` / `ascii` | Modo de transferencia; `binary` salvo texto plano |
| `passive` | Activa o desactiva el modo pasivo |
| `help COMANDO` | Ayuda |

`lcd` y `!ls` trabajan en la máquina local: sirven para ver qué hay antes de hacer `put`.

## 8. Parar

```bash
docker compose down    # se borra el contenedor (y pepe con él); datos_ftp se conserva
```

| Servicio | Contenedor | Imagen | Puertos |
|---|---|---|---|
| `ftp` | `desp-ut4-01-ftp` | garethflowers/ftp-server | 2121 (control), 40000-40009 (pasivo) |

Los puertos los fija el enunciado para que todos usen los mismos; por eso no siguen la convención `8xyy`.

## Cambios respecto al enunciado

- **Contraseña:** el enunciado pone `Tokio2324` en el compose y `Tokio1234` en las credenciales. La válida es la del compose; aquí va en `.env`.
- **UID/GID en `.env`** en vez de `1001` fijo, porque depende de la máquina (`id -u`, `id -g`).
- **IP en `.env`** en vez de `export PUBLICHOST=...`, que solo dura en esa terminal y, si la primera IP de `hostname -I` no es la buena, falla sin avisar.
- Proyecto y contenedor con la convención `desp-ut4-01`: `docker exec -it desp-ut4-01-ftp sh` en vez de `docker exec -it ftp sh`.

FTP no cifra nada: usuario, contraseña y ficheros viajan en claro. Por eso la UT4 sigue con SFTP (prácticas 2 y 3).

## Capturas (`docs/img/`)

| Fichero | Qué se ve |
|---|---|
| `01-ip-mv.png` | `hostname -I` con la IP de la MV en adaptador puente y `PUBLICHOST` en `.env` |
| `02-uid-gid.png` | `id -u` / `id -g` y su valor en `.env` |
| `03-compose-up.png` | `docker compose config` sin valores vacíos y `docker compose up -d` |
| `04-docker-ps.png` | Contenedor `Up (healthy)` con 2121 y 40000-40009 publicados |
| `05-login-mv.png` | `ftp localhost 2121`, login, `ls` en pasivo (`229`) y `mkdir enMV` |
| `06-local-vs-remoto.png` | `!touch` crea el fichero en local, no en el servidor |
| `07-login-windows.png` | `ftp.exe` de Windows: login, `ls` en modo activo (`200 PORT`) y `mkdir otro` |
| `08-datos-host.png` | `ls -ln datos_ftp`: lo creado por FTP es de UID 1000 en el host |
| `09-put-mv.png` | `put porCLI.txt` desde la MV y el fichero en `datos_ftp/enMV` |
| `10-get-windows.png` | `get porCLI.txt` desde Windows: el fichero llega al escritorio |
| `11-put-windows.png` | `put desdewindows.txt` desde Windows (tras un `421 Timeout`) y el fichero en `datos_ftp` |
| `12-crear-pepe.png` | `adduser -D pepe` y `chpasswd` dentro del contenedor |
| `13-pepe-chroot.png` | `pepe`: `pwd` es `/`, `cd ..` no sale y `cd /home/vespertino` da `550` |
| `14-vsftpd-conf.png` | `vsftpd.conf` de ejemplo (`anonymous_enable=YES`): no es la configuración real (ver paso 6) |
| `15-anonimo-denegado.png` | `anonymous` recibe `530 Login incorrect` |
| `16-comandos-ftp.png` | `binary`, `ascii`, `passive`, `help`; el `mput` falla en modo activo (`Illegal PORT command`) |
| `17-filezilla.png` | FileZilla desde Windows listando y transfiriendo en modo pasivo (pendiente) |
| `18-aula-dos-equipos.png` | En clase: conexión al FTP de dos compañeros (Pure-FTPd de la versión anterior y vsftpd de esta) |
