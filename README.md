# Vagrant: entornos de laboratorio

Colección de entornos virtuales reproducibles con **Vagrant** y **VirtualBox**. Cada carpeta contiene un `Vagrantfile` listo para levantar con un solo comando y un `README.md` que explica, línea a línea, cómo está construido.

## Entornos

| Carpeta | Qué monta | Box | Red | Puertos en el host |
|---|---|---|---|---|
| [`hadoop/`](hadoop/) | Java 8 y Apache Hadoop 3.3.6 | Ubuntu 22.04 | `192.168.33.19` | SSH `2222` |
| [`lamp-mysql-php/`](lamp-mysql-php/) | Apache, MySQL, PHP y phpMyAdmin | Ubuntu 16.04 | Pública `192.168.1.237` | Web `8306`, MySQL `3306` |
| [`ftp-ssh/`](ftp-ssh/) | Servidor OpenSSH y FTP (vsftpd) | Ubuntu 22.04 | `192.168.33.20` | SSH `2222`, FTP `21` |
| [`web-db/`](web-db/) | Dos máquinas: Apache (`web`) y MySQL (`db`) | Ubuntu 22.04 | `192.168.33.10` y `.11` | — |

## Requisitos

- [Vagrant](https://developer.hashicorp.com/vagrant/install) 2.3 o superior.
- [VirtualBox](https://www.virtualbox.org/wiki/Downloads) 7.
- Virtualización por hardware (VT-x o AMD-V) activada en la BIOS.

En Linux y macOS, VirtualBox 7 solo permite por defecto redes privadas en `192.168.56.0/21`. Para usar las IP `192.168.33.x` de estos entornos, añade esta línea a `/etc/vbox/networks.conf`:

```text
* 192.168.33.0/24
```

## Uso rápido

```bash
git clone https://github.com/YeraiCaballero/Vagrant.git
cd Vagrant/hadoop          # o la carpeta del entorno que quieras
vagrant up                 # crea, arranca y aprovisiona la máquina
vagrant ssh                # entra en la máquina
vagrant halt               # la apaga
vagrant destroy            # la borra
```

- `hadoop` y `ftp-ssh` fijan los dos el SSH en el puerto `2222`, así que no se pueden levantar a la vez.
- Todas las contraseñas son `vagrant`. Son entornos de práctica para tu equipo: no los expongas a internet.

## Estructura

```text
.
├── hadoop/             Vagrantfile y README del entorno Hadoop
├── lamp-mysql-php/     Vagrantfile, README y public/ (raíz web de Apache)
├── ftp-ssh/            Vagrantfile y README del servidor SSH y FTP
├── web-db/             Vagrantfile y README de las dos máquinas
└── docs/
    ├── aprovisionamiento.md   Formas de aprovisionar: shell, script, Ansible, Chef
    └── comandos-vagrant.md    Comandos de Vagrant más usados
```

## Documentación

- [Aprovisionamiento en Vagrant](docs/aprovisionamiento.md)
- [Comandos de Vagrant](docs/comandos-vagrant.md)
- [Documentación oficial de Vagrant](https://developer.hashicorp.com/vagrant/docs)

## Autor

Yerai Caballero · [GitHub](https://github.com/YeraiCaballero)
