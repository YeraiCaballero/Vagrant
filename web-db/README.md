# Servidor web y base de datos en dos máquinas

Dos máquinas virtuales en la misma red privada: una con **Apache** (`web`) y otra con **MySQL** (`db`), para practicar entornos con varias máquinas en un solo Vagrantfile.

| Máquina | IP privada | Qué instala |
|---|---|---|
| `web` | `192.168.33.10` | Apache con una página de inicio propia |
| `db` | `192.168.33.11` | MySQL con la base de datos `vagrant` y el usuario `vagrant` / `vagrant` |

Box: `ubuntu/jammy64` (Ubuntu 22.04 LTS).

## Uso

```bash
cd web-db
vagrant up            # levanta las dos máquinas
vagrant up web        # o solo una
vagrant ssh db        # entra en una máquina concreta
vagrant status        # estado de las dos
```

- Web: <http://192.168.33.10>
- MySQL desde `web`: `mysql -h 192.168.33.11 -u vagrant -p` (hay que instalar antes el cliente con `sudo apt-get install -y mysql-client`).

## Cómo está hecho el Vagrantfile

```ruby
Vagrant.configure("2") do |config|
  config.vm.box = "ubuntu/jammy64"
  config.vm.define "web" do |web| ... end
  config.vm.define "db" do |db| ... end
end
```

- `config.vm.box` se define una vez y lo heredan las dos máquinas.
- Cada `config.vm.define` crea una máquina con su propio nombre, red y aprovisionamiento.

### Máquina `web`

| Comando | Qué hace |
|---|---|
| `web.vm.network "private_network", ip: "192.168.33.10"` | Red privada con IP fija. |
| `apt-get update` | Actualiza la lista de paquetes. |
| `apt-get install -y apache2` | Instala Apache. |
| `echo "<h1>Servidor web</h1>" > /var/www/html/index.html` | Sustituye la página por defecto de Apache. |

### Máquina `db`

| Comando | Qué hace |
|---|---|
| `db.vm.network "private_network", ip: "192.168.33.11"` | Red privada con IP fija. |
| `apt-get install -y mysql-server` | Instala MySQL. |
| `CREATE DATABASE IF NOT EXISTS vagrant` | Crea la base de datos. |
| `CREATE USER IF NOT EXISTS 'vagrant'@'%' IDENTIFIED BY 'vagrant'` | Crea el usuario; `%` le deja conectarse desde cualquier host. |
| `GRANT ALL PRIVILEGES ON vagrant.* TO 'vagrant'@'%'` | Le da todos los permisos sobre esa base de datos. |
| `FLUSH PRIVILEGES` | Recarga la tabla de permisos. |
| `sed -i 's/127.0.0.1/0.0.0.0/g' .../mysqld.cnf` | Hace que MySQL escuche en todas las interfaces y no solo en local. |
| `systemctl restart mysql` | Aplica los cambios. |

## Origen

En el repositorio solo estaba la explicación de este entorno, sin su Vagrantfile. El Vagrantfile se ha reconstruido a partir de ella con dos cambios: Ubuntu 22.04 en lugar de 18.04 (bionic), que ya no tiene soporte estándar, y `IF NOT EXISTS` para que el aprovisionamiento se pueda repetir sin errores.
