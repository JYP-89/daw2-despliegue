# UT4-03 · Servidor SFTP con autenticación por clave SSH

Mismo servidor que la práctica 2 (`atmoz/sftp`), pero el usuario **no tiene contraseña**: solo entra quien tenga la clave privada que corresponde a la clave pública instalada en el servidor.

## 1. Cómo funciona la autenticación por clave

- `ssh-keygen` crea **dos ficheros**: la clave **privada** (`id_ed25519`), que se queda en el cliente y no se enseña a nadie, y la **pública** (`id_ed25519.pub`), que se copia al servidor.
- Al conectar, el servidor comprueba que el cliente tiene la privada que corresponde a una de las públicas de `authorized_keys`, sin que la privada viaje por la red.
- Quitar la contraseña elimina los ataques de fuerza bruta: no hay contraseña que adivinar.

## 2. Generar la clave

Desde la carpeta del proyecto, **en la MV**:

```bash
ssh-keygen -t ed25519 -f keys/id_ed25519 -N "" -C "alumno@desp-ut4-03"
```

| Opción | Qué hace |
|---|---|
| `-t ed25519` | Tipo de clave: moderno, corto y seguro |
| `-f keys/id_ed25519` | Dónde guardarla (la pública añade `.pub`) |
| `-N ""` | Sin frase de paso: equivale a pulsar Enter en las preguntas del enunciado |
| `-C` | Comentario que acaba al final de la pública, para saber de quién es |

Copiar la pública a la carpeta que lee el contenedor:

```bash
mkdir -p keys/authorized_keys
cp keys/id_ed25519.pub keys/authorized_keys/alumno.pub
ls -l keys keys/authorized_keys    # la privada debe ser -rw------- (600)
```

`keys/` está en `.gitignore`: la privada **nunca** se sube a GitHub ni a OneDrive. Quien la tenga entra en tu servidor.

## 3. Variables de entorno

```bash
cp .env.example .env
id -u    # SFTP_UID
id -g    # SFTP_GID
```

## 4. El compose

```yaml
command: ${SFTP_USER}::${SFTP_UID}:${SFTP_GID}
```

Entre los dos `::` va la contraseña, vacía: `alumno` no tiene contraseña.

```yaml
- ./keys/authorized_keys:/home/alumno/.ssh/keys:ro
```

Se monta la **carpeta** `keys/authorized_keys` en `.ssh/keys/` (solo lectura, `:ro`): una `.pub` por cada equipo autorizado. Al arrancar, la imagen junta todas las claves de esa carpeta en `.ssh/authorized_keys` y le pone dueño `alumno` y permisos `600`. SSH es estricto con esto: si `authorized_keys` tiene permisos demasiado abiertos o un dueño incorrecto, ignora las claves sin avisar al cliente.

## 5. Levantar

Si la práctica 2 está levantada, pararla antes (usan el mismo puerto):

```bash
cd ../ut4-02-sftp && docker compose down && cd ../ut4-03-sftp-claves
```

```bash
docker compose config | grep -E "command|published|source"   # comprobar valores
docker compose up -d
docker ps                         # desp-ut4-03-sftp Up, 0.0.0.0:2222->22/tcp
```

## 6. Conectar con la clave

```bash
sftp -i keys/id_ed25519 -P 2222 alumno@localhost
```

`-i` indica qué clave privada usar. Si sale `sftp>`, funciona.

- **`REMOTE HOST IDENTIFICATION HAS CHANGED`**: el servidor de la práctica 2 estaba en el mismo `localhost:2222` con otras claves de servidor. Se borra la huella antigua con `ssh-keygen -R "[localhost]:2222"` y se acepta la nueva.
- **`UNPROTECTED PRIVATE KEY FILE`**: la privada tiene permisos abiertos (pasa si viene de una carpeta compartida). `chmod 600 keys/id_ed25519`.

## 7. Transferir ficheros

```bash
echo "Hola desde SFTP" > data/prueba.txt
sftp -i keys/id_ed25519 -P 2222 alumno@localhost
```

```
sftp> cd upload
sftp> ls              # aparece prueba.txt: data/ del host es upload/ del servidor
sftp> get prueba.txt  # se descarga en la carpeta local desde la que se lanzó sftp
sftp> put prueba.txt nueva.txt
sftp> quit
```

> En el enunciado, `ls` muestra `prueba.txt` nada más entrar. En realidad, al entrar se está en la raíz del chroot (`/`), donde solo está la carpeta `upload`: hay que hacer `cd upload`.

## 8. FileZilla

Se usa **dentro de la MV** (`sudo apt install filezilla`), que es donde está la clave privada; así no hay que copiarla a otro equipo.

Gestor de sitios → Nuevo sitio:

