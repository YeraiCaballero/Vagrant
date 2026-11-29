# Comandos de Vagrant

Se ejecutan desde la carpeta que contiene el `Vagrantfile`. En los entornos con varias máquinas (como `web-db`) se puede añadir el nombre de la máquina al final: `vagrant ssh db`.

## Ciclo de vida de la máquina

| Comando | Qué hace |
|---|---|
| `vagrant up` | Crea y arranca la máquina; la primera vez también la aprovisiona. |
| `vagrant ssh` | Abre una sesión SSH en la máquina. |
| `vagrant halt` | Apaga la máquina. |
| `vagrant suspend` | Suspende la máquina guardando su estado. |
| `vagrant resume` | Reanuda una máquina suspendida. |
| `vagrant reload` | Reinicia la máquina y aplica los cambios del Vagrantfile. |
| `vagrant provision` | Vuelve a ejecutar el aprovisionamiento. |
| `vagrant destroy` | Apaga y borra la máquina y todo su contenido. |

## Información y diagnóstico

| Comando | Qué hace |
|---|---|
| `vagrant status` | Estado de las máquinas de este directorio. |
| `vagrant global-status` | Estado de todas las máquinas de Vagrant del usuario. |
| `vagrant port` | Puertos redirigidos entre la máquina y el host. |
| `vagrant ssh-config` | Configuración SSH lista para pegar en `~/.ssh/config` (por ejemplo, para Visual Studio Code). |
| `vagrant validate` | Comprueba que el Vagrantfile es correcto. |
| `vagrant version` | Versión instalada y la última disponible. |

## Boxes, instantáneas y plugins

| Comando | Qué hace |
|---|---|
| `vagrant box list` | Boxes descargadas. |
| `vagrant box add <box>` | Descarga una box. |
| `vagrant box update` | Actualiza la box del entorno. |
| `vagrant box remove <box>` | Borra una box descargada. |
| `vagrant snapshot save <nombre>` | Guarda una instantánea de la máquina. |
| `vagrant snapshot restore <nombre>` | Vuelve a una instantánea. |
| `vagrant snapshot list` | Lista las instantáneas. |
| `vagrant package` | Empaqueta la máquina en una box nueva. |
| `vagrant plugin install <plugin>` | Instala un plugin. |
| `vagrant plugin list` | Lista los plugins instalados. |

## Otros

| Comando | Qué hace |
|---|---|
| `vagrant init <box>` | Crea un Vagrantfile nuevo en la carpeta actual. |
| `vagrant upload <origen> [destino]` | Copia ficheros a la máquina. |
| `vagrant rdp` | Conecta por escritorio remoto (máquinas Windows). |
| `vagrant powershell` | Conecta por PowerShell remoto (máquinas Windows). |
| `vagrant winrm` | Ejecuta comandos por WinRM (máquinas Windows). |
| `vagrant cloud` | Gestiona boxes publicadas en HashiCorp Vagrant Cloud. |
| `vagrant help <comando>` | Ayuda de un comando. |
