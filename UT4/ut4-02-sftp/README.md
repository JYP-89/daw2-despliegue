# UT4-02 · Servidor SFTP con contraseña

Servidor SFTP en un contenedor (imagen `atmoz/sftp`: OpenSSH configurado solo para transferir ficheros). A diferencia del FTP de la práctica 1, todo va cifrado por SSH y por un único puerto.

## 1. Variables de entorno

```bash
cp .env.example .env
id -u    # UID
id -g    # GID
```

Rellenar `.env`:

- `SFTP_PASS`: contraseña de `alumno`. Sin `:`, porque es el separador del `command`.
- `SFTP_UID` / `SFTP_GID`: tu usuario del host. La imagen crea `alumno` con ese UID, así que lo que se sube a `data` es tuyo en el host (igual que en la práctica 1).

## 2. Cómo crea el usuario la imagen

```yaml
command: ${SFTP_USER}:${SFTP_PASS}:${SFTP_UID}:${SFTP_GID}
```

Al arrancar, `atmoz/sftp` lee `usuario:contraseña:UID:GID` y:

1. Crea el usuario `alumno` con ese UID/GID y esa contraseña.
2. Lo encierra (chroot) en `/home/alumno`, cuyo dueño es **root**. OpenSSH lo exige: si el usuario pudiera escribir en la raíz de su chroot, podría escaparse de él.
3. Por eso el usuario solo puede escribir en las subcarpetas que son suyas: `upload`, que es la que se monta desde `./data`.

`./data` ya existe en el repositorio (con un `.gitkeep`). Si no existiera, Docker la crearía al arrancar con dueño **root** y `put` daría `Permission denied`. Arreglo: `docker compose down`, `sudo chown $(id -u):$(id -g) data` y volver a levantar.

## 3. Levantar

```bash
docker compose config | grep command   # comprobar que no hay valores vacíos
docker compose up -d
docker ps                              # desp-ut4-02-sftp Up, 0.0.0.0:2222->22/tcp
docker compose logs sftp               # debe aparecer "Server listening on 0.0.0.0 port 22"
```

## 4. Conectar desde la MV

```bash
sftp -P 2222 alumno@localhost
```

- `-P` (mayúscula) es el puerto. En `ssh` es `-p` minúscula; en `sftp` y `scp`, mayúscula.
- La primera vez pregunta si confías en la **huella del servidor** (`Are you sure you want to continue connecting?`): `yes`. Se guarda en `~/.ssh/known_hosts`.
- Después pide la contraseña del `.env`. Si sale `sftp>`, funciona.

## 5. Conectar desde otro equipo (FileZilla en Windows)

| Campo | Valor |
|---|---|
| Protocolo | SFTP – SSH File Transfer Protocol |
| Servidor | IP de la MV (`hostname -I`) |
| Puerto | 2222 |
| Usuario | alumno |
| Contraseña | la del `.env` |

La MV tiene que estar en **adaptador puente** (ver práctica 1). Aquí no hay `PUBLICHOST` ni rango pasivo: SFTP usa una sola conexión para órdenes y datos.

## 6. Comandos

Dentro de `sftp>`:

| Comando | Para qué |
|---|---|
| `pwd` / `ls` / `cd` | Navegar por el servidor |
| `lpwd` / `lls` / `lcd` | Lo mismo, pero en la máquina local |
| `put` / `get` | Subir y bajar un fichero |
| `mkdir` / `rmdir` | Crear y borrar carpetas |
| `rm` | Borrar un fichero remoto (en FTP era `delete`) |
| `rename ANTES DESPUES` | Renombrar |
| `bye` / `quit` / `exit` | Salir |

No existen `binary`, `ascii`, `passive` ni `active`: SFTP transfiere siempre los bytes tal cual y no tiene modos de conexión.

```bash
ls -ln data    # lo subido aparece aquí, con tu UID
```

## 7. Parar

```bash
docker compose down    # se borra el contenedor; ./data se conserva
```

| Servicio | Contenedor | Imagen | Puertos |
|---|---|---|---|
| `sftp` | `desp-ut4-02-sftp` | atmoz/sftp | 2222 |

La práctica 3 usa también el puerto 2222: hay que parar esta antes de levantar aquella.

## Aviso: «REMOTE HOST IDENTIFICATION HAS CHANGED»

La imagen genera las claves del servidor (las que dan la huella del paso 4) **cada vez que se crea el contenedor**. Después de un `down` + `up`, o al pasar a la práctica 3 en el mismo puerto, el cliente ve una huella distinta para `localhost:2222` y se niega a conectar: es justo lo que protege `known_hosts` (alguien suplantando al servidor).

Como sabemos por qué ha cambiado, se borra la huella antigua y se acepta la nueva:

```bash
ssh-keygen -R "[localhost]:2222"
```

## Cambios respecto al enunciado

- **Contraseña, UID y GID en `.env`** en vez de `alumno:1234:1001` en el compose. El UID depende de la máquina (`id -u`) y la contraseña no se sube al repositorio.
- **GID añadido** al `command`, igual que en la práctica 1, para que los ficheros tengan también tu grupo.
- Proyecto y contenedor con la convención `desp-ut4-02`.

## Capturas (`docs/img/`)

| Fichero | Qué se ve |
|---|---|
| `01-env.png` | `.env` con usuario, contraseña y UID/GID (`id -u`, `id -g`) |
| `02-compose-up.png` | `docker compose up -d` |
| `03-docker-ps.png` | `desp-ut4-02-sftp` en `Up` con el puerto 2222 |
| `04-logs-sftp.png` | Logs: la imagen crea el usuario y genera las claves del servidor (huella `SHA256:imUsEho…`) y `Server listening on 0.0.0.0 port 22`. La contraseña aparece en claro en el log |
| `05-conexion-huella.png` | Primera conexión: el cliente muestra la **misma** huella que el log y se acepta con `yes` |
| `06-chroot-upload.png` | `pwd` es `/`, `mkdir`/`put` en la raíz dan `Permission denied`, `cd ..` no sale; dentro de `upload` funciona y queda con UID 10001 |
| `07-comandos-sftp.png` | `lls`, `rename` (cambia en el servidor, no en local) y `rm` |
| `08-get-descarga.png` | `get` y el fichero descargado en local con `lls` (pendiente) |
| `09-borrado-huella.png` | `ssh-keygen -R "[localhost]:2222"` tras recrear el contenedor |
| `10-filezilla-clave.png` | FileZilla: «Clave de sitio desconocida» (lo mismo que el `yes` de la terminal). Antes falla porque estaba en FTP y no en SFTP |
| `11-filezilla-transferencia.png` | FileZilla contra el servidor de un compañero (`172.20.206.138`): subida correcta a `upload` (el primer intento falló y el segundo funcionó) |
