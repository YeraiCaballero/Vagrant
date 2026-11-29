# Hadoop sobre Ubuntu 22.04

Máquina virtual con **Java 8** y **Apache Hadoop 3.3.6** instalados automáticamente la primera vez que se levanta.

| Dato | Valor |
|---|---|
| Box | `boxen/ubuntu-22.04-x86_64` |
| Nombre en Vagrant | `mv_ejercicio` |
| Recursos | 2 GB de RAM y 2 CPU |
| IP privada | `192.168.33.19` |
| SSH | `127.0.0.1:2222` |
| Hadoop | `/opt/hadoop` (`HADOOP_HOME`) |

## Uso

```bash
cd hadoop
vagrant up          # crea la máquina e instala Java y Hadoop
vagrant ssh         # entra en la máquina
hadoop version      # comprueba la instalación
```

Para conectarte desde **Visual Studio Code** con la extensión *Remote - SSH*, copia la salida de `vagrant ssh-config` en tu fichero `~/.ssh/config` y elige el host `mv_ejercicio`.

## Cómo está hecho el Vagrantfile

### Máquina y recursos

```ruby
config.vm.box = "boxen/ubuntu-22.04-x86_64"
config.vm.define "mv_ejercicio"
config.vm.boot_timeout = 600
```

- `box`: imagen base de Ubuntu 22.04 sobre la que se crea la máquina.
- `define`: nombre con el que Vagrant se refiere a la máquina.
- `boot_timeout`: tiempo máximo de arranque (600 s = 10 min).

```ruby
config.vm.provider "virtualbox" do |vb|
  vb.memory = "2048"
  vb.cpus = 2
end
```

Usa VirtualBox como proveedor y le asigna 2 GB de RAM y 2 CPU.

### Red y SSH

```ruby
config.vm.network "forwarded_port", guest: 22, host: 2222, host_ip: "127.0.0.1", id: "ssh"
config.vm.network "private_network", ip: "192.168.33.19"
```

- La regla con `id: "ssh"` sustituye a la que Vagrant crea por defecto y deja el SSH fijo en el puerto 2222 del host. Antes se hacía borrando y recreando la regla NAT con `vb.customize`; esta es la forma documentada por Vagrant.
- La red privada da a la máquina una IP fija para comunicarse con ella desde el host.

```ruby
config.ssh.username = "vagrant"
config.ssh.insert_key = false
```

- Usuario con el que se conecta Vagrant por SSH.
- `insert_key = false` hace que Vagrant no sustituya su clave pública insegura por una nueva. Es cómodo en un laboratorio local, pero no debe usarse en máquinas expuestas.

### Aprovisionamiento

```ruby
config.vm.provision "shell", run: "once", inline: <<-SHELL
```

Script de shell que solo se ejecuta la primera vez (`run: "once"`). Hace lo siguiente:

1. `apt-get update` e instalación de `openjdk-8-jre-headless`.
2. Descarga de Hadoop desde `archive.apache.org`, que conserva todas las versiones (`downloads.apache.org` solo guarda las más recientes y la URL acaba dejando de funcionar).
3. `tar -xzf` descomprime el paquete en `/opt` (`x` extrae, `z` usa gzip y `f` indica el fichero) y se renombra a `/opt/hadoop`.
4. Crea `/etc/profile.d/hadoop.sh` con `JAVA_HOME`, `HADOOP_HOME` y el `PATH`, y fija `JAVA_HOME` en `hadoop-env.sh`.

Hadoop no se instala con `apt-get` ni Java es un servicio de `systemctl`: por eso se quitaron esas líneas de la versión original, que hacían fallar el aprovisionamiento.

Otras formas de aprovisionar la máquina: [docs/aprovisionamiento.md](../docs/aprovisionamiento.md).