| Campo | Valor |
|---|---|
| Protocolo | SFTP – SSH File Transfer Protocol |
| Servidor | localhost |
| Puerto | 2222 |
| Modo de acceso | Archivo de claves |
| Usuario | alumno |
| Archivo de claves | `keys/id_ed25519` del proyecto |

FileZilla puede ofrecer convertir la clave a su formato (`.ppk`): aceptar. Si abre el directorio con `upload`, funciona.

## 9. Comprobar que no se entra sin la clave

```bash
sftp -P 2222 alumno@localhost
```

Sin `-i`, el cliente no tiene la clave correcta: debe acabar en `Permission denied (publickey...)`. Según la versión puede llegar a pedir contraseña; como `alumno` no tiene, ninguna sirve.

Desde Windows (otro equipo), FileZilla con usuario y contraseña tampoco entra. Esto demuestra el ejercicio «ningún compañero puede acceder sin tu clave».

## 10. Ejercicios

| Ejercicio | Cómo |
|---|---|
| Subir un archivo local | `put fichero` dentro de `upload` |
| Descargar | `get fichero` |
| Borrar un archivo remoto | `rm fichero` |
| Crear un directorio remoto | `mkdir pruebas` |
| Cambiar de directorio | `cd pruebas`, `cd ..` |
| Nadie entra sin tu clave | Paso 9 |
| Cambiar el puerto | `SFTP_PORT=2223` en `.env`, `docker compose up -d` y conectar con `-P 2223` |
| Apagar y encender | `docker compose down` + `docker compose up -d`: los ficheros de `data/` siguen ahí |

Al apagar y encender, el contenedor se crea de nuevo con **otras claves de servidor**: el cliente avisará de que la huella ha cambiado (paso 6). Los **datos** sí persisten porque están en el bind mount `./data`, fuera del contenedor.

## 11. Acceso desde otro equipo con su propia clave

El «otro equipo» es Windows. Podría copiarse allí la privada de la MV, pero sería mala práctica: la privada viajaría y quedaría en dos sitios. Lo correcto es que **cada equipo tenga su propia clave** y el servidor autorice varias públicas.

### 11.1 Generar la clave en Windows (PowerShell)

```powershell
ssh-keygen -t ed25519 -f $HOME\.ssh\id_ed25519_desp -C "windows@desp-ut4-03"
```

Pide la frase de paso: pulsar Enter dos veces (sin frase). En Windows PowerShell no se usa `-N ""`, porque PowerShell 5.1 descarta los argumentos vacíos al llamar a un programa externo.

```powershell
dir $HOME\.ssh                    # id_ed25519_desp (privada) e id_ed25519_desp.pub (pública)
type $HOME\.ssh\id_ed25519_desp.pub
```

### 11.2 Autorizarla en el servidor

Llevar **solo la pública** a la MV, como `keys/authorized_keys/windows.pub`. Por cualquier vía: carpeta compartida, OneDrive o copiar y pegar su única línea en `nano`. La pública no es secreta.

```bash
ls keys/authorized_keys            # alumno.pub  windows.pub
docker compose up -d               # el compose ha cambiado: recrea el contenedor
docker exec desp-ut4-03-sftp cat /home/alumno/.ssh/authorized_keys
```

`authorized_keys` debe tener **dos líneas**: la que acaba en `alumno@desp-ut4-03` y la que acaba en `windows@desp-ut4-03`.

Al recrearse el contenedor, cambia la huella del servidor: en la MV volverá a salir el aviso del paso 6 (`ssh-keygen -R "[localhost]:2222"`).

### 11.3 Conectar desde Windows

```powershell
sftp -i $HOME\.ssh\id_ed25519_desp -P 2222 alumno@192.168.1.38
```

Primera conexión desde Windows: pregunta la huella (`yes`) y entra sin contraseña. Dentro, `cd upload`, `put` y `get` como siempre.

### 11.4 Quitar el acceso a un equipo

Para revocar el acceso de Windows basta con quitar su pública y recrear el contenedor:

```bash
mv keys/authorized_keys/windows.pub keys/windows.pub.revocada
docker compose up -d --force-recreate
```

Desde Windows, el mismo `sftp` falla ahora con `Permission denied`. La MV sigue entrando. (Antes, en Windows, saldrá el aviso de huella cambiada: `ssh-keygen -R "[192.168.1.38]:2222"`).

Hace falta `--force-recreate` porque el compose no ha cambiado, y un `up -d` normal dejaría el contenedor como está. Al crearlo de nuevo, la imagen vuelve a generar `authorized_keys` desde cero con las `.pub` que haya en la carpeta.

Para devolverle el acceso: `mv keys/windows.pub.revocada keys/authorized_keys/windows.pub` y `docker compose up -d --force-recreate`.

## 12. Parar

```bash
docker compose down
```

| Servicio | Contenedor | Imagen | Puertos |
|---|---|---|---|
| `sftp` | `desp-ut4-03-sftp` | atmoz/sftp | `SFTP_PORT` (2222) |

