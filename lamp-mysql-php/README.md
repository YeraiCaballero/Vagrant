# LAMP con MySQL, PHP y phpMyAdmin

Entorno de desarrollo **LAMP** (Linux, Apache, MySQL y PHP) con **phpMyAdmin**, listo para programar en PHP contra MySQL.

| Dato | Valor |
|---|---|
| Box | `ubuntu/xenial64` (Ubuntu 16.04) |
| Nombre en Vagrant | `mvmysql` |
| Recursos | 2 GB de RAM y 2 CPU |
| Red pública | `192.168.1.237` (puente con `eth0`) |
| Web | <http://localhost:8306> |
| phpMyAdmin | <http://localhost:8306/phpmyadmin/> |
| MySQL | `localhost:3306` · usuario `vagrant` · contraseña `vagrant` · base de datos `vagrant` |

## Uso

```bash
cd lamp-mysql-php
vagrant up
```

Abre <http://localhost:8306>: la página de `public/index.php` muestra la versión de PHP y si hay conexión con MySQL. Todo lo que pongas en `public/` se sirve directamente con Apache.

## Antes de levantarlo

- **Red pública.** La máquina se conecta en puente a la interfaz `eth0` con la IP `192.168.1.237`. Si tu tarjeta de red tiene otro nombre (en Windows casi siempre), Vagrant te preguntará cuál usar. Cambia la IP por una libre de tu red local o quita esa línea si solo vas a trabajar desde tu equipo: los puertos 8306 y 3306 ya están redirigidos a `localhost`.
- **Contraseñas.** Root de MySQL y usuario `vagrant` usan la contraseña `vagrant`. Con la red pública, MySQL queda accesible desde tu red local: úsalo solo en redes de confianza.
- **Ubuntu 16.04.** Ya no tiene soporte estándar. El script depende de esa versión (PHP 7.0, MySQL 5.7, `python-software-properties`, `php-gettext`). Para pasar a Ubuntu 22.04 (`ubuntu/jammy64`) hay que quitar esos dos paquetes, cambiar la ruta `/etc/php/7.0/` por `/etc/php/8.1/` y crear el usuario de MySQL con `CREATE USER` antes del `GRANT`, porque MySQL 8 ya no acepta `GRANT ... IDENTIFIED BY`.

## Cómo está hecho el Vagrantfile

| Línea | Qué hace |
|---|---|
| `config.vm.define "mvmysql" do \|db\|` | Define la máquina `mvmysql`; todo lo de dentro se configura sobre `db`. |
| `db.vm.box = "ubuntu/xenial64"` | Imagen base de Ubuntu 16.04. |
| `db.vm.boot_timeout = 600` | Espera hasta 600 s a que arranque. |
| `vb.memory = "2048"` y `vb.cpus = 2` | 2 GB de RAM y 2 CPU en VirtualBox. |
| `public_network` | Red en puente con IP estática en tu red local. |
| `forwarded_port 3306 → 3306` | MySQL accesible en el puerto 3306 del host. |
| `forwarded_port 80 → 8306` | Apache accesible en el puerto 8306 del host. |

El aprovisionamiento (script de shell en línea):

1. Actualiza los paquetes e instala utilidades: Vim, curl, build-essential, python-software-properties y Git.
2. Define `DBPASSWD`, `DBNAME` y `DBUSER`.
3. Con `debconf-set-selections` responde por adelantado a las preguntas de instalación de MySQL y phpMyAdmin.
4. Instala MySQL Server y phpMyAdmin.
5. Crea la base de datos `vagrant` y da todos los permisos sobre ella al usuario `vagrant` desde cualquier host (`'%'`).
6. Pone `bind-address = 0.0.0.0` para que MySQL escuche en todas las interfaces y lo reinicia.
7. Instala PHP y Apache, activa `mod_rewrite` y permite `.htaccess` (`AllowOverride All`).
8. Publica phpMyAdmin en `/phpmyadmin` (`a2enconf phpmyadmin`).
9. Sustituye `/var/www/html` por un enlace a `/vagrant/public`, la carpeta `public/` de este directorio.
10. Muestra todos los errores de PHP (`E_ALL`, `display_errors = On`) y reinicia Apache.

## Cambios respecto a la versión original

- La base de datos se llamaba `mysql`, que es la base de datos interna de MySQL: el `CREATE DATABASE` fallaba y el `GRANT` daba permisos sobre las tablas del sistema. Ahora se llama `vagrant`.
- La box, el tiempo de arranque y el proveedor se configuraban con `config` dentro del bloque de la máquina; ahora usan `db`.
- Se añade la carpeta `public/`, que el script enlaza como raíz web y no existía.
- phpMyAdmin se instalaba sin servidor web asociado y no se podía abrir; ahora se publica en `/phpmyadmin`.
- Se quita un bloque comentado de una versión anterior que solo instalaba MySQL.
