# Servidor SSH y FTP

Máquina con **OpenSSH** y **vsftpd** para practicar el acceso remoto y la transferencia de ficheros por FTP.

| Dato | Valor |
|---|---|
| Box | `ubuntu/jammy64` (Ubuntu 22.04 LTS) |
| Recursos | 1 GB de RAM |
| IP privada | `192.168.33.20` |
| SSH | `127.0.0.1:2222` |
| FTP | `192.168.33.20:21` (y el canal de control también en el puerto 21 del host) |
| Usuario | `vagrant` / `vagrant` |

## Uso

```bash
cd ftp-ssh
vagrant up
vagrant ssh                       # SSH gestionado por Vagrant
ssh -p 2222 vagrant@127.0.0.1     # SSH manual (contraseña: vagrant)
ftp 192.168.33.20                 # FTP con el usuario vagrant
```

Usa la IP privada para el FTP. Con el modo pasivo, los datos viajan por puertos que no están redirigidos al host, así que por `localhost:21` se puede iniciar sesión pero no transferir ficheros.

## Cómo está hecho el Vagrantfile

| Línea | Qué hace |
|---|---|
| `config.vm.box = "ubuntu/jammy64"` | Imagen base de Ubuntu 22.04 LTS. |
| `forwarded_port 22 → 2222, id: "ssh"` | Deja el SSH fijo en el puerto 2222 del host. |
| `forwarded_port 21 → 21, id: "ftp"` | Redirige el canal de control FTP. |
| `private_network, ip: "192.168.33.20"` | Red privada con IP fija. |
| `vb.memory = "1024"` | 1 GB de RAM. |
| `config.ssh.forward_agent = true` | Reenvía el agente SSH del host para usar tus claves dentro de la máquina. |

El aprovisionamiento:

1. Actualiza los paquetes e instala `openssh-server` y `vsftpd`.
2. Activa `local_enable=YES` (entrar con usuarios del sistema) y `write_enable=YES` (subir ficheros) en `/etc/vsftpd.conf`.
3. Pone la contraseña `vagrant` al usuario `vagrant`, necesaria para entrar por FTP.
4. Arranca SSH y vsftpd, los deja activados al iniciar y reinicia vsftpd para aplicar la configuración.

## Cambios respecto a la versión original

- La box `ubuntu/mantic64` (Ubuntu 23.10) ya no tiene soporte y sus repositorios se han retirado, así que `apt-get update` fallaba. Ahora usa Ubuntu 22.04 LTS.
- `sudo echo "..." >> /etc/vsftpd.conf` no funcionaba: la redirección `>>` la hace tu usuario, no `sudo`. Ahora se edita el fichero con `sed`, sin duplicar líneas.
- Se fija la contraseña del usuario `vagrant`, porque las boxes actuales de Ubuntu no la traen.