## Cambios respecto al enunciado

- **Sin `version: '3.8'`**: Compose ya no lo usa y avisa de que es obsoleto. La sangría del YAML del enunciado también está rota (todo al mismo nivel).
- **Carpeta de claves públicas en `.ssh/keys/`** en vez de montar un fichero como `.ssh/authorized_keys`. Es la forma que documenta la imagen: ella misma pone los permisos que SSH exige y admite una clave por equipo.
- **Acceso desde otro equipo con su propia clave** (paso 11), en vez de copiar la privada.
- **Claves dentro del proyecto** (`keys/`) en vez de `~/sftp/keys`, ignoradas en Git.
- **`-N ""`** en `ssh-keygen` en vez de pulsar Enter.
- **UID, GID y puerto en `.env`**. El puerto como variable facilita el ejercicio de cambiarlo.
- `cd upload` antes de `ls` / `get` (ver paso 7).
- Proyecto y contenedor con la convención `desp-ut4-03`.

## Capturas (`docs/img/`)

| Fichero | Qué se ve |
|---|---|
| `01-generar-clave.png` | `ssh-keygen`: se crean `id_ed25519` (privada) e `id_ed25519.pub` (pública) |
| `02-crear-authorized-keys.png` | `mkdir -p keys/authorized_keys` |
| `03-copiar-clave-publica.png` | `cp` de la pública a `authorized_keys/alumno.pub` y `ls -l`: privada `600`, pública `644` |
| `04-env.png` | `cp .env.example .env` |
| `05-compose.png` | `docker-compose.yml`: contraseña vacía en `command` y clave montada en `.ssh/keys/` (versión inicial, con un solo fichero) |
| `06-up-ps.png` | `docker compose config`, `up -d` y `docker ps` con el 2222 |
| `07-conexion-clave.png` | `sftp -i keys/id_ed25519`: huella del servidor (`ozIl+Qs…`) y entra sin contraseña |
| `08-transferencia.png` | Fichero creado en `data` del host visible en `upload`, `get` y `put` con otro nombre |
| `09-sin-clave-denegado.png` | Sin `-i` pide contraseña; como `alumno` no tiene, el servidor cierra la conexión |
| `10-convertir-ppk.png` | `puttygen`: la misma clave en formato PuTTY (`.ppk`, también `600`) para FileZilla |
| `11-filezilla-sitio.png` | Gestor de sitios: SFTP, `localhost:2222`, modo «Archivo de claves» con el `.ppk` |
| `12-filezilla-huella.png` | `Connection refused` (contenedor parado) y, ya levantado, «Clave de sitio desconocida» con la misma huella que la 07 |
| `13-filezilla-conectado.png` | FileZilla dentro de `upload` con los ficheros |
| `14-contrasena-huella-ip.png` | Conexión con contraseña a la IP de la MV (`192.168.1.38`): misma huella que con `localhost` |
| `15-contrasena-denegada.png` | Con contraseña: `Access denied` / «La autenticación falló» |
| `16-filezilla-renombrar.png` | Renombrar en FileZilla: el registro muestra la orden `rename` que envía |
| `17-comandos-sftp.png` | `mkdir`, `cd`, `pwd`, `cd ..`, `rm` y `ls` por terminal |
| `18-cambio-puerto.png` | `SFTP_PORT=2223` en `.env`, `up -d`, `docker ps` con `2223->22` y conexión con `-P 2223`: `known_hosts` lo trata como un servidor nuevo |
| `19-down-up-huella-cambiada.png` | `down` + `up -d` y `REMOTE HOST IDENTIFICATION HAS CHANGED`: el contenedor nuevo trae otra huella (`6+2kSULK…` en vez de `ozIl+Qs…`) |
| `20-huella-nueva-persistencia.png` | `ssh-keygen -R`, se acepta la huella nueva y `pruebaaa.txt` y `P` siguen en `upload` |
| `21-windows-keygen.png` | `ssh-keygen` en PowerShell: la pareja de claves de Windows (`windows@desp-ut4-03`) |
| `22-windows-claves.png` | `C:\Users\JJ\.ssh` con `id_ed25519_desp` (privada, se queda en Windows) e `id_ed25519_desp.pub` |
| `23-publica-a-la-mv.png` | Solo la pública copiada a `keys/authorized_keys` de la MV, junto a `alumno.pub` |
| `24-dos-claves-autorizadas.png` | `down` + `up -d` con el compose nuevo y `authorized_keys` del contenedor con **dos líneas**: `alumno@` y `windows@` |
| `25-windows-conecta.png` | Desde Windows, `sftp -i ... alumno@192.168.1.38` (la IP de la MV): huella y conexión sin contraseña |
| `26-windows-upload.png` | Windows dentro del servidor: `pwd`, `cd upload` y los mismos ficheros que ve la MV |
