# Aprovisionamiento en Vagrant

El aprovisionamiento automatiza lo que se haría a mano al crear una máquina: instalar software, configurar servicios y ajustar ficheros. Vagrant lo ejecuta la primera vez que se levanta la máquina (`vagrant up`) y cuando se pide de forma explícita (`vagrant provision` o `vagrant reload --provision`).

## Cuándo se ejecuta

| Opción | Efecto |
|---|---|
| Sin `run` | Solo en la primera creación, o con `--provision`. |
| `run: "once"` | Igual que por defecto, pero lo deja explícito. |
| `run: "always"` | En cada `vagrant up` y `vagrant reload`. |
| `run: "never"` | Solo si se pide por nombre: `vagrant provision --provision-with <nombre>`. |

## Formas de aprovisionar

### 1. Script de shell en línea

Es la que usan todos los entornos de este repositorio. El script se ejecuta como `root` con `bash`, así que no hace falta `sudo`.

```ruby
config.vm.provision "shell", inline: <<-SHELL
  apt-get update
  apt-get install -y apache2
SHELL
```

Conviene empezar el script con `set -euo pipefail` para que se pare en el primer error en lugar de seguir y dejar la máquina a medias.

### 2. Script externo

Separa el script del Vagrantfile y facilita reutilizarlo y probarlo.

```ruby
config.vm.provision "shell", path: "provision.sh"
```

### 3. Ansible

Describe el estado deseado de la máquina en un *playbook* YAML legible.

```ruby
config.vm.provision "ansible" do |ansible|
  ansible.playbook = "site.yml"
end
```

Con `ansible_local` en lugar de `ansible`, Ansible se instala y se ejecuta dentro de la máquina, sin necesitarlo en el host (útil en Windows).

### 4. Chef o Puppet

Herramientas de gestión de configuración con recetas o manifiestos reutilizables.

```ruby
config.vm.provision "chef_solo" do |chef|
  chef.cookbooks_path = "cookbooks"
  chef.add_recipe "apache2"
end
```
